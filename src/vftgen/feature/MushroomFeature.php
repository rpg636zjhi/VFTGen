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

class MushroomFeature extends Feature{
	private $id;

	public function __construct($id){
		$this->id = $id;
	}

	public function place($view, \vftgen\util\Rng $rng, $x, $y, $z){
		for($i = 0; $i < 4; ++$i){
			$bx = $x + $rng->nextInt(4) - $rng->nextInt(4);
			$bz = $z + $rng->nextInt(4) - $rng->nextInt(4);
			if($view->getBlockId($bx, $y, $bz) !== 0){
				continue;
			}
			$below = $view->getBlockId($bx, $y - 1, $bz);
			if($below === \vftgen\util\B::GRASS || $below === \vftgen\util\B::DIRT || $below === \vftgen\util\B::MYCELIUM){
				$view->setBlock($bx, $y, $bz, $this->id, 0);
			}
		}
		return true;
	}
}
