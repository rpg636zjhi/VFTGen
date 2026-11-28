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

/** 原版 HugeMushroomFeature：0 棕色 / 1 红色 */
class HugeMushroomFeature extends Feature{
	public function place($view, \vftgen\util\Rng $rng, $x, $y, $z){
		$type = $rng->nextInt(2);
		$height = $rng->nextInt(3) + 4;
		if($rng->nextInt(12) === 0){
			$height *= 2;
		}
		if($y < 1 || $y + $height + 1 >= 128){
			return false;
		}
		$free = true;
		for($yy = $y; $yy <= $y + 1 + $height && $free; ++$yy){
			$radius = $yy <= $y + 3 ? 0 : 3;
			for($bx = $x - $radius; $bx <= $x + $radius && $free; ++$bx){
				for($bz = $z - $radius; $bz <= $z + $radius && $free; ++$bz){
					if($yy < 0 || $yy >= 128){
						$free = false;
						break;
					}
					$id = $view->getBlockId($bx, $yy, $bz);
					if($id !== 0 && $id !== \vftgen\util\B::LEAVES && $id !== \vftgen\util\B::LEAVES2){
						$free = false;
					}
				}
			}
		}
		if(!$free){
			return false;
		}
		$below = $view->getBlockId($x, $y - 1, $z);
		$soil = function($id){
			return $id === \vftgen\util\B::DIRT || $id === \vftgen\util\B::GRASS || $id === \vftgen\util\B::MYCELIUM;
		};
		if(!$soil($below)){
			// 原版：沼泽里可以长在水面上
			$biome = \vftgen\biome\Biomes::get($view->getBiomeId($x, $z));
			if($biome === null || $biome->kind !== 'swampland'){
				return false;
			}
			$two = $view->getBlockId($x, $y - 2, $z);
			$three = $view->getBlockId($x, $y - 3, $z);
			if($below !== \vftgen\util\B::STILL_WATER
				|| (!$soil($two) && ($two !== \vftgen\util\B::STILL_WATER || !$soil($three)))){
				return false;
			}
			$depth = $two === \vftgen\util\B::STILL_WATER ? 2 : 1;
			$height += $depth;
			$y -= $depth;
		}
		$capStart = $y + $height;
		if($type === 1){
			$capStart = $y + $height - 3;
		}
		for($yy = $capStart; $yy <= $y + $height; ++$yy){
			$radius = $yy < $y + $height ? 2 : 1;
			if($type === 0){
				$radius = 3;
			}
			for($bx = $x - $radius; $bx <= $x + $radius; ++$bx){
				for($bz = $z - $radius; $bz <= $z + $radius; ++$bz){
					$data = 5;
					if($bx === $x - $radius){ --$data; }
					if($bx === $x + $radius){ ++$data; }
					if($bz === $z - $radius){ $data -= 3; }
					if($bz === $z + $radius){ $data += 3; }
					if($type === 0 || $yy < $y + $height){
						if(($bx === $x - $radius || $bx === $x + $radius) && ($bz === $z - $radius || $bz === $z + $radius)){
							continue;
						}
						if($bx === $x - ($radius - 1) && $bz === $z - $radius){ $data = 1; }
						if($bx === $x - $radius && $bz === $z - ($radius - 1)){ $data = 1; }
						if($bx === $x + ($radius - 1) && $bz === $z - $radius){ $data = 3; }
						if($bx === $x + $radius && $bz === $z - ($radius - 1)){ $data = 3; }
						if($bx === $x - ($radius - 1) && $bz === $z + $radius){ $data = 7; }
						if($bx === $x - $radius && $bz === $z + ($radius - 1)){ $data = 7; }
						if($bx === $x + ($radius - 1) && $bz === $z + $radius){ $data = 9; }
						if($bx === $x + $radius && $bz === $z + ($radius - 1)){ $data = 9; }
					}
					if($data === 5 && $yy < $y + $height){
						$data = 0;
					}
					if($data === 0 && $y < $y + $height - 1){
						continue;
					}
					$view->setBlock($bx, $yy, $bz, 99 + $type, $data);
				}
			}
		}
		for($i = 0; $i < $height; ++$i){
			$id = $view->getBlockId($x, $y + $i, $z);
			if($id === 0 || $id === \vftgen\util\B::LEAVES || $id === \vftgen\util\B::LEAVES2){
				$view->setBlock($x, $y + $i, $z, 99 + $type, 10);
			}
		}
		return true;
	}
}
