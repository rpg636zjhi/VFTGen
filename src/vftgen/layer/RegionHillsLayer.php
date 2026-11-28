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

class RegionHillsLayer extends Layer{
	private $riverLayer;

	public function __construct($seed, $parent, $riverLayer){
		parent::__construct($seed, $parent);
		$this->riverLayer = $riverLayer;
	}

	public function fillArea($data, $x, $z, $width, $height){
		$pw = $width + 2;
		$this->parent->fillArea($data, $x - 1, $z - 1, $pw, $height + 2);
		$riverData = new LayerData($pw * ($height + 2));
		$this->riverLayer->fillArea($riverData, $x - 1, $z - 1, $pw, $height + 2);
		$a = $data->a;
		$r = $riverData->a;
		for($i = 0; $i < $height; ++$i){
			for($j = 0; $j < $width; ++$j){
				$this->initRandom($x + $j, $z + $i);
				$biome = $a[$j + 1 + ($i + 1) * $pw];
				$river = $r[$j + 1 + ($i + 1) * $pw];
				$mutateHills = ($river - 2) % 29 === 0;
				if($biome !== 0 && $river >= 2 && ($river - 2) % 29 === 1 && $biome < 128){
					$data->b[$j + $i * $width] = \vftgen\biome\Biomes::get($biome + 128) !== null ? $biome + 128 : $biome;
				}elseif($this->nextRandom(3) !== 0 && !$mutateHills){
					$data->b[$j + $i * $width] = $biome;
				}else{
					$hills = $this->hillOf($biome);
					if($hills === null){
						$data->b[$j + $i * $width] = $biome;
						continue;
					}
					if($mutateHills && $hills !== $biome){
						if(\vftgen\biome\Biomes::get($hills + 128) !== null){
							$hills += 128;
						}else{
							$hills = $biome;
						}
					}
					if($hills === $biome){
						$data->b[$j + $i * $width] = $biome;
					}else{
						$north = $a[$j + 1 + $i * $pw];
						$east = $a[$j + 2 + ($i + 1) * $pw];
						$west = $a[$j + ($i + 1) * $pw];
						$south = $a[$j + 1 + ($i + 2) * $pw];
						$same = 0;
						if(Layer::isSame($north, $biome)) ++$same;
						if(Layer::isSame($east, $biome)) ++$same;
						if(Layer::isSame($west, $biome)) ++$same;
						if(Layer::isSame($south, $biome)) ++$same;
						$data->b[$j + $i * $width] = $same >= 3 ? $hills : $biome;
					}
				}
			}
		}
		$data->swap();
	}

	private function hillOf($biome){
		switch($biome){
			case \vftgen\biome\Biomes::DESERT: return \vftgen\biome\Biomes::DESERT_HILLS;
			case \vftgen\biome\Biomes::FOREST: return \vftgen\biome\Biomes::FOREST_HILLS;
			case \vftgen\biome\Biomes::BIRCH_FOREST: return \vftgen\biome\Biomes::BIRCH_FOREST_HILLS;
			case \vftgen\biome\Biomes::ROOFED_FOREST: return \vftgen\biome\Biomes::PLAINS;
			case \vftgen\biome\Biomes::TAIGA: return \vftgen\biome\Biomes::TAIGA_HILLS;
			case \vftgen\biome\Biomes::MEGA_TAIGA: return \vftgen\biome\Biomes::MEGA_TAIGA_HILLS;
			case \vftgen\biome\Biomes::COLD_TAIGA: return \vftgen\biome\Biomes::COLD_TAIGA_HILLS;
			case \vftgen\biome\Biomes::PLAINS: return $this->nextRandom(3) === 0 ? \vftgen\biome\Biomes::FOREST_HILLS : \vftgen\biome\Biomes::FOREST;
			case \vftgen\biome\Biomes::ICE_PLAINS: return \vftgen\biome\Biomes::ICE_MOUNTAINS;
			case \vftgen\biome\Biomes::JUNGLE: return \vftgen\biome\Biomes::JUNGLE_HILLS;
			case \vftgen\biome\Biomes::OCEAN: return \vftgen\biome\Biomes::DEEP_OCEAN;
			case \vftgen\biome\Biomes::EXTREME_HILLS: return \vftgen\biome\Biomes::EXTREME_HILLS_PLUS;
			case \vftgen\biome\Biomes::SAVANNA: return \vftgen\biome\Biomes::SAVANNA_PLATEAU;
			case \vftgen\biome\Biomes::MESA_PLATEAU_F: return \vftgen\biome\Biomes::MESA;
		}
		if($biome === \vftgen\biome\Biomes::DEEP_OCEAN && $this->nextRandom(3) === 0){
			return $this->nextRandom(2) === 0 ? \vftgen\biome\Biomes::PLAINS : \vftgen\biome\Biomes::FOREST;
		}
		return null;
	}
}
