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

class GroundBushFeature extends \vftgen\feature\TreeFeature{
	public function __construct($trunkType = 3, $leafType = 3){
		parent::__construct('groundBush');
		$this->trunkType = $trunkType;
		$this->leafType = $leafType;
	}

	public function place($view, \vftgen\util\Rng $rng, $x, $y, $z){
		$py = $y;
		while($py > 0){
			$id = $view->getBlockId($x, $py, $z);
			if($id !== 0 && $id !== \vftgen\util\B::LEAVES && $id !== \vftgen\util\B::LEAVES2){
				break;
			}
			--$py;
		}
		$ground = $view->getBlockId($x, $py, $z);
		if($ground === \vftgen\util\B::DIRT || $ground === \vftgen\util\B::GRASS){
			$view->setBlock($x, $py, $z, \vftgen\util\B::LOG, $this->leafType);
			$yEnd = $py + 3;
			for($yy = $py; $yy < $yEnd; ++$yy){
				$offs = 2 - ($yy - $py);
				for($bx = $x - $offs; $bx <= $x + $offs; ++$bx){
					$xo = $bx - $x;
					for($bz = $z - $offs; $bz <= $z + $offs; ++$bz){
						$zo = $bz - $z;
						if(abs($xo) === $offs && abs($zo) === $offs && $rng->nextInt(2) === 0){
							continue;
						}
						$id = $view->getBlockId($bx, $yy, $bz);
						if($id === 0 || $id === \vftgen\util\B::LEAVES || $id === \vftgen\util\B::LEAVES2
							|| $id === \vftgen\util\B::TALL_GRASS){
							$view->setBlock($bx, $yy, $bz, \vftgen\util\B::LEAVES, $this->leafType);
						}
					}
				}
			}
		}
		return true;
	}
}
