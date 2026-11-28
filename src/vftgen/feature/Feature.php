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

abstract class Feature{
	/**
	 * @param \vftgen\generator\ChunkView $view
	 * @param \vftgen\util\Rng $rng
	 * @param int $x
	 * @param int $y
	 * @param int $z
	 * @return bool
	 */
	abstract public function place($view, \vftgen\util\Rng $rng, $x, $y, $z);

	protected static function isAir($view, $x, $y, $z){
		return $view->getBlockId($x, $y, $z) === 0;
	}

	protected static function isLeaves($view, $x, $y, $z){
		$id = $view->getBlockId($x, $y, $z);
		return $id === \vftgen\util\B::LEAVES || $id === \vftgen\util\B::LEAVES2;
	}

	protected static function isSoil($view, $x, $y, $z){
		$id = $view->getBlockId($x, $y, $z);
		return $id === \vftgen\util\B::GRASS || $id === \vftgen\util\B::DIRT || $id === \vftgen\util\B::PODZOL || $id === \vftgen\util\B::MYCELIUM;
	}

	protected static function canGrowInto($view, $x, $y, $z){
		$id = $view->getBlockId($x, $y, $z);
		return $id === 0 || $id === \vftgen\util\B::LEAVES || $id === \vftgen\util\B::LEAVES2 || $id === \vftgen\util\B::LOG;
	}
}

/** 矿物/圆石团：原版 OreFeature */
