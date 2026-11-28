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

/** 原版 RoofTreeFeature（深色橡木，2x2 树干 + 藤蔓） */
class RoofTreeFeature extends TreeFeature{
	const VINE_SOUTH = 1;
	const VINE_WEST = 2;
	const VINE_NORTH = 4;
	const VINE_EAST = 8;

	public function __construct(){
		parent::__construct('roof');
	}

	private static function free($id){
		return $id === 0 || $id === \vftgen\util\B::LEAVES || $id === \vftgen\util\B::LEAVES2;
	}

	private function placeVine($view, $x, $y, $z, $rng, $data){
		if($rng->nextInt(7) > 0 && $view->getBlockId($x, $y, $z) === 0){
			$view->setBlock($x, $y, $z, \vftgen\util\B::VINE, $data);
		}
	}

	private function placeVines($view, $x, $y, $z, $rng, $vines, $dataX, $dataZ){
		if(!self::free($view->getBlockId($x, $y, $z))){
			return;
		}
		$view->setBlock($x, $y, $z, \vftgen\util\B::LOG2, 1);
		if($vines){
			$sx = $dataX === self::VINE_EAST ? $x - 1 : $x + 1;
			$fz = $dataZ === self::VINE_NORTH ? $z + 1 : $z - 1;
			$this->placeVine($view, $sx, $y, $z, $rng, $dataX);
			$this->placeVine($view, $x, $y, $fz, $rng, $dataZ);
		}
	}

	private function placeLeafAt($view, $x, $y, $z){
		$id = $view->getBlockId($x, $y, $z);
		if($id === 0 || $id === \vftgen\util\B::LEAVES || $id === \vftgen\util\B::LEAVES2){
			$view->setBlock($x, $y, $z, \vftgen\util\B::LEAVES2, 1);
		}
	}

	private function placeLeafs($view, $tx, $ty, $tz, $rng, $px, $pz){
		for($x = -2; $x <= 1; ++$x){
			for($z = -2; $z <= 1; ++$z){
				$this->placeLeafAt($view, $tx + $x, $ty - 1, $tz + $z);
				$this->placeLeafAt($view, $tx + 1 - $x, $ty - 1, $tz + $z);
				$this->placeLeafAt($view, $tx + $x, $ty - 1, $tz + 1 - $z);
				$this->placeLeafAt($view, $tx + 1 - $x, $ty - 1, $tz + 1 - $z);
				if(($x < -1 && $z < 0) || ($x === -1 && $z === -2)){
					continue;
				}
				$this->placeLeafAt($view, $tx + $x, $ty + 1, $tz + $z);
				$this->placeLeafAt($view, $tx + 1 - $x, $ty + 1, $tz + $z);
				$this->placeLeafAt($view, $tx + $x, $ty + 1, $tz + 1 - $z);
				$this->placeLeafAt($view, $tx + 1 - $x, $ty + 1, $tz + 1 - $z);
			}
		}
		if($rng->nextBoolean()){
			$this->placeLeafAt($view, $tx, $ty + 2, $tz);
			$this->placeLeafAt($view, $tx + 1, $ty + 2, $tz);
			$this->placeLeafAt($view, $tx + 1, $ty + 2, $tz + 1);
			$this->placeLeafAt($view, $tx, $ty + 2, $tz + 1);
		}
		for($x = -3; $x <= 4; ++$x){
			for($z = -3; $z <= 4; ++$z){
				if(($x === -3 && $z === -3) || ($x === -3 && $z === 4) || ($x === 4 && $z === -3) || ($x === 4 && $z === 4)
					|| (abs($x) >= 3 && abs($z) >= 3)){
					continue;
				}
				$this->placeLeafAt($view, $tx + $x, $ty, $tz + $z);
			}
		}
		for($x = -1; $x <= 2; ++$x){
			for($z = -1; $z <= 2; ++$z){
				if($x >= 0 && $x <= 1 && $z >= 0 && $z <= 1){
					continue;
				}
				if($rng->nextInt(3) > 0){
					continue;
				}
				$length = $rng->nextInt(3) + 2;
				for($i = 0; $i < $length; ++$i){
					$view->setBlock($px + $x, $ty - $i - 1, $pz + $z, \vftgen\util\B::LOG2, 1);
				}
				for($lx = -1; $lx <= 1; ++$lx){
					for($lz = -1; $lz <= 1; ++$lz){
						$this->placeLeafAt($view, $tx + $x + $lx, $ty, $tz + $z + $lz);
					}
				}
				for($lx = -2; $lx <= 2; ++$lx){
					for($lz = -2; $lz <= 2; ++$lz){
						if(abs($lx) === 2 && abs($lz) === 2){
							continue;
						}
						$this->placeLeafAt($view, $tx + $x + $lx, $ty - 1, $tz + $z + $lz);
					}
				}
			}
		}
	}

	public function place($view, \vftgen\util\Rng $rng, $x, $y, $z){
		$height = $rng->nextInt(3) + $rng->nextInt(2) + 6;
		$placed = $this->prepareSpawn($view, $x, $y, $z, $height);
		if($placed && $y >= 128 - $height - 1){
			$placed = false;
		}
		if(!$placed){
			return false;
		}
		foreach([[0, 0], [1, 0], [1, 1], [0, 1]] as $d){
			$view->setBlock($x + $d[0], $y - 1, $z + $d[1], \vftgen\util\B::DIRT, 0);
		}
		$dir = $rng->nextInt(4);
		$bendStart = $height - $rng->nextInt(4);
		$bendCount = 2 - $rng->nextInt(3);
		$steps = [[1, 0], [-1, 0], [0, 1], [0, -1]];
		$tx = $x; $tz = $z;
		$vines = $rng->nextInt(6) === 0;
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
				$this->placeVines($view, $x, $y + $i, $z, $rng, $vines, self::VINE_EAST, self::VINE_SOUTH);
				$this->placeVines($view, $x + 1, $y + $i, $z, $rng, $vines, self::VINE_WEST, self::VINE_SOUTH);
				$this->placeVines($view, $x + 1, $y + $i, $z + 1, $rng, $vines, self::VINE_WEST, self::VINE_NORTH);
				$this->placeVines($view, $x, $y + $i, $z + 1, $rng, $vines, self::VINE_EAST, self::VINE_NORTH);
			}
		}
		$this->placeLeafs($view, $tx, $top, $tz, $rng, $x, $z);
		return true;
	}
}
