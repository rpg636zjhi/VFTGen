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
 * 原版 FlowerFeature：在给定点附近 64 次尝试，找有支撑的草地放花/蘑菇。
 */
class FlowerFeature extends Feature{
	private $id;
	private $data;

	public function __construct($id, $data = 0){
		$this->id = $id;
		$this->data = $data;
	}

	public function place($view, \vftgen\util\Rng $rng, $x, $y, $z){
		return $this->placeFlower($view, $this->id, $this->data, $x, $y, $z, $rng);
	}

	public function placeFlower($view, $id, $data, $x, $y, $z, \vftgen\util\Rng $rng){
		for($tries = 64; $tries !== 0; --$tries){
			$bx = $x + $rng->nextInt(8) - $rng->nextInt(8);
			$by = $y + $rng->nextInt(4) - $rng->nextInt(4);
			$bz = $z + $rng->nextInt(8) - $rng->nextInt(8);
			if($view->getBlockId($bx, $by, $bz) !== 0){
				continue;
			}
			$below = $view->getBlockId($bx, $by - 1, $bz);
			if($below !== \vftgen\util\B::GRASS && $below !== \vftgen\util\B::DIRT && $below !== \vftgen\util\B::MYCELIUM && $below !== \vftgen\util\B::PODZOL){
				continue;
			}
			$view->setBlock($bx, $by, $bz, $id, $data);
		}
		return true;
	}
}
