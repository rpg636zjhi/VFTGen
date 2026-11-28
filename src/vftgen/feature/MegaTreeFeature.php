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

/** 原版 MegaTreeFeature：2×2 树干的大型树基类 */
abstract class MegaTreeFeature extends Feature{
	protected $baseHeight;
	protected $heightInterval;
	protected $trunkType;
	protected $leafType;

	public function __construct($baseHeight, $heightInterval, $trunkType, $leafType){
		$this->baseHeight = $baseHeight;
		$this->heightInterval = $heightInterval;
		$this->trunkType = $trunkType;
		$this->leafType = $leafType;
	}

	protected static function free($id){
		return $id === 0 || $id === \vftgen\util\B::LEAVES || $id === \vftgen\util\B::LEAVES2;
	}

	protected function calcHeight(\vftgen\util\Rng $rng){
		$height = $rng->nextInt(3) + $this->baseHeight;
		if($this->heightInterval > 1){
			$height += $rng->nextInt($this->heightInterval);
		}
		return $height;
	}

	protected function checkIsFree($view, $x, $y, $z, $height){
		if($y < 1 || $y + $height + 1 > 128){
			return false;
		}
		for($yo = 0; $yo <= $height + 1; ++$yo){
			$radius = $yo === 0 ? 1 : 2;
			for($xo = -$radius; $xo <= $radius; ++$xo){
				for($zo = -$radius; $zo <= $radius; ++$zo){
					if($y + $yo >= 128 || !self::free($view->getBlockId($x + $xo, $y + $yo, $z + $zo))){
						return false;
					}
				}
			}
		}
		return true;
	}

	protected function makeDirtFloor($view, $x, $y, $z){
		$below = $view->getBlockId($x, $y - 1, $z);
		if(($below === \vftgen\util\B::GRASS || $below === \vftgen\util\B::DIRT || $below === \vftgen\util\B::PODZOL) && $y >= 2){
			foreach([[0, 0], [1, 0], [0, 1], [1, 1]] as $d){
				$view->setBlock($x + $d[0], $y - 1, $z + $d[1], \vftgen\util\B::DIRT, 0);
			}
			return true;
		}
		return false;
	}

	protected function prepareTree($view, $x, $y, $z, $height){
		if(!$this->checkIsFree($view, $x, $y, $z, $height)){
			return false;
		}
		return $this->makeDirtFloor($view, $x, $y, $z);
	}

	protected function placeDoubleTrunkLeaves($view, $x, $y, $z, $level){
		$radiusSq = $level * $level;
		for($dx = -$level; $dx <= $level + 1; ++$dx){
			$k = $dx - 1;
			for($dz = -$level; $dz <= $level + 1; ++$dz){
				$l = $dz - 1;
				if($dz * $dz + $dx * $dx > $radiusSq && $l * $l + $k * $k > $radiusSq
					&& $l * $l + $dx * $dx > $radiusSq && $dz * $dz + $k * $k > $radiusSq){
					continue;
				}
				$id = $view->getBlockId($x + $dx, $y, $z + $dz);
				if(!self::free($id)){
					continue;
				}
				$view->setBlock($x + $dx, $y, $z + $dz, \vftgen\util\B::LEAVES, $this->leafType);
			}
		}
	}

	protected function placeSingleTrunkLeaves($view, $x, $y, $z, $level){
		$radiusSq = $level * $level;
		for($dx = -$level; $dx <= $level; ++$dx){
			for($dz = -$level; $dz <= $level; ++$dz){
				if($radiusSq < $dx * $dx + $dz * $dz){
					continue;
				}
				if(!self::free($view->getBlockId($x + $dx, $y, $z + $dz))){
					continue;
				}
				$view->setBlock($x + $dx, $y, $z + $dz, \vftgen\util\B::LEAVES, $this->leafType);
			}
		}
	}
}
