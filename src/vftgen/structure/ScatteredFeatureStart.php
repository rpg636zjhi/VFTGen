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

/** 原版 ScatteredFeatureStart：按中心群系决定放沙漠神殿还是沼泽小屋。 */
class ScatteredFeatureStart extends StructureStart{
	public function __construct($biomeSource, \vftgen\util\Rng $rng, $chunkX, $chunkZ){
		parent::__construct($chunkX, $chunkZ);
		$biome = \vftgen\biome\Biomes::get($biomeSource->getBiomeId(16 * $chunkX + 8, 16 * $chunkZ + 8));
		if($biome !== null){
			$id = $biome->id;
			if($id === \vftgen\biome\Biomes::SWAMPLAND || $id === ScatteredFeature::SWAMPLAND_MUTATED){
				$this->components[] = new SwamplandHut($rng, 16 * $chunkX, 16 * $chunkZ);
			}elseif($id === \vftgen\biome\Biomes::DESERT || $id === \vftgen\biome\Biomes::DESERT_HILLS){
				$this->components[] = new DesertPyramidPiece($rng, 16 * $chunkX, 16 * $chunkZ);
			}
		}
		$this->calculateBoundingBox();
	}
}
