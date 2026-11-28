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

class MineshaftFeature extends StructureFeature{
	public function getFeatureName(){
		return "Mineshaft";
	}

	public function isFeatureChunk($biomeSource, \vftgen\util\Rng $rng, $chunkX, $chunkZ){
		if($rng->nextFloat() >= 0.004){
			return false;
		}
		return $rng->nextInt(80) < max(abs($chunkX), abs($chunkZ));
	}

	public function createStructureStart($biomeSource, \vftgen\util\Rng $rng, $chunkX, $chunkZ){
		return new MineshaftStart($biomeSource, $rng, $chunkX, $chunkZ);
	}
}
