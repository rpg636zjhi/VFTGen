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
namespace vftgen\biome;

final class Biomes{
	const OCEAN = 0;
	const PLAINS = 1;
	const DESERT = 2;
	const EXTREME_HILLS = 3;
	const FOREST = 4;
	const TAIGA = 5;
	const SWAMPLAND = 6;
	const RIVER = 7;
	const HELL = 8;
	const SKY = 9;
	const FROZEN_OCEAN = 10;
	const FROZEN_RIVER = 11;
	const ICE_PLAINS = 12;
	const ICE_MOUNTAINS = 13;
	const MUSHROOM_ISLAND = 14;
	const MUSHROOM_ISLAND_SHORE = 15;
	const BEACH = 16;
	const DESERT_HILLS = 17;
	const FOREST_HILLS = 18;
	const TAIGA_HILLS = 19;
	const EXTREME_HILLS_EDGE = 20;
	const JUNGLE = 21;
	const JUNGLE_HILLS = 22;
	const JUNGLE_EDGE = 23;
	const DEEP_OCEAN = 24;
	const STONE_BEACH = 25;
	const COLD_BEACH = 26;
	const BIRCH_FOREST = 27;
	const BIRCH_FOREST_HILLS = 28;
	const ROOFED_FOREST = 29;
	const COLD_TAIGA = 30;
	const COLD_TAIGA_HILLS = 31;
	const MEGA_TAIGA = 32;
	const MEGA_TAIGA_HILLS = 33;
	const EXTREME_HILLS_PLUS = 34;
	const SAVANNA = 35;
	const SAVANNA_PLATEAU = 36;
	const MESA = 37;
	const MESA_PLATEAU_F = 38;
	const MESA_PLATEAU = 39;

	/** @var Biome[] */
	private static $biomes = [];
	private static $ready = false;

	const H_DEFAULT = [0.1, 0.2];
	const H_RIVER = [-0.5, 0.0];
	const H_OCEAN = [-1.0, 0.1];
	const H_DEEP_OCEAN = [-1.8, 0.1];
	const H_LOWLANDS = [0.125, 0.05];
	const H_TAIGA = [0.2, 0.2];
	const H_MOUNTAINS = [0.45, 0.3];
	const H_HIGHLANDS = [1.5, 0.025];
	const H_EXTREME = [1.0, 0.5];
	const H_BEACH = [0.0, 0.025];
	const H_STONE_BEACH = [0.1, 0.8];
	const H_MUSHROOM = [0.2, 0.3];
	const H_SWAMPLAND = [-0.2, 0.1];

	public static function init(){
		if(self::$ready){
			return;
		}
		self::$ready = true;

		self::make(0, 'ocean', 10, 0x70, self::H_OCEAN)->temperature = 0.5;
		self::make(1, 'plains', 11, 0x8db360, self::H_LOWLANDS);
		$b = self::make(2, 'desert', 1, 0xfa9418, self::H_LOWLANDS);
		$b->temperature = 2.0; $b->downfall = 0.0;
		$b->topBlock = \vftgen\util\B::SAND; $b->fillerBlock = \vftgen\util\B::SAND;
		$b->treeDensity = -999.0; $b->deadBushPerChunk = 2; $b->reedsPerChunk = 50; $b->cactusPerChunk = 10;

		$b = self::make(3, 'extremeHills', 2, 0x606060, self::H_EXTREME);
		$b->temperature = 0.2; $b->downfall = 0.3;
		$b = self::make(4, 'forest', 4, 0x56621, self::H_DEFAULT);
		$b->treeDensity = 10.0; $b->grassPerChunk = 0;
		$b = self::make(5, 'taiga', 16, 0xb6659, self::H_TAIGA);
		$b->temperature = 0.25; $b->downfall = 0.8; $b->leafColor = 0x4eba31;
		$b->treeDensity = 10.0; $b->grassPerChunk = 1; $b->mushroomsPerChunk = 1;
		$b = self::make(6, 'swampland', 15, 0x7f9b2, self::H_SWAMPLAND);
		$b->temperature = 0.8; $b->downfall = 0.5; $b->leafColor = 0x8baf48;
		$b->mushroomsPerChunk = 8; $b->reedsPerChunk = 10; $b->waterlilyPerChunk = 4;
		$b->grassPerChunk = 5; $b->treeDensity = 2.0; $b->flowerPerChunk = 1;
		$b->sandPerChunk = 0; $b->gravelPerChunk = 0; $b->deadBushPerChunk = 1; $b->clayPerChunk = 1;
		self::make(7, 'river', 12, 0xff, self::H_RIVER);
		$b = self::make(8, 'hell', 5, 0xff0000, self::H_DEFAULT);
		$b->temperature = 2.0; $b->downfall = 0.0;
		self::make(9, 'sky', 17, 0x8080ff, self::H_DEFAULT);
		$b = self::make(10, 'frozenOcean', 10, 0x9090a0, self::H_OCEAN);
		$b->snowMin = 0.125; $b->snowMax = 0.25; $b->temperature = 0.0; $b->downfall = 0.5;
		$b = self::make(11, 'frozenRiver', 12, 0xa0a0ff, self::H_RIVER);
		$b->snowMin = 0.125; $b->snowMax = 0.25; $b->temperature = 0.0; $b->downfall = 0.5;
		$b = self::make(12, 'icePlains', 6, 0xffffff, self::H_LOWLANDS);
		$b->snowMin = 0.25; $b->snowMax = 1.0; $b->temperature = 0.0; $b->downfall = 0.5;
		$b = self::make(13, 'iceMountains', 6, 0xa0a0a0, self::H_MOUNTAINS);
		$b->snowMin = 0.25; $b->snowMax = 1.5; $b->temperature = 0.0; $b->downfall = 0.5;
		$b = self::make(14, 'mushroomIsland', 9, 0xff00ff, self::H_MUSHROOM);
		$b->temperature = 0.9; $b->downfall = 1.0; $b->topBlock = \vftgen\util\B::MYCELIUM;
		$b->treeDensity = -100.0; $b->flowerPerChunk = -100; $b->grassPerChunk = -100;
		$b->mushroomsPerChunk = 1; $b->hugeMushroomPerChunk = 1;
		$b = self::make(15, 'mushroomIslandShore', 9, 0xa000ff, self::H_BEACH);
		$b->temperature = 0.9; $b->downfall = 1.0; $b->topBlock = \vftgen\util\B::MYCELIUM;
		$b = self::make(16, 'beach', 0, 0xfade55, self::H_BEACH);
		$b->temperature = 0.8; $b->downfall = 0.4;
		$b->topBlock = \vftgen\util\B::SAND; $b->fillerBlock = \vftgen\util\B::SAND;
		$b->treeDensity = -999.0; $b->deadBushPerChunk = 0; $b->reedsPerChunk = 0; $b->cactusPerChunk = 0;
		$b = self::make(17, 'desertHills', 1, 0xd25f12, self::H_MOUNTAINS);
		$b->temperature = 2.0; $b->downfall = 0.0; $b->topBlock = \vftgen\util\B::SAND; $b->fillerBlock = \vftgen\util\B::SAND;
		$b->treeDensity = -999.0; $b->deadBushPerChunk = 2; $b->reedsPerChunk = 50; $b->cactusPerChunk = 10;
		$b = self::make(18, 'forestHills', 4, 0x22551c, self::H_MOUNTAINS);
		$b->treeDensity = 10.0; $b->grassPerChunk = 0;
		$b = self::make(19, 'taigaHills', 16, 0x163933, self::H_MOUNTAINS);
		$b->temperature = 0.25; $b->downfall = 0.8; $b->leafColor = 0x4eba31;
		$b->treeDensity = 10.0; $b->grassPerChunk = 1; $b->mushroomsPerChunk = 1;
		$b = self::make(20, 'extremeHillsEdge', 2, 0x72789a, [0.8, 0.4]);
		$b->temperature = 0.2; $b->downfall = 0.3;
		$b = self::make(21, 'jungle', 7, 0x537b09, self::H_DEFAULT);
		$b->temperature = 0.95; $b->downfall = 0.9; $b->leafColor = 0x537b09;
		$b->grassPerChunk = 25; $b->flowerPerChunk = 4; $b->treeDensity = 25.0;
		$b = self::make(22, 'jungleHills', 7, 0x2c4205, self::H_MOUNTAINS);
		$b->temperature = 0.95; $b->downfall = 0.9; $b->leafColor = 0x537b09;
		$b->grassPerChunk = 25; $b->flowerPerChunk = 4; $b->treeDensity = 25.0;
		$b = self::make(23, 'jungleEdge', 7, 0x628b17, self::H_DEFAULT);
		$b->temperature = 0.95; $b->downfall = 0.8; $b->leafColor = 0x537b09;
		$b->grassPerChunk = 25; $b->flowerPerChunk = 4; $b->treeDensity = 25.0;
		self::make(24, 'deepOcean', 10, 0x30, self::H_DEEP_OCEAN);
		$b = self::make(25, 'stoneBeach', 14, 0xa2a284, self::H_STONE_BEACH);
		$b->temperature = 0.2; $b->downfall = 0.3; $b->topBlock = \vftgen\util\B::STONE; $b->fillerBlock = \vftgen\util\B::STONE;
		$b->treeDensity = -999.0; $b->deadBushPerChunk = 0; $b->reedsPerChunk = 0; $b->cactusPerChunk = 0;
		$b = self::make(26, 'coldBeach', 0, 0xfaf0c0, self::H_BEACH);
		$b->temperature = 0.05; $b->downfall = 0.3; $b->snowMin = 0.125; $b->snowMax = 0.25;
		$b->topBlock = \vftgen\util\B::SAND; $b->fillerBlock = \vftgen\util\B::SAND;
		$b->treeDensity = -999.0; $b->deadBushPerChunk = 0; $b->reedsPerChunk = 0; $b->cactusPerChunk = 0;
		$b = self::make(27, 'forest', 4, 0x307444, self::H_DEFAULT);
		$b->variant = 2; $b->temperature = 0.6; $b->downfall = 0.6;
		$b->treeDensity = 10.0; $b->grassPerChunk = 0;
		$b = self::make(28, 'forestHills', 4, 0x1f5f32, self::H_MOUNTAINS);
		$b->variant = 2; $b->temperature = 0.6; $b->downfall = 0.6;
		$b->treeDensity = 10.0; $b->grassPerChunk = 0;
		$b = self::make(29, 'forest', 4, 0x40511a, self::H_DEFAULT);
		$b->variant = 3; $b->treeDensity = -999.0; $b->grassPerChunk = 0;
		$b = self::make(30, 'coldTaiga', 16, 0x31554a, self::H_TAIGA);
		$b->temperature = -0.5; $b->downfall = 0.4; $b->snowMin = 0.125; $b->snowMax = 0.5;
		$b->leafColor = 0x4eba31; $b->treeDensity = 10.0; $b->grassPerChunk = 1; $b->mushroomsPerChunk = 1;
		$b = self::make(31, 'coldTaiga', 16, 0x243f36, self::H_MOUNTAINS);
		$b->temperature = -0.5; $b->downfall = 0.4; $b->snowMin = 0.125; $b->snowMax = 0.5;
		$b->leafColor = 0x4eba31; $b->treeDensity = 10.0; $b->grassPerChunk = 1; $b->mushroomsPerChunk = 1;
		$b = self::make(32, 'taiga', 16, 0x596651, self::H_TAIGA);
		$b->variant = 1; $b->temperature = 0.3; $b->downfall = 0.8;
		$b->treeDensity = 10.0; $b->grassPerChunk = 7; $b->deadBushPerChunk = 1; $b->mushroomsPerChunk = 3;
		$b = self::make(33, 'taiga', 16, 0x454f3e, self::H_MOUNTAINS);
		$b->variant = 1; $b->temperature = 0.3; $b->downfall = 0.8;
		$b->treeDensity = 10.0; $b->grassPerChunk = 7; $b->deadBushPerChunk = 1; $b->mushroomsPerChunk = 3;
		$b = self::make(34, 'extremeHillsPlus', 2, 0x507050, self::H_EXTREME);
		$b->variant = 1; $b->temperature = 0.2; $b->downfall = 0.3; $b->treeDensity = 3.0;
		$b = self::make(35, 'savanna', 13, 0xbdb25f, self::H_LOWLANDS);
		$b->temperature = 1.2; $b->downfall = 0.0; $b->treeDensity = 1.0; $b->flowerPerChunk = 4; $b->grassPerChunk = 20;
		$b = self::make(36, 'savanna', 13, 0xa79d64, self::H_HIGHLANDS);
		$b->temperature = 1.0; $b->downfall = 0.0; $b->treeDensity = 1.0; $b->flowerPerChunk = 4; $b->grassPerChunk = 20;
		$b = self::make(37, 'mesa', 8, 0xd94515, self::H_DEFAULT);
		$b->temperature = 2.0; $b->downfall = 0.0; $b->topBlock = \vftgen\util\B::SAND; $b->topBlockData = 1;
		$b->fillerBlock = \vftgen\util\B::HARDENED_CLAY;
		$b->treeDensity = -999.0; $b->flowerPerChunk = 0; $b->deadBushPerChunk = 20;
		$b->reedsPerChunk = 3; $b->cactusPerChunk = 5;
		$b = self::make(38, 'mesa', 8, 0xb09765, self::H_DEFAULT);
		$b->mesaForest = true;
		$b->temperature = 2.0; $b->downfall = 0.0; $b->topBlock = \vftgen\util\B::SAND; $b->topBlockData = 1;
		$b->fillerBlock = \vftgen\util\B::HARDENED_CLAY;
		$b->treeDensity = 5.0; $b->flowerPerChunk = 0; $b->deadBushPerChunk = 20;
		$b->reedsPerChunk = 3; $b->cactusPerChunk = 5;
		$b = self::make(39, 'mesa', 8, 0xca8c65, self::H_HIGHLANDS);
		$b->temperature = 2.0; $b->downfall = 0.0; $b->topBlock = \vftgen\util\B::SAND; $b->topBlockData = 1;
		$b->fillerBlock = \vftgen\util\B::HARDENED_CLAY;
		$b->treeDensity = -999.0; $b->flowerPerChunk = 0; $b->deadBushPerChunk = 20;
		$b->reedsPerChunk = 3; $b->cactusPerChunk = 5;

		// 变异群系：原版 MutatedBiome + 各 createMutatedCopy 的调整
		$ids = [0, 1, 2, 3, 4, 5, 6, 7, 9, 12, 21, 23, 30, 35, 36, 37, 38, 39, 27, 28, 29, 32, 33, 34];
		foreach($ids as $id){
			$base = self::$biomes[$id];
			$copy = clone $base;
			$copy->id = $id + 128;
			$copy->mutated = true;
			$copy->name = $base->name . " \vftgen\util\M";
			// MutatedBiome 构造函数：depth +0.1，scale +0.2
			$copy->depth = $base->depth + 0.1;
			$copy->scale = $base->scale + 0.2;
			switch($id){
				case Biomes::FOREST:
					$copy->variant = 1; // 繁花森林
					$copy->treeDensity = 1.0;
					$copy->flowerPerChunk = 100;
					$copy->grassPerChunk = 1;
					break;
				case Biomes::BIRCH_FOREST:
				case Biomes::BIRCH_FOREST_HILLS:
					$copy->variant = 4; // 高白桦
					break;
				case Biomes::ICE_PLAINS:
				case Biomes::ICE_MOUNTAINS:
					$copy->iceSpikes = true;
					$copy->depth = $base->depth + 0.3;
					$copy->scale = $base->scale + 0.4;
					break;
				case Biomes::MEGA_TAIGA:
				case Biomes::MEGA_TAIGA_HILLS:
					$copy->variant = 2; // 巨型云杉
					break;
				case Biomes::SAVANNA:
				case Biomes::SAVANNA_PLATEAU:
					$copy->treeDensity = 2.0;
					$copy->flowerPerChunk = 2;
					$copy->grassPerChunk = 5;
					// 原版 MutatedSavannaBiome：温度/深度/scale 单独调整
					$copy->temperature = $base->temperature * 0.5 + 0.5;
					$copy->depth = $base->depth * 0.5 + 0.3;
					$copy->scale = $base->scale * 0.5 + 1.2;
					break;
				case Biomes::MESA:
				case Biomes::MESA_PLATEAU_F:
				case Biomes::MESA_PLATEAU:
					// 除 bryce（原版 mesa 37 自带）外，其余变异 mesa 用山地高度
					if($id !== Biomes::MESA){
						$copy->depth = 0.45;
						$copy->scale = 0.3;
					}else{
						$copy->mesaBryce = true;
					}
					$copy->mesaForest = ($id === Biomes::MESA_PLATEAU_F);
					break;
				case Biomes::EXTREME_HILLS:
				case Biomes::EXTREME_HILLS_PLUS:
					$copy->depth = $base->depth;
					$copy->scale = $base->scale;
					$copy->variant = 2;
					break;
				case Biomes::JUNGLE:
				case Biomes::JUNGLE_EDGE:
				case Biomes::JUNGLE_HILLS:
					$copy->bigJungle = true;
					break;
				case Biomes::PLAINS:
					$copy->flowerPerChunk = 15;
					$copy->grassPerChunk = 5;
					break;
			}
			self::$biomes[$copy->id] = $copy;
		}
	}

	private static function make($id, $kind, $type, $color, array $height){
		$b = new Biome($id, $kind, $type);
		$b->color = $color;
		$b->oddColor = $color;
		$b->depth = $height[0];
		$b->scale = $height[1];
		self::$biomes[$id] = $b;
		return $b;
	}

	/** @return Biome|null */
	public static function get($id){
		self::init();
		return isset(self::$biomes[$id]) ? self::$biomes[$id] : null;
	}

	/** @return Biome */
	public static function require_($id){
		$b = self::get($id);
		return $b !== null ? $b : self::$biomes[Biomes::PLAINS];
	}
}

/**
 * 原版 BiomeSource：两层群系图。
 *  biomeLayer：1:4，用于 prepareHeights 的 5x5 与 getSpawn 的 10x10；
 *  blockLayer：1:1（\vftgen\layer\VoronoiZoom 后），写入区块的每列群系。
 */
