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

class BlobFeature extends Feature{
	private $id;
	private $radius;
	private $data;

	public function __construct($id, $radius, $data = 0){
		$this->id = $id;
		$this->radius = $radius;
		$this->data = $data;
	}

	public function place($view, \vftgen\util\Rng $rng, $x, $y, $z){
		if($y < 1 || $y > 126){
			return false;
		}
		$r = $rng->nextInt($this->radius) + 2;
		$rad = $r;
		for($ox = -$rad; $ox <= $rad; ++$ox){
			for($oz = -$rad; $oz <= $rad; ++$oz){
				for($oy = -$rad; $oy <= $rad; ++$oy){
					if($ox * $ox + $oy * $oy + $oz * $oz > $rad * $rad){
						continue;
					}
					$id = $view->getBlockId($x + $ox, $y + $oy, $z + $oz);
					if($id === \vftgen\util\B::STONE || $id === \vftgen\util\B::DIRT || $id === \vftgen\util\B::GRASS || $id === \vftgen\util\B::SAND){
						$view->setBlock($x + $ox, $y + $oy, $z + $oz, $this->id, $this->data);
					}
				}
			}
		}
		return true;
	}
}

/** 树：原版 Oak/Birch/Spruce/Pine/Jungle/Acacia/Roof/Swamp/Savanna */
