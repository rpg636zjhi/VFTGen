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

/** 原版 MegaPineTreeFeature（巨型松/云杉） */
class MegaPineTreeFeature extends MegaTreeFeature{
	private $isSpruce;

	public function __construct($isSpruce = false){
		parent::__construct(13, 15, 1, 1);
		$this->isSpruce = $isSpruce;
	}

	private function createCrown($view, $x, $y, $z, \vftgen\util\Rng $rng){
		$extra = $rng->nextInt(5);
		$height = ($this->isSpruce ? 13 : 3) + $extra;
		$previousWidth = 0;
		for($yy = $y - $height; $yy <= $y; ++$yy){
			$dy = $y - $yy;
			$width = (int) floor($dy / $height * 3.5);
			$add = ($dy > 0 && $width === $previousWidth && ($yy & 1) === 0) ? 1 : 0;
			$this->placeDoubleTrunkLeaves($view, $x, $yy, $z, $width + $add);
			$previousWidth = $width;
		}
	}

	private function placePodzolAt($view, $x, $y, $z){
		for($dy = 2; $dy >= -3; --$dy){
			$id = $view->getBlockId($x, $y + $dy, $z);
			if($id === \vftgen\util\B::GRASS || $id === \vftgen\util\B::DIRT || $id === \vftgen\util\B::PODZOL){
				$view->setBlock($x, $y + $dy, $z, \vftgen\util\B::PODZOL, 4);
				return;
			}
			if($id === 0 && $dy < 0){
				return;
			}
		}
	}

	private function placePodzolCircle($view, $x, $y, $z){
		for($dx = -2; $dx <= 2; ++$dx){
			for($dz = -2; $dz <= 2; ++$dz){
				if(abs($dx) !== 2 || abs($dz) !== 2){
					$this->placePodzolAt($view, $x + $dx, $y, $z + $dz);
				}
			}
		}
	}

	public function place($view, \vftgen\util\Rng $rng, $x, $y, $z){
		$height = $this->calcHeight($rng);
		if(!$this->prepareTree($view, $x, $y, $z, $height)){
			return false;
		}
		$this->createCrown($view, $x, $y + $height, $z, $rng);
		$last = $height - 1;
		for($i = 0; $i < $height; ++$i){
			if(self::free($view->getBlockId($x, $y + $i, $z))){
				$view->setBlock($x, $y + $i, $z, \vftgen\util\B::LOG, $this->trunkType);
			}
			if($i < $last){
				foreach([[1, 0], [1, 1], [0, 1]] as $d){
					if(self::free($view->getBlockId($x + $d[0], $y + $i, $z + $d[1]))){
						$view->setBlock($x + $d[0], $y + $i, $z + $d[1], \vftgen\util\B::LOG, $this->trunkType);
					}
				}
			}
		}
		$this->placePodzolCircle($view, $x - 1, $y, $z - 1);
		$this->placePodzolCircle($view, $x + 2, $y, $z - 1);
		$this->placePodzolCircle($view, $x - 1, $y, $z + 2);
		$this->placePodzolCircle($view, $x + 2, $y, $z + 2);
		for($i = 0; $i < 5; ++$i){
			$value = $rng->nextInt(64);
			$a = $value % 8;
			$b = (int) ($value / 8);
			if($a === 0 || $a === 7 || $b === 0 || $b === 7){
				$this->placePodzolCircle($view, ($a - 3) + $x, $y, ($b - 3) + $z);
			}
		}
		return true;
	}
}
