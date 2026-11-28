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
 * 原版 DoublePlantFeature：175 双层植物（0 向日葵 / 1 丁香 / 2 高草 / 3 蕨 / 4 玫瑰 / 5 牡丹）。
 */
class DoublePlantFeature extends Feature{
	private $data;

	public function __construct($data = 2){
		$this->data = $data;
	}

	public function place($view, \vftgen\util\Rng $rng, $x, $y, $z){
		$this->placeOne($view, $x, $y, $z, $rng);
		return true;
	}

	/** 返回是否成功放置（原版 place 的返回值） */
	public function placeOne($view, $x, $y, $z, \vftgen\util\Rng $rng){
		$placed = false;
		for($attempt = 64; $attempt !== 0; --$attempt){
			$bx = $x + $rng->nextInt(8) - $rng->nextInt(8);
			$by = $y + $rng->nextInt(4) - $rng->nextInt(4);
			$bz = $z + $rng->nextInt(8) - $rng->nextInt(8);
			if($by >= 126 || $by < 1){
				continue;
			}
			if($view->getBlockId($bx, $by, $bz) !== 0 || $view->getBlockId($bx, $by + 1, $bz) !== 0){
				continue;
			}
			$below = $view->getBlockId($bx, $by - 1, $bz);
			if($below !== \vftgen\util\B::GRASS && $below !== \vftgen\util\B::DIRT && $below !== \vftgen\util\B::PODZOL){
				continue;
			}
			$view->setBlock($bx, $by, $bz, 175, $this->data);
			$view->setBlock($bx, $by + 1, $bz, 175, $this->data | 8);
			$placed = true;
		}
		return $placed;
	}
}
