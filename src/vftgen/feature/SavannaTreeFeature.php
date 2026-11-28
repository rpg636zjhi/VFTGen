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

/** 原版 SavannaTreeFeature（金合欢：弯干 + 两层伞状树冠 + 侧枝） */
class SavannaTreeFeature extends TreeFeature{
	public function __construct(){
		parent::__construct('savanna');
	}

	private static function free($id){
		return $id === 0 || $id === \vftgen\util\B::LEAVES || $id === \vftgen\util\B::LEAVES2;
	}

	private function placeLeafAt($view, $x, $y, $z){
		if(self::free($view->getBlockId($x, $y, $z))){
			$view->setBlock($x, $y, $z, \vftgen\util\B::LEAVES2, 0);
		}
	}

	public function place($view, \vftgen\util\Rng $rng, $x, $y, $z){
		$height = $rng->nextInt(3) + $rng->nextInt(3) + 5;
		if(!$this->prepareSpawn($view, $x, $y, $z, $height) || $y >= 128 - $height - 1){
			return false;
		}
		$view->setBlock($x, $y - 1, $z, \vftgen\util\B::DIRT, 0);
		$dir = $rng->nextInt(4);
		$bendStart = $height - $rng->nextInt(4) - 1;
		$bendCount = 3 - $rng->nextInt(3);
		$steps = [[1, 0], [-1, 0], [0, 1], [0, -1]];
		$tx = $x; $ty = $y; $tz = $z;
		$top = 0;
		for($i = 0; $i < $height; ++$i){
			$yy = $y + $i;
			if($i >= $bendStart && $bendCount > 0){
				$tx += $steps[$dir][0];
				$tz += $steps[$dir][1];
				--$bendCount;
			}
			if(self::free($view->getBlockId($tx, $yy, $tz))){
				$top = $yy;
				$view->setBlock($tx, $yy, $tz, \vftgen\util\B::LOG2, 0);
			}
		}
		$ty = $top;
		for($dx = -1; $dx <= 1; ++$dx){
			for($dz = -1; $dz <= 1; ++$dz){
				$this->placeLeafAt($view, $tx + $dx, $ty + 1, $tz + $dz);
			}
		}
		$this->placeLeafAt($view, $tx + 2, $ty + 1, $tz);
		$this->placeLeafAt($view, $tx - 2, $ty + 1, $tz);
		$this->placeLeafAt($view, $tx, $ty + 1, $tz + 2);
		$this->placeLeafAt($view, $tx, $ty + 1, $tz - 2);
		for($dx = -3; $dx <= 3; ++$dx){
			for($dz = -3; $dz <= 3; ++$dz){
				if(abs($dx) === 3 && abs($dz) === 3){
					continue;
				}
				$this->placeLeafAt($view, $tx + $dx, $ty, $tz + $dz);
			}
		}
		$tx = $x; $tz = $z;
		$dir2 = $rng->nextInt(4);
		if($dir2 !== $dir){
			$start = $bendStart - $rng->nextInt(2) - 1;
			$count = 1 + $rng->nextInt(3);
			$top = 0;
			for($i = $start; $i < $height && $count > 0; ++$i, --$count){
				if($i >= 1){
					$tx += $steps[$dir2][0];
					$tz += $steps[$dir2][1];
					$ty = $y + $i;
					if(self::free($view->getBlockId($tx, $ty, $tz))){
						$top = $ty;
						$view->setBlock($tx, $ty, $tz, \vftgen\util\B::LOG2, 0);
					}
				}
			}
			if($top > 0){
				for($dx = -1; $dx <= 1; ++$dx){
					for($dz = -1; $dz <= 1; ++$dz){
						$this->placeLeafAt($view, $tx + $dx, $top + 1, $tz + $dz);
					}
				}
				for($dx = -2; $dx <= 2; ++$dx){
					for($dz = -2; $dz <= 2; ++$dz){
						if(abs($dx) === 2 && abs($dz) === 2){
							continue;
						}
						$this->placeLeafAt($view, $tx + $dx, $top, $tz + $dz);
					}
				}
			}
		}
		return true;
	}
}
