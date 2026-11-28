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

class AddIslandLayer extends Layer{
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
				if($center === 0 && ($topLeft !== 0 || $topRight !== 0 || $bottomLeft !== 0 || $bottomRight !== 0)){
					$bound = 1;
					$chosen = 1;
					if($topLeft !== 0 && $this->nextRandom($bound++) === 0) $chosen = $topLeft;
					if($topRight !== 0 && $this->nextRandom($bound++) === 0) $chosen = $topRight;
					if($bottomLeft !== 0 && $this->nextRandom($bound++) === 0) $chosen = $bottomLeft;
					if($bottomRight !== 0 && $this->nextRandom($bound++) === 0) $chosen = $bottomRight;
					if($this->nextRandom(3) === 0){
						$data->b[$j + $i * $width] = $chosen;
					}elseif($chosen === 4){
						$data->b[$j + $i * $width] = 4;
					}else{
						$data->b[$j + $i * $width] = 0;
					}
				}elseif($center > 0 && ($topLeft === 0 || $topRight === 0 || $bottomLeft === 0 || $bottomRight === 0)){
					if($this->nextRandom(5) === 0){
						$data->b[$j + $i * $width] = $center === 4 ? 4 : 0;
					}else{
						$data->b[$j + $i * $width] = $center;
					}
				}else{
					$data->b[$j + $i * $width] = $center;
				}
			}
		}
		$data->swap();
	}
}
