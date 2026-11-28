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
 * 原版 SpringFeature：上下必须是石头，四周恰好 3 石 1 空，才放泉。
 */
class SpringFeature extends Feature{
	private $id;

	public function __construct($id){
		$this->id = $id;
	}

	public function place($view, \vftgen\util\Rng $rng, $x, $y, $z){
		if($view->getBlockId($x, $y + 1, $z) !== \vftgen\util\B::STONE){
			return false;
		}
		if($view->getBlockId($x, $y - 1, $z) !== \vftgen\util\B::STONE){
			return false;
		}
		$at = $view->getBlockId($x, $y, $z);
		if($at !== 0 && $at !== \vftgen\util\B::STONE){
			return false;
		}
		$stone = 0;
		$empty = 0;
		foreach([[-1, 0], [1, 0], [0, -1], [0, 1]] as $d){
			$id = $view->getBlockId($x + $d[0], $y, $z + $d[1]);
			if($id === \vftgen\util\B::STONE){
				++$stone;
			}elseif($id === 0){
				++$empty;
			}
		}
		if($empty === 1 && $stone === 3){
			$view->setBlock($x, $y, $z, $this->id, 4);
		}
		return true;
	}
}
