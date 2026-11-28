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

class SmoothLayer extends Layer{
	public function __construct($seed, $parent){
		parent::__construct($seed, $parent);
	}

	public function fillArea($data, $x, $z, $width, $height){
		$pw = $width + 2;
		$this->parent->fillArea($data, $x - 1, $z - 1, $pw, $height + 2);
		$a = $data->a;
		for($i = 0; $i < $height; ++$i){
			for($j = 0; $j < $width; ++$j){
				$west = $a[$j + ($i + 1) * $pw];
				$east = $a[$j + 2 + ($i + 1) * $pw];
				$north = $a[$j + 1 + $i * $pw];
				$south = $a[$j + 1 + ($i + 2) * $pw];
				$center = $a[$j + 1 + ($i + 1) * $pw];
				if($west === $east && $north === $south){
					$this->initRandom($x + $j, $z + $i);
					$center = $this->nextRandom(2) === 0 ? $west : $north;
				}else{
					if($west === $east){
						$center = $west;
					}
					if($north === $south){
						$center = $north;
					}
				}
				$data->b[$j + $i * $width] = $center;
			}
		}
		$data->swap();
	}
}
