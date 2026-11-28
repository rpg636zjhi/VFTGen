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

class RiverLayer extends Layer{
	public function __construct($seed, $parent){
		parent::__construct($seed, $parent);
	}

	private static function riverFilter($value){
		return $value > 1 ? 2 + ($value & 1) : $value;
	}

	public function fillArea($data, $x, $z, $width, $height){
		$pw = $width + 2;
		$this->parent->fillArea($data, $x - 1, $z - 1, $pw, $height + 2);
		$a = $data->a;
		for($i = 0; $i < $height; ++$i){
			for($j = 0; $j < $width; ++$j){
				$west = self::riverFilter($a[$j + 0 + ($i + 1) * $pw]);
				$east = self::riverFilter($a[$j + 2 + ($i + 1) * $pw]);
				$north = self::riverFilter($a[$j + 1 + ($i + 0) * $pw]);
				$south = self::riverFilter($a[$j + 1 + ($i + 2) * $pw]);
				$center = self::riverFilter($a[$j + 1 + ($i + 1) * $pw]);
				$data->b[$j + $i * $width] = ($center !== $west || $center !== $north || $center !== $east
					|| $center !== $south) ? \vftgen\biome\Biomes::RIVER : -1;
			}
		}
		$data->swap();
	}
}
