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
namespace vftgen\biome;

class BiomeSource{
	/** @var int */
	public $seed;
	/** @var \vftgen\layer\Layer */
	public $biomeLayer;
	/** @var \vftgen\layer\Layer */
	public $blockLayer;
	public $spawnBiomes = [];

	public function __construct($seed, $type = 1){
		$this->seed = (int) $seed;
		$layers = \vftgen\layer\LayerFactory::getDefaultLayers($this->seed, $type);
		$this->biomeLayer = $layers[0];
		$this->blockLayer = $layers[1];
		$this->spawnBiomes = [Biomes::FOREST, Biomes::PLAINS, Biomes::TAIGA, Biomes::TAIGA_HILLS,
			Biomes::FOREST_HILLS, Biomes::JUNGLE, Biomes::JUNGLE_HILLS];
	}

	/** 把 16x16 的 1:1 群系与草色写进区块；$rawOut 返回 10x10 的 1:4 群系供地形复用 */
	public function fillBiomeData($view, $chunkX, $chunkZ, &$rawOut = null){
		$raw = new \vftgen\layer\LayerData(100);
		$this->biomeLayer->fillArea($raw, ($chunkX << 2) - 2, ($chunkZ << 2) - 2, 10, 10);
		$rawIds = $raw->a;
		if($rawOut !== null){
			$rawOut = $rawIds;
		}

		$data = new \vftgen\layer\LayerData(256);
		if($this->blockLayer instanceof \vftgen\layer\VoronoiZoom){
			// 直接复用上面的 1:4 网格，省掉一次完整群系链
			$this->blockLayer->fillAreaRaw($data, $chunkX << 4, $chunkZ << 4, 16, 16, $rawIds,
				($chunkX << 2) - 2, ($chunkZ << 2) - 2, 10);
		}else{
			$this->blockLayer->fillArea($data, $chunkX << 4, $chunkZ << 4, 16, 16);
		}
		$a = $data->a;
		$baseX = $chunkX << 4;
		$baseZ = $chunkZ << 4;

		// 草色只和 4x4 格有关：每格算一次，16 格代替 256 格
		$cellColor = [];
		for($cz4 = 0; $cz4 < 4; ++$cz4){
			for($cx4 = 0; $cx4 < 4; ++$cx4){
				$r = 0; $g = 0; $b = 0;
				for($dz = -2; $dz <= 2; ++$dz){
					for($dx = -2; $dx <= 2; ++$dx){
						$nid = $rawIds[($cx4 + $dx + 2) + ($cz4 + $dz + 2) * 10];
						$c = Biomes::require_($nid)->getGrassColorRGB($baseX + $cx4 * 4 + 2 + 4 * $dx, $baseZ + $cz4 * 4 + 2 + 4 * $dz);
						$r += 4 * $c[0];
						$g += 4 * $c[1];
						$b += 4 * $c[2];
					}
				}
				$cellColor[$cx4 + $cz4 * 4] = [min(255, intdiv($r, 96)), min(255, intdiv($g, 96)), min(255, intdiv($b, 96))];
			}
		}
		for($z = 0; $z < 16; ++$z){
			for($x = 0; $x < 16; ++$x){
				$view->setBiome($x, $z, $a[$x | ($z << 4)]);
				$c = $cellColor[($x >> 2) + ($z >> 2) * 4];
				$view->setBiomeColor($x, $z, $c[0], $c[1], $c[2]);
			}
		}
	}

	/** prepareHeights 用的 10x10（1:4）群系 */
	public function fillRawBiomeData(&$biomes, $x, $z){
		$data = new \vftgen\layer\LayerData(100);
		$this->biomeLayer->fillArea($data, $x, $z, 10, 10);
		$a = $data->a;
		for($i = 0; $i < 100; ++$i){
			$biomes[$i] = Biomes::require_($a[$i]);
		}
	}

	public function getBiomeId($x, $z){
		$data = new \vftgen\layer\LayerData(1);
		$this->blockLayer->fillArea($data, $x, $z, 1, 1);
		return $data->a[0];
	}

	public function isValidSpawn($id){
		return in_array($id, $this->spawnBiomes, true);
	}

	/** @return int[] [x, y, z] */
	public function getSpawnPosition(){
		$data = new \vftgen\layer\LayerData(100);
		for($x = 0; ; $x += 40){
			$this->biomeLayer->fillArea($data, (int) ($x / 4), 0, 10, 10);
			$a = $data->a;
			for($row = 0; $row < 10; ++$row){
				for($col = 0; $col < 10; ++$col){
					$ok = true;
					foreach([[0, 0], [-1, 0], [1, 0], [0, -1], [0, 1]] as $o){
						$idx = ($col + $o[0]) + ($row + $o[1]) * 10;
						if($idx < 0 || $idx >= 100 || !$this->isValidSpawn($a[$idx])){
							$ok = false;
							break;
						}
					}
					if($ok){
						return [$x + $col * 4, 128, $row * 4];
					}
				}
			}
		}
		return [0, 128, 0];
	}
}
