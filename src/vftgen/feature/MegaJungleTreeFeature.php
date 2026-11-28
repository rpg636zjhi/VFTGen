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

/** 原版 MegaJungleTreeFeature（2×2 丛林巨树，带藤蔓和侧枝） */
class MegaJungleTreeFeature extends MegaTreeFeature{
	const VINE_SOUTH = 1;
	const VINE_WEST = 2;
	const VINE_NORTH = 4;
	const VINE_EAST = 8;

	public function __construct($baseHeight = 10, $heightInterval = 20){
		parent::__construct($baseHeight, $heightInterval, 3, 3);
	}

	private function createCrown($view, $x, $y, $z, $level){
		$top = $level + 1;
		for($dy = -2; $dy <= 0; ++$dy){
			$this->placeDoubleTrunkLeaves($view, $x, $y + $dy, $z, $top - $dy);
		}
	}

	private function placeVine($view, $x, $y, $z, $rng, $data){
		if($rng->nextInt(3) > 0 && $view->getBlockId($x, $y, $z) === 0){
			$view->setBlock($x, $y, $z, \vftgen\util\B::VINE, $data);
		}
	}

	private function placeVines($view, $x, $y, $z, $rng, $level, $fa, $fb){
		if(!self::free($view->getBlockId($x, $y, $z))){
			return;
		}
		$view->setBlock($x, $y, $z, \vftgen\util\B::LOG, $this->trunkType);
		if($level <= 0){
			return;
		}
		$sx = $fa === self::VINE_EAST ? $x - 1 : $x + 1;
		$oz = $fb === self::VINE_NORTH ? $z + 1 : $z - 1;
		$this->placeVine($view, $sx, $y, $z, $rng, $fa);
		$this->placeVine($view, $x, $y, $oz, $rng, $fb);
	}

	public function place($view, \vftgen\util\Rng $rng, $x, $y, $z){
		$height = $this->calcHeight($rng);
		if(!$this->prepareTree($view, $x, $y, $z, $height)){
			return false;
		}
		$this->createCrown($view, $x, $y + $height, $z, 2);
		for($yy = $y + $height - 2 - $rng->nextInt(4); $y + intdiv($height, 2) < $yy; $yy -= 2 + $rng->nextInt(4)){
			$angle = $rng->nextFloat() * M_PI * 2.0;
			$bx = $x; $bz = $z;
			for($step = 0; $step < 5; ++$step){
				$bx = $x + (int) (1.5 + cos($angle) * $step);
				$bz = $z + (int) (1.5 + sin($angle) * $step);
				$view->setBlock($bx, $yy - 3 + intdiv($step, 2), $bz, \vftgen\util\B::LOG, $this->trunkType);
			}
			$layers = 1 + $rng->nextInt(2);
			for($ly = $yy - $layers; $ly <= $yy; ++$ly){
				$this->placeSingleTrunkLeaves($view, $bx, $ly, $bz, 1 - ($ly - $yy));
			}
		}
		for($level = 0; $level < $height; ++$level){
			$this->placeVines($view, $x, $y + $level, $z, $rng, $level, self::VINE_EAST, self::VINE_SOUTH);
			if($level < $height - 1){
				$this->placeVines($view, $x + 1, $y + $level, $z, $rng, $level, self::VINE_WEST, self::VINE_SOUTH);
				$this->placeVines($view, $x + 1, $y + $level, $z + 1, $rng, $level, self::VINE_WEST, self::VINE_NORTH);
				$this->placeVines($view, $x, $y + $level, $z + 1, $rng, $level, self::VINE_EAST, self::VINE_NORTH);
			}
		}
		return true;
	}
}
