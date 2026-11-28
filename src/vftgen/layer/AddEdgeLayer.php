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

class AddEdgeLayer extends Layer{
	const MODE_COOL_WARM = 0;
	const MODE_HEAT_ICE = 1;
	const MODE_INTRODUCE_SPECIAL = 2;

	private $mode;

	public function __construct($seed, $parent, $mode = 0){
		parent::__construct($seed, $parent);
		$this->mode = $mode;
	}

	public function fillArea($data, $x, $z, $width, $height){
		if($this->mode === self::MODE_HEAT_ICE){
			$this->fillHeatIce($data, $x, $z, $width, $height);
		}elseif($this->mode === self::MODE_INTRODUCE_SPECIAL){
			$this->fillIntroduceSpecial($data, $x, $z, $width, $height);
		}else{
			$this->fillCoolWarm($data, $x, $z, $width, $height);
		}
	}

	private function fillCoolWarm($data, $x, $z, $width, $height){
		$parentWidth = $width + 2;
		$this->parent->fillArea($data, $x - 1, $z - 1, $parentWidth, $height + 2);
		$a = $data->a;
		for($i = 0; $i < $height; ++$i){
			for($j = 0; $j < $width; ++$j){
				$this->initRandom($x + $j, $z + $i);
				$center = $a[$j + 1 + ($i + 1) * $parentWidth];
				if($center === 1){
					$north = $a[$j + 1 + $i * $parentWidth];
					$east = $a[$j + 2 + ($i + 1) * $parentWidth];
					$west = $a[$j + ($i + 1) * $parentWidth];
					$south = $a[$j + 1 + ($i + 2) * $parentWidth];
					$cold = $north === 3 || $east === 3 || $west === 3 || $south === 3;
					$icy = $north === 4 || $east === 4 || $west === 4 || $south === 4;
					if($cold || $icy){
						$center = 2;
					}
				}
				$data->b[$j + $i * $width] = $center;
			}
		}
		$data->swap();
	}

	private function fillHeatIce($data, $x, $z, $width, $height){
		$parentWidth = $width + 2;
		$this->parent->fillArea($data, $x - 1, $z - 1, $parentWidth, $height + 2);
		$a = $data->a;
		for($i = 0; $i < $height; ++$i){
			for($j = 0; $j < $width; ++$j){
				$center = $a[$j + 1 + ($i + 1) * $parentWidth];
				if($center === 4){
					$north = $a[$j + 1 + $i * $parentWidth];
					$east = $a[$j + 2 + ($i + 1) * $parentWidth];
					$west = $a[$j + ($i + 1) * $parentWidth];
					$south = $a[$j + 1 + ($i + 2) * $parentWidth];
					$temperate = $north === 2 || $east === 2 || $west === 2 || $south === 2;
					$warm = $north === 1 || $east === 1 || $west === 1 || $south === 1;
					if($warm || $temperate){
						$center = 3;
					}
				}
				$data->b[$j + $i * $width] = $center;
			}
		}
		$data->swap();
	}

	private function fillIntroduceSpecial($data, $x, $z, $width, $height){
		$this->parent->fillArea($data, $x, $z, $width, $height);
		$a = $data->a;
		for($i = 0; $i < $height; ++$i){
			for($j = 0; $j < $width; ++$j){
				$this->initRandom($x + $j, $z + $i);
				$value = $a[$j + $i * $width];
				if($value !== 0 && $this->nextRandom(13) === 0){
					$value |= (($this->nextRandom(15) + 1) << 8) & 0xF00;
				}
				$data->b[$j + $i * $width] = $value;
			}
		}
		$data->swap();
	}
}
