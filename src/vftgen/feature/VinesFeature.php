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

/** 原版 VinesFeature：从给定点向上找墙贴藤蔓 */
class VinesFeature extends Feature{
	public function place($view, \vftgen\util\Rng $rng, $x, $y, $z){
		$cx = $x; $cy = $y; $cz = $z;
		while($cy <= 127){
			if($view->getBlockId($cx, $cy, $cz) === 0){
				$placed = false;
				foreach([[0, 1, 1], [-1, 0, 2], [0, -1, 4], [1, 0, 8]] as $d){
					$nb = $view->getBlockId($cx + $d[0], $cy, $cz + $d[1]);
					if($nb !== 0 && !\vftgen\structure\StructurePiece::isLiquid($nb)
						&& $nb !== \vftgen\util\B::LEAVES && $nb !== \vftgen\util\B::LEAVES2){
						$view->setBlock($cx, $cy, $cz, \vftgen\util\B::VINE, $d[2]);
						$placed = true;
						break;
					}
				}
				if(!$placed){
					$cx = $x + $rng->nextInt(4) - $rng->nextInt(4);
					$cz = $z + $rng->nextInt(4) - $rng->nextInt(4);
				}
			}else{
				$cx = $x + $rng->nextInt(4) - $rng->nextInt(4);
				$cz = $z + $rng->nextInt(4) - $rng->nextInt(4);
			}
			++$cy;
		}
		return true;
	}
}
