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

class ZoomLayer extends Layer{
	public function fillArea($data, $x, $z, $width, $height){
		$parentX = $x >> 1;
		$parentZ = $z >> 1;
		$parentWidth = ($width >> 1) + 2;
		$parentHeight = ($height >> 1) + 2;
		$this->parent->fillArea($data, $parentX, $parentZ, $parentWidth, $parentHeight);

		$tempWidth = ($parentWidth - 1) << 1;
		$temp = array_fill(0, max(1, $tempWidth * max(1, ($parentHeight - 1) << 1)), 0);
		$a = $data->a;

		for($row = 0; $row < $parentHeight - 1; ++$row){
			$index = ($row << 1) * $tempWidth;
			$topLeft = $a[$row * $parentWidth];
			$bottomLeft = $a[($row + 1) * $parentWidth];
			for($col = 0; $col < $parentWidth - 1; ++$col){
				$this->initRandom(($col + $parentX) << 1, ($row + $parentZ) << 1);
				$topRight = $a[$col + 1 + $row * $parentWidth];
				$bottomRight = $a[$col + 1 + ($row + 1) * $parentWidth];
				$temp[$index] = $topLeft;
				$temp[$index++ + $tempWidth] = $this->randomOf([$topLeft, $bottomLeft]);
				$temp[$index] = $this->randomOf([$topLeft, $topRight]);
				$temp[$index++ + $tempWidth] = $this->modeOrRandom($topLeft, $topRight, $bottomLeft, $bottomRight);
				$topLeft = $topRight;
				$bottomLeft = $bottomRight;
			}
		}

		for($row = 0; $row < $height; ++$row){
			$source = ($row + ($z & 1)) * $tempWidth + ($x & 1);
			for($col = 0; $col < $width; ++$col){
				$data->b[$row * $width + $col] = $temp[$source + $col];
			}
		}
		$data->swap();
	}

	public static function zoom($seed, $layer, $count){
		$result = $layer;
		for($i = 0; $i < $count; ++$i){
			$result = new ZoomLayer($seed + 1, $result);
		}
		return $result;
	}
}
