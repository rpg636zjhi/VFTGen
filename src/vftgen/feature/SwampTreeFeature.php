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

/** 原版 SwampTreeFeature（沼泽橡木：水中扎根、挂藤蔓） */
class SwampTreeFeature extends Feature{
	const VINE_SOUTH = 1;
	const VINE_WEST = 2;
	const VINE_NORTH = 4;
	const VINE_EAST = 8;

	private static function free($id){
		return $id === 0 || $id === \vftgen\util\B::LEAVES || $id === \vftgen\util\B::LEAVES2;
	}

	private function addVine($view, $x, $y, $z, $data){
		$view->setBlock($x, $y, $z, \vftgen\util\B::VINE, $data);
		--$y;
		$remaining = 5;
		while($view->getBlockId($x, $y, $z) === 0 && --$remaining > 0){
			$view->setBlock($x, $y, $z, \vftgen\util\B::VINE, $data);
			--$y;
		}
	}

	public function place($view, \vftgen\util\Rng $rng, $x, $y, $z){
		$originY = $y;
		$heightOffset = $rng->nextInt(4);
		$height = $heightOffset + 5;
		while($view->getBlockId($x, $originY - 1, $z) === \vftgen\util\B::STILL_WATER
			|| $view->getBlockId($x, $originY - 1, $z) === \vftgen\util\B::FLOWING_WATER
			|| $view->getBlockId($x, $originY - 1, $z) === \vftgen\util\B::LOG){
			--$originY;
		}
		$groundY = $originY - 1;
		if($originY <= 0 || $height + $originY > 127){
			return false;
		}
		$free = true;
		for($level = $originY; $level <= $originY + 1 + $height && $free; ++$level){
			$radius = $level === $originY ? 0 : ($level >= $originY + $height - 1 ? 3 : 1);
			for($bx = $x - $radius; $bx <= $x + $radius && $free; ++$bx){
				for($bz = $z - $radius; $bz <= $z + $radius && $free; ++$bz){
					if($level < 0 || $level >= 128){
						$free = false;
						continue;
					}
					$id = $view->getBlockId($bx, $level, $bz);
					if($id === \vftgen\util\B::LOG || self::free($id)){
						continue;
					}
					if($id !== \vftgen\util\B::STILL_WATER && $id !== \vftgen\util\B::FLOWING_WATER){
						$free = false;
					}elseif($level > $originY){
						$free = false;
					}
				}
			}
		}
		if(!$free){
			return false;
		}
		$ground = $view->getBlockId($x, $groundY, $z);
		if(($ground !== \vftgen\util\B::GRASS && $ground !== \vftgen\util\B::DIRT) || $originY >= 122 - $heightOffset){
			return false;
		}
		$view->setBlock($x, $groundY, $z, \vftgen\util\B::DIRT, 0);
		for($level = $originY - 3 + $height; $level <= $originY + $height; ++$level){
			$rel = $level - ($originY + $height);
			$radius = 2 - intdiv($rel, 2);
			for($bx = $x - $radius; $bx <= $x + $radius; ++$bx){
				$dx = $bx - $x;
				for($bz = $z - $radius; $bz <= $z + $radius; ++$bz){
					$dz = $bz - $z;
					if(abs($dx) === $radius && abs($dz) === $radius && ($rng->nextInt(2) === 0 || $rel === 0)){
						continue;
					}
					$id = $view->getBlockId($bx, $level, $bz);
					if($id === 0 || self::free($id)){
						$view->setBlock($bx, $level, $bz, \vftgen\util\B::LEAVES, 0);
					}
				}
			}
		}
		for($i = 0; $i < $height; ++$i){
			$id = $view->getBlockId($x, $originY + $i, $z);
			if(self::free($id) || $id === \vftgen\util\B::STILL_WATER || $id === \vftgen\util\B::FLOWING_WATER){
				$view->setBlock($x, $originY + $i, $z, \vftgen\util\B::LOG, 0);
			}
		}
		for($level = $originY - 3 + $height; $level <= $originY + $height; ++$level){
			$rel = $level - ($originY + $height);
			$radius = 2 - intdiv($rel, 2);
			for($bx = $x - $radius; $bx <= $x + $radius; ++$bx){
				for($bz = $z - $radius; $bz <= $z + $radius; ++$bz){
					if($view->getBlockId($bx, $level, $bz) !== \vftgen\util\B::LEAVES){
						continue;
					}
					if($rng->nextInt(4) === 0 && $view->getBlockId($bx - 1, $level, $bz) === 0){
						$this->addVine($view, $bx - 1, $level, $bz, self::VINE_EAST);
					}
					if($rng->nextInt(4) === 0 && $view->getBlockId($bx + 1, $level, $bz) === 0){
						$this->addVine($view, $bx + 1, $level, $bz, self::VINE_WEST);
					}
					if($rng->nextInt(4) === 0 && $view->getBlockId($bx, $level, $bz - 1) === 0){
						$this->addVine($view, $bx, $level, $bz - 1, self::VINE_SOUTH);
					}
					if($rng->nextInt(4) === 0 && $view->getBlockId($bx, $level, $bz + 1) === 0){
						$this->addVine($view, $bx, $level, $bz + 1, self::VINE_NORTH);
					}
				}
			}
		}
		return true;
	}
}
