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

class IslandLayer extends Layer{
	public function fillArea($data, $x, $z, $width, $height){
		for($i = 0; $i < $height; ++$i){
			for($j = 0; $j < $width; ++$j){
				$this->initRandom($x + $j, $z + $i);
				$data->b[$j + $i * $width] = $this->nextRandom(10) === 0 ? 1 : 0;
			}
		}
		if($x > -$width && $x <= 0 && $z > -$height && $z <= 0){
			$data->b[-$x + -$z * $width] = 1;
		}
		$data->swap();
	}
}
