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
 * 原版 RandomScatteredLargeFeature：沙漠神殿 / 沼泽小屋（Temple）。
 * 用 spacing/separation 把结构均匀撒在 32x32 区块的格子里：每个格子随机挑一个起点区块。
 */
class ScatteredFeature extends StructureFeature{
	public $spacing = 32;
	public $separation = 8;

	/** 0.14 里 swamplandMutated 的 id（本移植的 \vftgen\biome\Biomes 暂未注册，保留原版判断） */
	const SWAMPLAND_MUTATED = 134;

	public function getFeatureName(){
		return "Temple";
	}

	public function isFeatureChunk($biomeSource, \vftgen\util\Rng $rng, $chunkX, $chunkZ){
		$x = $chunkX;
		$z = $chunkZ;
		// C++ 负数除法向 0 截断，先平移保证每个格子起点一致
		if($x < 0){
			$x += 1 - $this->spacing;
		}
		if($z < 0){
			$z += 1 - $this->spacing;
		}
		$sx = intdiv($x, $this->spacing) * $this->spacing;
		$sz = intdiv($z, $this->spacing) * $this->spacing;
		$sx += $rng->nextInt($this->spacing - $this->separation);
		$sz += $rng->nextInt($this->spacing - $this->separation);
		if($chunkX === $sx && $chunkZ === $sz){
			$biome = \vftgen\biome\Biomes::get($biomeSource->getBiomeId($chunkX * 16 + 8, $chunkZ * 16 + 8));
			if($biome === null){
				return false;
			}
			$id = $biome->id;
			if($id === \vftgen\biome\Biomes::DESERT || $id === \vftgen\biome\Biomes::DESERT_HILLS ||
				$id === \vftgen\biome\Biomes::SWAMPLAND || $id === self::SWAMPLAND_MUTATED){
				return true;
			}
		}
		return false;
	}

	public function createStructureStart($biomeSource, \vftgen\util\Rng $rng, $chunkX, $chunkZ){
		return new ScatteredFeatureStart($biomeSource, $rng, $chunkX, $chunkZ);
	}
}
