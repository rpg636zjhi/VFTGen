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
namespace vftgen\feature;

/** 原版 WaterlilyFeature */
class WaterlilyFeature extends Feature{
	public function place($view, \vftgen\util\Rng $rng, $x, $y, $z){
		for($i = 0; $i < 10; ++$i){
			$bx = $x + $rng->nextInt(8) - $rng->nextInt(8);
			$by = $y + $rng->nextInt(4) - $rng->nextInt(4);
			$bz = $z + $rng->nextInt(8) - $rng->nextInt(8);
			if($view->getBlockId($bx, $by, $bz) !== 0){
				continue;
			}
			$below = $view->getBlockId($bx, $by - 1, $bz);
			if($below !== \vftgen\util\B::STILL_WATER && $below !== \vftgen\util\B::FLOWING_WATER){
				continue;
			}
			$view->setBlock($bx, $by, $bz, \vftgen\util\B::WATER_LILY, 0);
		}
		return true;
	}
}
