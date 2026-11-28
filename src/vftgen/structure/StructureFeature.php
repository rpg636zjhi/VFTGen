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
namespace vftgen\structure;

/**
 * 原版 StructureFeature + LargeFeature::apply 的按区块缓存逻辑。
 */
abstract class StructureFeature{
	/** @var StructureStart[] */
	public $cache = [];
	/** @var bool[] */
	private $checked = [];
	public $radius = 8;

	abstract public function getFeatureName();
	abstract public function isFeatureChunk($biomeSource, \vftgen\util\Rng $rng, $chunkX, $chunkZ);
	abstract public function createStructureStart($biomeSource, \vftgen\util\Rng $rng, $chunkX, $chunkZ);

	/** 对应 LargeFeature::apply：遍历 ±8 区块，种子与坐标相关 */
	public function apply($biomeSource, \vftgen\util\Rng $rng, $chunkX, $chunkZ){
		$seed = (int) $biomeSource->seed;
		$rng->setSeed($seed);
		$xScale = intdiv($rng->nextInt(), 2) * 2 + 1;
		$zScale = intdiv($rng->nextInt(), 2) * 2 + 1;
		for($x = $chunkX - $this->radius; $x <= $chunkX + $this->radius; ++$x){
			for($z = $chunkZ - $this->radius; $z <= $chunkZ + $this->radius; ++$z){
				$key = $x . ":" . $z;
				if(isset($this->checked[$key])){
					continue;
				}
				$rng->setSeed((($x * $xScale + $z * $zScale) ^ $seed) & 0xFFFFFFFF);
				$this->addFeature($biomeSource, $rng, $x, $z);
				$this->checked[$key] = true;
			}
		}
	}

	private function addFeature($biomeSource, \vftgen\util\Rng $rng, $x, $z){
		$rng->genrand();
		if(!$this->isFeatureChunk($biomeSource, $rng, $x, $z)){
			return;
		}
		$key = $x . ":" . $z;
		if(!isset($this->cache[$key])){
			$this->cache[$key] = $this->createStructureStart($biomeSource, $rng, $x, $z);
		}
	}

	public function postProcess($view, \vftgen\util\Rng $rng, $chunkX, $chunkZ){
		$baseX = $chunkX << 4;
		$baseZ = $chunkZ << 4;
		$box = new BoundingBox($baseX, 1, $baseZ, $baseX + 15, 512, $baseZ + 15);
		$result = false;
		foreach($this->cache as $start){
			if(!$start->isValid()){
				continue;
			}
			$bb = $start->boundingBox;
			if($bb->x1 < $baseX || $bb->x0 > $baseX + 15 || $bb->z1 < $baseZ || $bb->z0 > $baseZ + 15){
				continue;
			}
			$hash = $chunkX * 0x1F1F1F1F ^ $chunkZ;
			if(in_array($hash, $start->processedChunks, true)){
				continue;
			}
			$start->postProcess($view, $rng, $box);
			$start->processedChunks[] = $hash;
			$result = true;
		}
		return $result;
	}
}
