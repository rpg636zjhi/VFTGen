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
 * 原版 ReedsFeature（甘蔗）：20 次尝试，必须紧邻水源，高度 2-4。
 */
class ReedsFeature extends Feature{
	private static function isWater($view, $x, $y, $z){
		$id = $view->getBlockId($x, $y, $z);
		return $id === \vftgen\util\B::STILL_WATER || $id === \vftgen\util\B::FLOWING_WATER;
	}

	public function place($view, \vftgen\util\Rng $rng, $x, $y, $z){
		for($attempt = 0; $attempt < 20; ++$attempt){
			$d1 = $rng->nextInt(4);
			$d2 = $rng->nextInt(4);
			$d3 = $rng->nextInt(4);
			$d4 = $rng->nextInt(4);
			$bx = $x + $d1 - $d2;
			$bz = $z + $d3 - $d4;
			if($view->getBlockId($bx, $y, $bz) !== 0){
				continue;
			}
			$by = $y - 1;
			if(!self::isWater($view, $bx - 1, $by, $bz) && !self::isWater($view, $bx + 1, $by, $bz)
				&& !self::isWater($view, $bx, $by, $bz - 1) && !self::isWater($view, $bx, $by, $bz + 1)){
				continue;
			}
			$ground = $view->getBlockId($bx, $by, $bz);
			if($ground !== \vftgen\util\B::GRASS && $ground !== \vftgen\util\B::DIRT && $ground !== \vftgen\util\B::SAND){
				continue;
			}
			$height = $rng->nextInt($rng->nextInt(3) + 1) + 2;
			for($level = 0; $level < $height; ++$level){
				if($view->getBlockId($bx, $y + $level, $bz) !== 0){
					continue;
				}
				$view->setBlock($bx, $y + $level, $bz, \vftgen\util\B::SUGARCANE, 0);
			}
		}
		return true;
	}
}
