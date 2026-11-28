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

class BiomeEdgeLayer extends Layer{
	private $swampEdges;

	public function __construct($seed, $parent, $swampEdges = true){
		parent::__construct($seed, $parent);
		$this->swampEdges = $swampEdges;
	}

	private function checkEdgeStrict($data, $x, $z, $width, $center, $target, $replacement){
		if($center !== $target){
			return false;
		}
		$pw = $width + 2;
		$a = $data->a;
		$north = $a[$x + 1 + ($z + 1 - 1) * $pw];
		$east = $a[$x + 1 + 1 + ($z + 1) * $pw];
		$west = $a[$x + 1 - 1 + ($z + 1) * $pw];
		$south = $a[$x + 1 + ($z + 1 + 1) * $pw];
		if(Layer::isSame($north, $center) && Layer::isSame($east, $center) && Layer::isSame($west, $center)
			&& Layer::isSame($south, $center)){
			$data->b[$x + $z * $width] = $center;
		}else{
			$data->b[$x + $z * $width] = $replacement;
		}
		return true;
	}

	private static function isValidTemperatureEdge($a, $b){
		if(Layer::isSame($a, $b)){
			return true;
		}
		$first = \vftgen\biome\Biomes::get($a);
		$second = \vftgen\biome\Biomes::get($b);
		if($first !== null && $second !== null){
			$fc = $first->getTemperatureCategory();
			$sc = $second->getTemperatureCategory();
			return $fc === $sc || $fc === 2 || $sc === 2;
		}
		return false;
	}

	private function checkEdge($data, $x, $z, $width, $center, $target, $replacement){
		if(Layer::isSame($center, $target)){
			$pw = $width + 2;
			$a = $data->a;
			$north = $a[$x + 1 + ($z + 1 - 1) * $pw];
			$east = $a[$x + 1 + 1 + ($z + 1) * $pw];
			$west = $a[$x + 1 - 1 + ($z + 1) * $pw];
			$south = $a[$x + 1 + ($z + 1 + 1) * $pw];
			if(!self::isValidTemperatureEdge($north, $target) || !self::isValidTemperatureEdge($east, $target)
				|| !self::isValidTemperatureEdge($west, $target) || !self::isValidTemperatureEdge($south, $target)){
				$data->b[$x + $z * $width] = $replacement;
			}else{
				$data->b[$x + $z * $width] = $center;
			}
			return true;
		}
		return false;
	}

	public function fillArea($data, $x, $z, $width, $height){
		$pw = $width + 2;
		$this->parent->fillArea($data, $x - 1, $z - 1, $pw, $height + 2);
		$a = $data->a;
		for($i = 0; $i < $height; ++$i){
			for($j = 0; $j < $width; ++$j){
				$this->initRandom($x + $j, $z + $i);
				$center = $a[$j + 1 + ($i + 1) * $pw];
				if($this->checkEdge($data, $j, $i, $width, $center, \vftgen\biome\Biomes::EXTREME_HILLS, \vftgen\biome\Biomes::EXTREME_HILLS_EDGE)){
					continue;
				}
				if($this->checkEdgeStrict($data, $j, $i, $width, $center, \vftgen\biome\Biomes::MESA_PLATEAU_F, \vftgen\biome\Biomes::MESA)){
					continue;
				}
				if($this->checkEdgeStrict($data, $j, $i, $width, $center, \vftgen\biome\Biomes::MESA_PLATEAU, \vftgen\biome\Biomes::MESA)){
					continue;
				}
				if($this->checkEdgeStrict($data, $j, $i, $width, $center, \vftgen\biome\Biomes::MEGA_TAIGA, \vftgen\biome\Biomes::TAIGA)){
					continue;
				}
				$north = $a[$j + 1 + $i * $pw];
				$east = $a[$j + 2 + ($i + 1) * $pw];
				$west = $a[$j + ($i + 1) * $pw];
				$south = $a[$j + 1 + ($i + 2) * $pw];
				if($center === \vftgen\biome\Biomes::DESERT){
					if($north === \vftgen\biome\Biomes::ICE_PLAINS || $east === \vftgen\biome\Biomes::ICE_PLAINS || $west === \vftgen\biome\Biomes::ICE_PLAINS
						|| $south === \vftgen\biome\Biomes::ICE_PLAINS){
						$data->b[$j + $i * $width] = \vftgen\biome\Biomes::EXTREME_HILLS_PLUS;
					}else{
						$data->b[$j + $i * $width] = $center;
					}
				}elseif($this->swampEdges && $center === \vftgen\biome\Biomes::SWAMPLAND){
					if($north === \vftgen\biome\Biomes::DESERT || $east === \vftgen\biome\Biomes::DESERT || $west === \vftgen\biome\Biomes::DESERT
						|| $south === \vftgen\biome\Biomes::DESERT || $north === \vftgen\biome\Biomes::COLD_TAIGA || $east === \vftgen\biome\Biomes::COLD_TAIGA
						|| $west === \vftgen\biome\Biomes::COLD_TAIGA || $south === \vftgen\biome\Biomes::COLD_TAIGA
						|| $north === \vftgen\biome\Biomes::ICE_PLAINS || $east === \vftgen\biome\Biomes::ICE_PLAINS || $west === \vftgen\biome\Biomes::ICE_PLAINS
						|| $south === \vftgen\biome\Biomes::ICE_PLAINS){
						$data->b[$j + $i * $width] = \vftgen\biome\Biomes::PLAINS;
					}elseif($north === \vftgen\biome\Biomes::JUNGLE || $south === \vftgen\biome\Biomes::JUNGLE || $east === \vftgen\biome\Biomes::JUNGLE
						|| $west === \vftgen\biome\Biomes::JUNGLE){
						$data->b[$j + $i * $width] = \vftgen\biome\Biomes::JUNGLE_EDGE;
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
