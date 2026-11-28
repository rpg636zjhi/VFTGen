<?php
/***
 *  __     __  _____  _____   ____                
 *  \ \   / / |  ___| |_   _| / ___|     ___    _ __  
 *   \ \ / /  | |_     | |   | |  _   / _ \   | '_ \ 
 *    \ V /  |  _|    | |   | | _| |   |  __/  | | | |
 *     \_/   |_|      |_|    \____|    \___|  |_| |_|
 *                                                  
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Affero General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * @author rpg636zjhi
 * @link https://github.com/rpg636zjhi/VFTGen
 *
 */
namespace vftgen\generator;

use pocketmine\level\ChunkManager;

class ChunkView{
	/** @var ChunkManager */
	public $level;
	public $chunkX;
	public $chunkZ;
	/** @var \pocketmine\level\format\FullChunk|null */
	public $chunk;

	/** @var int[] 索引 (x<<11)|(z<<7)|y */
	public $blocks = [];
	/** @var int[] */
	public $data = [];
	/** @var int[] */
	public $origBlocks = [];
	/** @var int[] */
	public $origData = [];
	/** @var bool[] */
	public $dirtyB = [];
	/** @var bool[] */
	public $dirtyD = [];

	public function __construct(ChunkManager $level, $chunkX, $chunkZ){
		$this->level = $level;
		$this->chunkX = (int) $chunkX;
		$this->chunkZ = (int) $chunkZ;
		$this->chunk = $level->getChunk($this->chunkX, $this->chunkZ);
		$this->load();
	}

	private function load(){
		if($this->chunk === null || !$this->chunk->isGenerated()){
			// 新区块（生成阶段）一定是空的，省掉 48KB 解包
			$this->blocks = array_fill(0, 32768, 0);
			$this->data = array_fill(0, 32768, 0);
			$this->origBlocks = $this->blocks;
			$this->origData = $this->data;
			return;
		}
		$idStr = $this->chunk->getBlockIdArray();
		$dataStr = $this->chunk->getBlockDataArray();
		$this->blocks = $idStr === "" ? array_fill(0, 32768, 0) : array_values(unpack("C*", $idStr));
		$bytes = $dataStr === "" ? array_fill(0, 16384, 0) : array_values(unpack("C*", $dataStr));
		$this->data = [];
		for($i = 0; $i < 16384; ++$i){
			$b = $bytes[$i];
			$this->data[$i << 1] = $b & 0x0F;
			$this->data[($i << 1) | 1] = ($b >> 4) & 0x0F;
		}
		$this->origBlocks = $this->blocks;
		$this->origData = $this->data;
	}

	public static function idx($x, $y, $z){
		return ($x << 11) | ($z << 7) | $y;
	}

	public function inChunk($x, $z){
		return $x >= 0 && $x < 16 && $z >= 0 && $z < 16;
	}

	public function getBlockId($x, $y, $z){
		if($y < 0 || $y > 127){
			return 0;
		}
		$lx = $x - ($this->chunkX << 4);
		$lz = $z - ($this->chunkZ << 4);
		if($lx >= 0 && $lx < 16 && $lz >= 0 && $lz < 16){
			return $this->blocks[($lx << 11) | ($lz << 7) | $y];
		}
		return $this->level->getBlockIdAt($x, $y, $z);
	}

	public function getBlockData($x, $y, $z){
		if($y < 0 || $y > 127){
			return 0;
		}
		$lx = $x - ($this->chunkX << 4);
		$lz = $z - ($this->chunkZ << 4);
		if($lx >= 0 && $lx < 16 && $lz >= 0 && $lz < 16){
			return $this->data[($lx << 11) | ($lz << 7) | $y];
		}
		return $this->level->getBlockDataAt($x, $y, $z);
	}

	/** 快速写入（仅限本区块内）：直接改数组，不做边界分支 */
	public function setLocal($lx, $y, $lz, $id, $data = 0){
		$i = ($lx << 11) | ($lz << 7) | $y;
		$this->blocks[$i] = $id & 0xFF;
		$this->data[$i] = $data & 0x0F;
		$this->dirtyB[$i] = true;
		$this->dirtyD[$i] = true;
	}

	public function getLocal($lx, $y, $lz){
		return $this->blocks[($lx << 11) | ($lz << 7) | $y];
	}

	public function setBlock($x, $y, $z, $id, $data = 0){
		if($y < 0 || $y > 127){
			return;
		}
		$lx = $x - ($this->chunkX << 4);
		$lz = $z - ($this->chunkZ << 4);
		if($lx >= 0 && $lx < 16 && $lz >= 0 && $lz < 16){
			$i = ($lx << 11) | ($lz << 7) | $y;
			$this->blocks[$i] = $id & 0xFF;
			$this->data[$i] = $data & 0x0F;
			$this->dirtyB[$i] = true;
			$this->dirtyD[$i] = true;
			return;
		}
		// 区块外：只在已经加载的区块里写，避免生成期递归
		if($this->level->getChunk($x >> 4, $z >> 4) !== null){
			$this->level->setBlockIdAt($x, $y, $z, $id);
			$this->level->setBlockDataAt($x, $y, $z, $data);
		}
	}

	public function setBlockId($x, $y, $z, $id){
		$this->setBlock($x, $y, $z, $id, $this->getBlockData($x, $y, $z));
	}

	/** 原版 BlockSource::getTopSolidBlock 的近似：从 127 往下第一个非空气（可跳过水） */
	public function getTopSolidBlock($x, $z, $includeWater = true){
		for($y = 127; $y > 0; --$y){
			$id = $this->getBlockId($x, $y, $z);
			if($id === 0){
				continue;
			}
			if(!$includeWater && ($id === \vftgen\util\B::STILL_WATER || $id === \vftgen\util\B::FLOWING_WATER)){
				continue;
			}
			return $y;
		}
		return 0;
	}

	/** 原版 Dimension::getSpawnYPosition */
	public function getSpawnYPosition(){
		return 64;
	}

	public function getBiomeId($x, $z){
		$lx = $x - ($this->chunkX << 4);
		$lz = $z - ($this->chunkZ << 4);
		if($lx >= 0 && $lx < 16 && $lz >= 0 && $lz < 16 && $this->chunk !== null){
			return $this->chunk->getBiomeId($lx, $lz);
		}
		return 1;
	}

	public function setBiomeColor($x, $z, $r, $g, $b){
		if($this->chunk !== null){
			$this->chunk->setBiomeColor($x, $z, $r & 0xFF, $g & 0xFF, $b & 0xFF);
		}
	}

	public function setBiome($x, $z, $id){
		if($this->chunk !== null){
			$this->chunk->setBiomeId($x, $z, $id);
		}
	}

	public function flush(){
		if($this->chunk === null){
			return;
		}
		foreach($this->dirtyB as $i => $true){
			if($this->blocks[$i] !== $this->origBlocks[$i]){
				$this->chunk->setBlockId(($i >> 11) & 0x0F, $i & 0x7F, ($i >> 7) & 0x0F, $this->blocks[$i]);
			}
		}
		foreach($this->dirtyD as $i => $true){
			if($this->data[$i] !== $this->origData[$i]){
				$this->chunk->setBlockData(($i >> 11) & 0x0F, $i & 0x7F, ($i >> 7) & 0x0F, $this->data[$i]);
			}
		}
	}
}

/**
 * LargeCaveFeature（原版洞穴）。
 */
