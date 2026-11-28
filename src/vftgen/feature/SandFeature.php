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
 * 原版 SandFeature：只在水下把泥土/草方块替换成沙/沙砾（r 个方块内的圆盘）。
 */
class SandFeature extends Feature{
	private $id;
	private $radius;

	public function __construct($id, $radius){
		$this->id = $id;
		$this->radius = $radius;
	}

	public function place($view, \vftgen\util\Rng $rng, $x, $y, $z){
		$at = $view->getBlockId($x, $y, $z);
		if($at !== \vftgen\util\B::STILL_WATER && $at !== \vftgen\util\B::FLOWING_WATER){
			return false;
		}
		$r = $rng->nextInt($this->radius - 2) + 2;
		for($dx = -$r; $dx <= $r; ++$dx){
			for($dz = -$r; $dz <= $r; ++$dz){
				if($dx * $dx + $dz * $dz > $r * $r){
					continue;
				}
				for($dy = -2; $dy <= 2; ++$dy){
					$bx = $x + $dx;
					$by = $y + $dy;
					$bz = $z + $dz;
					$id = $view->getBlockId($bx, $by, $bz);
					if($id === \vftgen\util\B::DIRT || $id === \vftgen\util\B::GRASS){
						$view->setBlock($bx, $by, $bz, $this->id, 0);
					}
				}
			}
		}
		return true;
	}
}
