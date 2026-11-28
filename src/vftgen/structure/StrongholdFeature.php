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
 * 原版 StrongholdFeature：要塞地形特征。
 *
 * 要塞位置由「村庄区块」判定选出（原版把 VillageFeature 传进来），
 * 构造函数可以传入任意带 isFeatureChunk($biomeSource,$rng,$chunkX,$chunkZ) 的对象；
 * 不传时用内置的原版 VillageFeature 判定（每 40 区块网格一个村庄区块 +
 * \vftgen\biome\BiomeSource::containsOnly(平原/沙漠/热带草原)），结果与传入 VillageFeature 相同。
 */
class StrongholdFeature extends StructureFeature{
	/** @var bool */
	public $strongholdsCalculated = false;
	/** @var int[][] 3 个要塞区块 [x, z] */
	public $strongholds = [[0, 0], [0, 0], [0, 0]];
	/** @var object|null */
	public $villageFeature = null;

	public function __construct($villageFeature = null){
		$this->villageFeature = $villageFeature;
	}

	public function getFeatureName(){
		return "Stronghold";
	}

	private function isVillageChunk($biomeSource, \vftgen\util\Rng $rng, $chunkX, $chunkZ){
		if($this->villageFeature !== null){
			return (bool) $this->villageFeature->isFeatureChunk($biomeSource, $rng, $chunkX, $chunkZ);
		}
		return $this->isVillageChunkDefault($biomeSource, $rng, $chunkX, $chunkZ);
	}

	/**
	 * 原版 VillageFeature::isFeatureChunk + \vftgen\biome\BiomeSource::containsOnly(..., radius 0)。
	 * 这里内联实现，避免依赖尚未完成的 VillageFeature；判定完全相同。
	 */
	private function isVillageChunkDefault($biomeSource, $rng, $chunkX, $chunkZ){
		if($biomeSource === null || !isset($biomeSource->biomeLayer)){
			return true;
		}
		$x = $chunkX;
		$z = $chunkZ;
		if($x < 0){
			$x -= 39;
		}
		if($z < 0){
			$z -= 39;
		}
		$gridX = intdiv($x, 40);
		$gridZ = intdiv($z, 40);
		$seed = $x * 341873128712 + $z * 132897987541 + $biomeSource->seed + 10387312;
		$rng->setSeed($seed & 0xFFFFFFFF);
		$gridX *= 40;
		$gridZ *= 40;
		$gridX += $rng->nextInt(28);
		$gridZ += $rng->nextInt(28);
		if($chunkX !== $gridX || $chunkZ !== $gridZ){
			return false;
		}
		// \vftgen\biome\BiomeSource::containsOnly(x*16+8, z*16+8, 0, {plains, desert, savanna})
		$cellX = ($chunkX * 16 + 8) >> 2;
		$cellZ = ($chunkZ * 16 + 8) >> 2;
		$data = new \vftgen\layer\LayerData(1);
		$biomeSource->biomeLayer->fillArea($data, $cellX, $cellZ, 1, 1);
		$id = $data->a[0];
		return $id === \vftgen\biome\Biomes::PLAINS || $id === \vftgen\biome\Biomes::DESERT || $id === \vftgen\biome\Biomes::SAVANNA;
	}

	public function isFeatureChunk($biomeSource, \vftgen\util\Rng $rng, $chunkX, $chunkZ){
		if(!$this->strongholdsCalculated){
			$rng->setSeed($biomeSource !== null ? (int) $biomeSource->seed : 0);
			$angle = $rng->nextFloat() * 6.2831855;
			$radius = $rng->nextInt(16) + 40;
			$count = 0;
			while($count < 3){
				$centerX = (int) floor($radius * cos($angle));
				$centerZ = (int) floor($radius * sin($angle));
				$minX = $centerX - 8;
				$maxX = $centerX + 7;
				$found = false;
				for($x = $minX; $x <= $maxX && !$found; ++$x){
					for($z = $centerZ - 8; $z <= $centerZ + 7; ++$z){
						if($this->isVillageChunk($biomeSource, $rng, $x, $z)){
							$this->strongholds[$count] = [$x, $z];
							++$count;
							$angle += 1.8849558;
							$radius += 8;
							$found = true;
							break;
						}
					}
				}
				if(!$found){
					$angle += 0.7853982;
					$radius += 4;
				}
			}
			$this->strongholdsCalculated = true;
		}

		for($i = 0; $i < 3; ++$i){
			if($this->strongholds[$i][0] === $chunkX && $this->strongholds[$i][1] === $chunkZ){
				return true;
			}
		}
		return false;
	}

	public function createStructureStart($biomeSource, \vftgen\util\Rng $rng, $chunkX, $chunkZ){
		return new StrongholdStart($biomeSource, $rng, $chunkX, $chunkZ);
	}
}
