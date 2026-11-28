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

class RiverMixerLayer extends Layer{
	private $biomeLayer;
	private $riverLayer;

	public function __construct($seed, $biomeLayer, $riverLayer){
		parent::__construct($seed, null);
		$this->biomeLayer = $biomeLayer;
		$this->riverLayer = $riverLayer;
	}

	public function init($seed){
		$this->biomeLayer->init($seed);
		$this->riverLayer->init($seed);
		parent::init($seed);
	}

	public function fillArea($data, $x, $z, $width, $height){
		$this->biomeLayer->fillArea($data, $x, $z, $width, $height);
		$riverData = new LayerData($width * $height);
		$this->riverLayer->fillArea($riverData, $x, $z, $width, $height);
		$a = $data->a;
		$r = $riverData->a;
		$count = $width * $height;
		for($i = 0; $i < $count; ++$i){
			$v = $a[$i];
			if($v !== \vftgen\biome\Biomes::OCEAN && $v !== \vftgen\biome\Biomes::DEEP_OCEAN){
				if($r[$i] === \vftgen\biome\Biomes::RIVER){
					if($v === \vftgen\biome\Biomes::ICE_PLAINS){
						$data->b[$i] = \vftgen\biome\Biomes::FROZEN_RIVER;
					}elseif($v !== \vftgen\biome\Biomes::MUSHROOM_ISLAND && $v !== \vftgen\biome\Biomes::MUSHROOM_ISLAND_SHORE){
						$data->b[$i] = $r[$i] & 255;
					}else{
						$data->b[$i] = \vftgen\biome\Biomes::MUSHROOM_ISLAND_SHORE;
					}
				}else{
					$data->b[$i] = $v;
				}
			}else{
				$data->b[$i] = $v;
			}
		}
		$data->swap();
	}
}
