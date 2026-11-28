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

/** 原版 CactusFeature */
class CactusFeature extends Feature{
	public function place($view, \vftgen\util\Rng $rng, $x, $y, $z){
		for($i = 0; $i < 10; ++$i){
			$bx = $x + $rng->nextInt(8) - $rng->nextInt(8);
			$by = $y + $rng->nextInt(4) - $rng->nextInt(4);
			$bz = $z + $rng->nextInt(8) - $rng->nextInt(8);
			if($view->getBlockId($bx, $by, $bz) !== 0){
				continue;
			}
			$height = 1 + $rng->nextInt($rng->nextInt(3) + 1);
			for($h = 0; $h < $height; ++$h){
				$ground = $view->getBlockId($bx, $by - 1, $bz);
				if($h === 0 && $ground !== \vftgen\util\B::SAND && $ground !== \vftgen\util\B::HARDENED_CLAY && $ground !== \vftgen\util\B::STAINED_CLAY){
					break;
				}
				if($view->getBlockId($bx, $by + $h, $bz) !== 0){
					break;
				}
				$view->setBlock($bx, $by + $h, $bz, \vftgen\util\B::CACTUS, 0);
			}
		}
		return true;
	}
}
