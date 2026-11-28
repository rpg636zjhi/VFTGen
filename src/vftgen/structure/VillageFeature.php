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
 * 原版 VillageFeature.cpp / VillageFeature.h。
 * 每 40x40 区块的网格里随机挑一个区块；要求该点周围（radius 0）群系是平原/沙漠/热带草原。
 */
class VillageFeature extends StructureFeature{
	/** @var int[] */
	public $biomeIds = [];

	public function __construct(){
		$this->radius = 4;
		$this->biomeIds = [\vftgen\biome\Biomes::PLAINS, \vftgen\biome\Biomes::DESERT, \vftgen\biome\Biomes::SAVANNA];
	}

	public function getFeatureName(){
		return "Village";
	}

	public function isFeatureChunk($biomeSource, \vftgen\util\Rng $rng, $chunkX, $chunkZ){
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
		if($chunkX !== $gridX){
			return false;
		}
		if($chunkZ !== $gridZ){
			return false;
		}
		return $this->containsOnly($biomeSource, $chunkX * 16 + 8, $chunkZ * 16 + 8, 0);
	}

	/** 原版 \vftgen\biome\BiomeSource::containsOnly(x, z, radius, ids) */
	private function containsOnly($biomeSource, $x, $z, $radius){
		$x0 = ($x - $radius) >> 2;
		$z0 = ($z - $radius) >> 2;
		$width = (($x + $radius) >> 2) - $x0 + 1;
		$height = (($z + $radius) >> 2) - $z0 + 1;
		$data = new \vftgen\layer\LayerData($width * $height);
		$biomeSource->biomeLayer->fillArea($data, $x0, $z0, $width, $height);
		// 注意：\vftgen\layer\Layer::fillArea 内部会复用大于请求尺寸的缓冲区，
		// 只有前 $width*$height 个元素是本次查询的结果。
		$count = $width * $height;
		for($i = 0; $i < $count; ++$i){
			if(!in_array($data->a[$i], $this->biomeIds, true)){
				return false;
			}
		}
		return true;
	}

	public function createStructureStart($biomeSource, \vftgen\util\Rng $rng, $chunkX, $chunkZ){
		return new VillageStart($biomeSource, $rng, $chunkX, $chunkZ, 0);
	}
}
