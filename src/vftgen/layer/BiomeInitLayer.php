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

class BiomeInitLayer extends Layer{
	private $warmBiomes = [];
	private $mediumBiomes = [];
	private $coldBiomes = [];
	private $iceBiomes = [];

	public function __construct($seed, $parent, $type = 1){
		parent::__construct($seed, $parent);
		$this->warmBiomes = [\vftgen\biome\Biomes::DESERT, \vftgen\biome\Biomes::DESERT, \vftgen\biome\Biomes::DESERT, \vftgen\biome\Biomes::SAVANNA, \vftgen\biome\Biomes::SAVANNA, \vftgen\biome\Biomes::PLAINS];
		$this->mediumBiomes = [\vftgen\biome\Biomes::FOREST];
		if($type === 1){
			$this->mediumBiomes[] = \vftgen\biome\Biomes::ROOFED_FOREST;
		}
		$this->mediumBiomes[] = \vftgen\biome\Biomes::EXTREME_HILLS;
		$this->mediumBiomes[] = \vftgen\biome\Biomes::PLAINS;
		$this->mediumBiomes[] = \vftgen\biome\Biomes::PLAINS;
		$this->mediumBiomes[] = \vftgen\biome\Biomes::PLAINS;
		$this->mediumBiomes[] = \vftgen\biome\Biomes::BIRCH_FOREST;
		$this->mediumBiomes[] = \vftgen\biome\Biomes::SWAMPLAND;
		$this->coldBiomes = [\vftgen\biome\Biomes::FOREST, \vftgen\biome\Biomes::EXTREME_HILLS, \vftgen\biome\Biomes::TAIGA, \vftgen\biome\Biomes::PLAINS];
		$this->iceBiomes = [\vftgen\biome\Biomes::ICE_PLAINS, \vftgen\biome\Biomes::ICE_PLAINS, \vftgen\biome\Biomes::ICE_PLAINS, \vftgen\biome\Biomes::COLD_TAIGA];
	}

	public function fillArea($data, $x, $z, $width, $height){
		$this->parent->fillArea($data, $x, $z, $width, $height);
		$a = $data->a;
		for($i = 0; $i < $height; ++$i){
			for($j = 0; $j < $width; ++$j){
				$this->initRandom($x + $j, $z + $i);
				$biome = $a[$j + $i * $width];
				$special = ($biome & 0xF00) >> 8;
				$biome = $biome & ~0xF00;
				if(Layer::isOcean($biome)){
					$data->b[$j + $i * $width] = $biome;
				}elseif($biome === \vftgen\biome\Biomes::MUSHROOM_ISLAND){
					$data->b[$j + $i * $width] = $biome;
				}elseif($biome === 1){
					if($special > 0){
						$data->b[$j + $i * $width] = $this->nextRandom(3) === 0 ? \vftgen\biome\Biomes::MESA_PLATEAU : \vftgen\biome\Biomes::MESA_PLATEAU_F;
					}else{
						$data->b[$j + $i * $width] = $this->warmBiomes[$this->nextRandom(6)];
					}
				}elseif($biome === 2){
					if($special > 0){
						$data->b[$j + $i * $width] = \vftgen\biome\Biomes::JUNGLE;
					}else{
						$data->b[$j + $i * $width] = $this->mediumBiomes[$this->nextRandom(count($this->mediumBiomes))];
					}
				}elseif($biome === 3){
					if($special > 0){
						$data->b[$j + $i * $width] = \vftgen\biome\Biomes::MEGA_TAIGA;
					}else{
						$data->b[$j + $i * $width] = $this->coldBiomes[$this->nextRandom(4)];
					}
				}elseif($biome === 4){
					$data->b[$j + $i * $width] = $this->iceBiomes[$this->nextRandom(4)];
				}else{
					$data->b[$j + $i * $width] = \vftgen\biome\Biomes::MUSHROOM_ISLAND;
				}
			}
		}
		$data->swap();
	}
}
