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

class ShoreLayer extends Layer{
	public function __construct($seed, $parent){
		parent::__construct($seed, $parent);
	}

	private function replaceIfNeighborOcean($data, $x, $z, $width, $center, $replacement){
		if(Layer::isOcean($center)){
			$data->b[$x + $z * $width] = $center;
			return;
		}
		$a = $data->a;
		$north = $a[$x + 1 + $z * ($width + 2)];
		$east = $a[$x + 2 + ($z + 1) * ($width + 2)];
		$west = $a[$x + ($z + 1) * ($width + 2)];
		$south = $a[$x + 1 + ($z + 2) * ($width + 2)];
		if(!Layer::isOcean($north) && !Layer::isOcean($east) && !Layer::isOcean($west) && !Layer::isOcean($south)){
			$data->b[$x + $z * $width] = $center;
		}else{
			$data->b[$x + $z * $width] = $replacement;
		}
	}

	private static function isJungleCompatible($id){
		$b = \vftgen\biome\Biomes::get($id);
		if($b !== null && $b->biomeType === 7){
			return true;
		}
		return $id === \vftgen\biome\Biomes::JUNGLE_EDGE || $id === \vftgen\biome\Biomes::JUNGLE || $id === \vftgen\biome\Biomes::JUNGLE_HILLS
			|| $id === \vftgen\biome\Biomes::FOREST || $id === \vftgen\biome\Biomes::TAIGA || Layer::isOcean($id);
	}

	private static function isMesa($id){
		$b = \vftgen\biome\Biomes::get($id);
		return $b !== null && $b->biomeType === 8;
	}

	public function fillArea($data, $x, $z, $width, $height){
		$pw = $width + 2;
		$this->parent->fillArea($data, $x - 1, $z - 1, $pw, $height + 2);
		$a = $data->a;
		for($i = 0; $i < $height; ++$i){
			for($j = 0; $j < $width; ++$j){
				$this->initRandom($x + $j, $z + $i);
				$center = $a[$j + 1 + ($i + 1) * $pw];
				$biome = \vftgen\biome\Biomes::get($center);
				$north = $a[$j + 1 + $i * $pw];
				$east = $a[$j + 2 + ($i + 1) * $pw];
				$west = $a[$j + ($i + 1) * $pw];
				$south = $a[$j + 1 + ($i + 2) * $pw];
				if($center === \vftgen\biome\Biomes::MUSHROOM_ISLAND){
					if($north === \vftgen\biome\Biomes::OCEAN || $east === \vftgen\biome\Biomes::OCEAN || $west === \vftgen\biome\Biomes::OCEAN || $south === \vftgen\biome\Biomes::OCEAN){
						$data->b[$j + $i * $width] = \vftgen\biome\Biomes::MUSHROOM_ISLAND_SHORE;
					}else{
						$data->b[$j + $i * $width] = $center;
					}
				}elseif($biome !== null && $biome->biomeType === 7){
					if(!self::isJungleCompatible($north) || !self::isJungleCompatible($east)
						|| !self::isJungleCompatible($west) || !self::isJungleCompatible($south)){
						$data->b[$j + $i * $width] = \vftgen\biome\Biomes::JUNGLE_EDGE;
					}elseif(Layer::isOcean($north) || Layer::isOcean($east) || Layer::isOcean($west) || Layer::isOcean($south)){
						$data->b[$j + $i * $width] = \vftgen\biome\Biomes::BEACH;
					}else{
						$data->b[$j + $i * $width] = $center;
					}
				}elseif($center === \vftgen\biome\Biomes::EXTREME_HILLS || $center === \vftgen\biome\Biomes::EXTREME_HILLS_PLUS
					|| $center === \vftgen\biome\Biomes::EXTREME_HILLS_EDGE){
					$this->replaceIfNeighborOcean($data, $j, $i, $width, $center, \vftgen\biome\Biomes::STONE_BEACH);
				}elseif($biome !== null && $biome->isSnowCovered()){
					$this->replaceIfNeighborOcean($data, $j, $i, $width, $center, \vftgen\biome\Biomes::COLD_BEACH);
				}elseif($center === \vftgen\biome\Biomes::MESA || $center === \vftgen\biome\Biomes::MESA_PLATEAU_F){
					if(Layer::isOcean($north) || Layer::isOcean($east) || Layer::isOcean($west) || Layer::isOcean($south)){
						$data->b[$j + $i * $width] = $center;
					}elseif(!self::isMesa($north) || !self::isMesa($east) || !self::isMesa($west) || !self::isMesa($south)){
						$data->b[$j + $i * $width] = \vftgen\biome\Biomes::DESERT;
					}else{
						$data->b[$j + $i * $width] = $center;
					}
				}elseif($center !== \vftgen\biome\Biomes::OCEAN && $center !== \vftgen\biome\Biomes::DEEP_OCEAN && $center !== \vftgen\biome\Biomes::RIVER
					&& $center !== \vftgen\biome\Biomes::SWAMPLAND){
					if(!Layer::isOcean($north) && !Layer::isOcean($east) && !Layer::isOcean($west) && !Layer::isOcean($south)){
						$data->b[$j + $i * $width] = $center;
					}else{
						$data->b[$j + $i * $width] = \vftgen\biome\Biomes::BEACH;
					}
				}else{
					$data->b[$j + $i * $width] = $center;
				}
			}
		}
		$data->swap();
	}
}
