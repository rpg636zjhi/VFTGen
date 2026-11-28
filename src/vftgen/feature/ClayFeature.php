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

/**
 * 原版 ClayFeature：水下把泥土换成黏土。
 */
class ClayFeature extends Feature{
	private $count;

	public function __construct($count){
		$this->count = $count;
	}

	public function place($view, \vftgen\util\Rng $rng, $x, $y, $z){
		$at = $view->getBlockId($x, $y, $z);
		if($at !== \vftgen\util\B::STILL_WATER && $at !== \vftgen\util\B::FLOWING_WATER && $at !== \vftgen\util\B::CLAY_BLOCK){
			return false;
		}
		$r = $rng->nextInt($this->count - 2) + 2;
		for($dx = -$r; $dx <= $r; ++$dx){
			for($dz = -$r; $dz <= $r; ++$dz){
				if($dx * $dx + $dz * $dz > $r * $r){
					continue;
				}
				for($dy = -1; $dy <= 1; ++$dy){
					$bx = $x + $dx;
					$by = $y + $dy;
					$bz = $z + $dz;
					if($view->getBlockId($bx, $by, $bz) === \vftgen\util\B::DIRT){
						$view->setBlock($bx, $by, $bz, \vftgen\util\B::CLAY_BLOCK, 0);
					}
				}
			}
		}
		return true;
	}
}
