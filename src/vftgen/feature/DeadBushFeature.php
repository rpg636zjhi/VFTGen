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

/** 原版 DeadBushFeature */
class DeadBushFeature extends Feature{
	public function place($view, \vftgen\util\Rng $rng, $x, $y, $z){
		$by = $y;
		while($by > 0 && ($view->getBlockId($x, $by, $z) === 0 || $view->getBlockId($x, $by, $z) === \vftgen\util\B::LEAVES
			|| $view->getBlockId($x, $by, $z) === \vftgen\util\B::LOG)){
			--$by;
		}
		for($i = 0; $i < 4; ++$i){
			$bx = $x + $rng->nextInt(8) - $rng->nextInt(8);
			$yy = $by + $rng->nextInt(4) - $rng->nextInt(4);
			$bz = $z + $rng->nextInt(8) - $rng->nextInt(8);
			if($view->getBlockId($bx, $yy, $bz) !== 0){
				continue;
			}
			$ground = $view->getBlockId($bx, $yy - 1, $bz);
			if($ground !== \vftgen\util\B::SAND && $ground !== \vftgen\util\B::DIRT && $ground !== \vftgen\util\B::GRASS
				&& $ground !== \vftgen\util\B::HARDENED_CLAY && $ground !== \vftgen\util\B::STAINED_CLAY){
				continue;
			}
			$view->setBlock($bx, $yy, $bz, \vftgen\util\B::DEAD_BUSH, 0);
		}
		return true;
	}
}
