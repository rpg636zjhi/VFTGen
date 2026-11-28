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

class AddSnowLayer extends Layer{
	public function __construct($seed, $parent){
		parent::__construct($seed, $parent);
	}

	public function fillArea($data, $x, $z, $width, $height){
		$parentWidth = $width + 2;
		$this->parent->fillArea($data, $x - 1, $z - 1, $parentWidth, $height + 2);
		$a = $data->a;
		for($i = 0; $i < $height; ++$i){
			for($j = 0; $j < $width; ++$j){
				$center = $a[$j + 1 + ($i + 1) * $parentWidth];
				$this->initRandom($x + $j, $z + $i);
				if($center === 0){
					$data->b[$j + $i * $width] = 0;
				}else{
					$climate = $this->nextRandom(6);
					if($climate === 0){
						$climate = 4;
					}elseif($climate <= 1){
						$climate = 3;
					}else{
						$climate = 1;
					}
					$data->b[$j + $i * $width] = $climate;
				}
			}
		}
		$data->swap();
	}
}
