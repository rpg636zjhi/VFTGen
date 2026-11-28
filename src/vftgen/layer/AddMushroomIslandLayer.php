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
namespace vftgen\layer;

class AddMushroomIslandLayer extends Layer{
	public function __construct($seed, $parent){
		parent::__construct($seed, $parent);
	}

	public function fillArea($data, $x, $z, $width, $height){
		$parentWidth = $width + 2;
		$this->parent->fillArea($data, $x - 1, $z - 1, $parentWidth, $height + 2);
		$a = $data->a;
		for($i = 0; $i < $height; ++$i){
			for($j = 0; $j < $width; ++$j){
				$topLeft = $a[$j + 0 + ($i + 0) * $parentWidth];
				$topRight = $a[$j + 2 + ($i + 0) * $parentWidth];
				$bottomLeft = $a[$j + 0 + ($i + 2) * $parentWidth];
				$bottomRight = $a[$j + 2 + ($i + 2) * $parentWidth];
				$center = $a[$j + 1 + ($i + 1) * $parentWidth];
				$this->initRandom($x + $j, $z + $i);
				if($center === 0 && ($topLeft === 0 && $topRight === 0 && $bottomLeft === 0 && $bottomRight === 0)
					&& $this->nextRandom(100) === 0){
					$data->b[$j + $i * $width] = \vftgen\biome\Biomes::MUSHROOM_ISLAND;
				}else{
					$data->b[$j + $i * $width] = $center;
				}
			}
		}
		$data->swap();
	}
}
