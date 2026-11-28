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
 * 原版 TallGrassFeature：在 range 范围内尝试 count 次，必须有草/泥土支撑。
 */
class TallGrassFeature extends Feature{
	private $id;
	private $data;

	public function __construct($id, $data){
		$this->id = $id;
		$this->data = $data;
	}

	public function place($view, \vftgen\util\Rng $rng, $x, $y, $z){
		$count = 90;
		$range = 8;
		$by = $y;
		while($by > 0){
			$id = $view->getBlockId($x, $by, $z);
			if($id !== 0 && $id !== \vftgen\util\B::LEAVES && $id !== \vftgen\util\B::LOG && $id !== \vftgen\util\B::TALL_GRASS){
				break;
			}
			--$by;
		}
		for($i = 0; $i < $count; ++$i){
			$bx = $x + $rng->nextInt($range) - $rng->nextInt($range);
			$yy = $by + $rng->nextInt(4) - $rng->nextInt(4);
			$bz = $z + $rng->nextInt($range) - $rng->nextInt($range);
			if($view->getBlockId($bx, $yy, $bz) !== 0){
				continue;
			}
			$ground = $view->getBlockId($bx, $yy - 1, $bz);
			if($ground !== \vftgen\util\B::GRASS && $ground !== \vftgen\util\B::DIRT && $ground !== \vftgen\util\B::PODZOL && $ground !== \vftgen\util\B::MYCELIUM){
				continue;
			}
			$view->setBlock($bx, $yy, $bz, $this->id, $this->data);
		}
		return true;
	}

	/** 原版带参数的 place(source,pos,random,count,range) */
	public function placeWith($view, \vftgen\util\Rng $rng, $x, $y, $z, $count, $range){
		$by = $y;
		while($by > 0){
			$id = $view->getBlockId($x, $by, $z);
			if($id !== 0 && $id !== \vftgen\util\B::LEAVES && $id !== \vftgen\util\B::LOG && $id !== \vftgen\util\B::TALL_GRASS){
				break;
			}
			--$by;
		}
		for($i = 0; $i < $count; ++$i){
			$bx = $x + $rng->nextInt($range) - $rng->nextInt($range);
			$yy = $by + $rng->nextInt(4) - $rng->nextInt(4);
			$bz = $z + $rng->nextInt($range) - $rng->nextInt($range);
			if($view->getBlockId($bx, $yy, $bz) !== 0){
				continue;
			}
			$ground = $view->getBlockId($bx, $yy - 1, $bz);
			if($ground !== \vftgen\util\B::GRASS && $ground !== \vftgen\util\B::DIRT && $ground !== \vftgen\util\B::PODZOL && $ground !== \vftgen\util\B::MYCELIUM){
				continue;
			}
			$view->setBlock($bx, $yy, $bz, $this->id, $this->data);
		}
		return true;
	}
}
