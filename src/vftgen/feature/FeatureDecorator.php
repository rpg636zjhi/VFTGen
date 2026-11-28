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
namespace vftgen\feature;

class FeatureDecorator{
	/** @var \vftgen\generator\VanillaGenerator */
	private $gen;
	private $f = [];
	/** @var \vftgen\structure\StructureFeature[] */
	private $structures = [];

	public function __construct(\vftgen\generator\VanillaGenerator $gen){
		$this->gen = $gen;
		$this->f = [
			'dirtOre' => new OreFeature(\vftgen\util\B::DIRT, 33),
			'gravelOre' => new OreFeature(\vftgen\util\B::GRAVEL, 33),
			'granite' => new OreFeature(\vftgen\util\B::STONE, 33, 1),
			'diorite' => new OreFeature(\vftgen\util\B::STONE, 33, 3),
			'andesite' => new OreFeature(\vftgen\util\B::STONE, 33, 5),
			'coalOre' => new OreFeature(\vftgen\util\B::COAL_ORE, 17),
			'ironOre' => new OreFeature(\vftgen\util\B::IRON_ORE, 9),
			'goldOre' => new OreFeature(\vftgen\util\B::GOLD_ORE, 9),
			'redStoneOre' => new OreFeature(\vftgen\util\B::REDSTONE_ORE, 8),
			'diamondOre' => new OreFeature(\vftgen\util\B::DIAMOND_ORE, 8),
			'lapisOre' => new OreFeature(\vftgen\util\B::LAPIS_ORE, 7),
			'emeraldOre' => new OreFeature(\vftgen\util\B::EMERALD_ORE, 8),
			'sand' => new SandFeature(\vftgen\util\B::SAND, 7),
			'clay' => new ClayFeature(4),
			'gravel' => new SandFeature(\vftgen\util\B::GRAVEL, 6),
			'mossStone' => new BlobFeature(\vftgen\util\B::MOSSY_COBBLESTONE, 3),
			'tree' => new TreeFeature('oak'),
			'tallBirch' => new TreeFeature('tallBirch'),
			'bigTree' => new \vftgen\feature\FancyTreeFeature(),
			'birchTree' => new TreeFeature('birch'),
			'roofTree' => new \vftgen\feature\RoofTreeFeature(),
			'taigaTree' => new TreeFeature('spruce'),
			'pineTree' => new TreeFeature('pine'),
			'megaPineTree' => new \vftgen\feature\MegaPineTreeFeature(false),
			'megaSpruceTree' => new \vftgen\feature\MegaPineTreeFeature(true),
			'jungleTree' => new TreeFeature('jungle'),
			'megaJungleTree' => new \vftgen\feature\MegaJungleTreeFeature(10, 20),
			'swampTree' => new \vftgen\feature\SwampTreeFeature(),
			'acaciaTree' => new \vftgen\feature\SavannaTreeFeature(),
			'groundBush' => new \vftgen\feature\GroundBushFeature(),
			'melon' => new MelonFeature(),
			'grass' => new TallGrassFeature(\vftgen\util\B::TALL_GRASS, 1),
			'fern' => new TallGrassFeature(\vftgen\util\B::TALL_GRASS, 2),
			'flower' => new FlowerFeature(\vftgen\util\B::DANDELION),
			'cactus' => new CactusFeature(),
			'reeds' => new ReedsFeature(),
			'deadBush' => new DeadBushFeature(),
			'waterlily' => new WaterlilyFeature(),
			'pumpkin' => new PumpkinFeature(),
			'brownMushroom' => new FlowerFeature(\vftgen\util\B::BROWN_MUSHROOM),
			'redMushroom' => new FlowerFeature(\vftgen\util\B::RED_MUSHROOM),
			'hugeMushroom' => new HugeMushroomFeature(),
			'waterSpring' => new SpringFeature(\vftgen\util\B::FLOWING_WATER),
			'lavaSpring' => new SpringFeature(\vftgen\util\B::FLOWING_LAVA),
		];

		$village = $this->gen->getConfig("structures.villages", true) ? new \vftgen\structure\VillageFeature() : null;
		$this->structures = [];
		if($village !== null){
			$this->structures[] = $village;
		}
		if($this->gen->getConfig("structures.mineshafts", true)){
			$this->structures[] = new \vftgen\structure\MineshaftFeature();
		}
		if($this->gen->getConfig("structures.strongholds", true)){
			$this->structures[] = new \vftgen\structure\StrongholdFeature($village);
		}
		if($this->gen->getConfig("structures.temples", true)){
			$this->structures[] = new \vftgen\structure\ScatteredFeature();
		}
	}

	public function populate($chunkX, $chunkZ){
		$t0 = microtime(true);
		$view = new \vftgen\generator\ChunkView($this->gen->getLevel(), $chunkX, $chunkZ);
		if($view->chunk === null){
			return;
		}
		$seed = $this->gen->getSeed();
		$rng = new \vftgen\util\Rng($seed);

		$xScale = intdiv($rng->nextInt(), 2) * 2 + 1;
		$zScale = intdiv($rng->nextInt(), 2) * 2 + 1;
		$lakeSeed = $chunkX * $xScale + $chunkZ * $zScale;
		$rng->setSeed(($seed ^ $lakeSeed) & 0xFFFFFFFF);
		$baseX = $chunkX << 4;
		$baseZ = $chunkZ << 4;
		$biome = \vftgen\biome\Biomes::require_($view->getBiomeId($baseX + 8, $baseZ + 8));
		$isDesert = $biome->kind === 'desert' || $biome->kind === 'desertHills';
		if($this->gen->getConfig("features.lakes", true)){
			$lava = new LakeFeature(\vftgen\util\B::STILL_LAVA);
			$water = new LakeFeature(\vftgen\util\B::STILL_WATER);
			if($isDesert || $rng->nextInt(4) !== 0){
				if($rng->nextInt(8) === 0){
					$dx = $rng->nextInt(9) + 3;
					$y = $rng->nextInt($rng->nextInt(120) + 8);
					$dz = $rng->nextInt(9) + 3;
					if($y > 59 && ($y <= 63 || $rng->nextInt(10) === 0)){
						$lava->place($view, $rng, $baseX + $dx, $y, $baseZ + $dz);
					}
				}
			}else{
				$dx = $rng->nextInt(9) + 3;
				$y = $rng->nextInt(128);
				$dz = $rng->nextInt(9) + 3;
				$water->place($view, $rng, $baseX + $dx, $y, $baseZ + $dz);
			}
	
		}

		// 结构：先按 ±8 区块把结构算出来（结果按区块缓存）
		foreach($this->structures as $feature){
			$feature->apply($this->gen->getBiomeSource(), $rng, $chunkX, $chunkZ);
		}

		// 原版 postProcess 的结构种子重置
		$rng->setSeed($seed);
		$i1 = intdiv($rng->nextInt(), 2) * 2 + 1;
		$j1 = intdiv($rng->nextInt(), 2) * 2 + 1;
		$rng->setSeed(($seed ^ ($chunkZ * $j1 + $chunkX * $i1)) & 0xFFFFFFFF);

		$t1 = microtime(true);
		// 结构放置
		foreach($this->structures as $feature){
			$feature->postProcess($view, $rng, $chunkX, $chunkZ);
		}

		// 原版在装饰前会重新按区块种子重置随机数
		$rng->setSeed(($seed ^ ($chunkZ * $j1 + $chunkX * $i1)) & 0xFFFFFFFF);
		$this->decorate($view, $biome, $rng, $baseX, $baseZ);
		if($this->gen->getConfig("features.vegetation", true)){
			$this->buildGrassColors($view, $rng, $baseX, $baseZ);
		}
		$t2 = microtime(true);
		$this->snowCover($view, $baseX, $baseZ);
		$t3 = microtime(true);
		$view->flush();
		if(getenv("POPDBG")){
			printf("POP load=%.0fms decorate=%.0fms snow=%.0fms flush=%.0fms\n",
				($t1-$t0)*1000, ($t2-$t1)*1000, ($t3-$t2)*1000, (microtime(true)-$t3)*1000);
		}
	}

	/** 原版 Seasons::postProcess 的积雪（简化：按群系 snowAccumulationMin 铺雪层） */
	private function snowCover($view, $baseX, $baseZ){
		for($x = 0; $x < 16; ++$x){
			for($z = 0; $z < 16; ++$z){
				$biome = \vftgen\biome\Biomes::require_($view->getBiomeId($baseX + $x, $baseZ + $z));
				if($biome->temperature >= 0.15 || $biome->snowMax <= 0.0){
					continue;
				}
				$y = $this->topSolid($view, $baseX + $x, $baseZ + $z);
				if($y <= 0 || $y >= 127){
					continue;
				}
				$id = $view->getBlockId($baseX + $x, $y, $baseZ + $z);
				if($id === \vftgen\util\B::STILL_WATER || $id === \vftgen\util\B::FLOWING_WATER || $id === \vftgen\util\B::ICE){
					continue;
				}
				if($view->getBlockId($baseX + $x, $y + 1, $baseZ + $z) === 0){
					$layers = (int) ($biome->snowMin * 8.0);
					$view->setBlock($baseX + $x, $y + 1, $baseZ + $z, \vftgen\util\B::SNOW_LAYER, max(0, min(7, $layers - 1)));
				}
			}
		}
	}

	/* ------------------------------------------------------------ 表面查询 */

	/** 从顶部往下第一个非空气方块（含水），原版 Sand/Clay 的落点 */
	public function topNonAir($view, $x, $z){
		for($y = 127; $y > 0; --$y){
			if($view->getBlockId($x, $y, $z) !== 0){
				return $y;
			}
		}
		return 0;
	}

	/** 原版 BiomeDecorator::_getRandomHeight：heightmap(=地面上方第一格)*2 取随机高度 */
	private function randomHeight($view, $x, $z, $rng){
		$h = ($this->topSolid($view, $x, $z) + 1) * 2;
		if($h === 0){
			return 0;
		}
		return $rng->nextInt($h);
	}

	public function topSolid($view, $x, $z){
		for($y = 127; $y > 0; --$y){
			$id = $view->getBlockId($x, $y, $z);
			if($id !== 0 && $id !== \vftgen\util\B::STILL_WATER && $id !== \vftgen\util\B::FLOWING_WATER && $id !== \vftgen\util\B::FLOWING_LAVA
				&& $id !== \vftgen\util\B::LEAVES && $id !== \vftgen\util\B::LEAVES2 && $id !== \vftgen\util\B::LOG && $id !== \vftgen\util\B::LOG2
				&& $id !== \vftgen\util\B::TALL_GRASS && $id !== \vftgen\util\B::SNOW_LAYER && $id !== \vftgen\util\B::DANDELION && $id !== \vftgen\util\B::POPPY
				&& $id !== \vftgen\util\B::BROWN_MUSHROOM && $id !== \vftgen\util\B::RED_MUSHROOM && $id !== \vftgen\util\B::DEAD_BUSH
				&& $id !== \vftgen\util\B::SUGARCANE && $id !== \vftgen\util\B::CACTUS && $id !== \vftgen\util\B::PUMPKIN && $id !== \vftgen\util\B::WATER_LILY
				&& $id !== \vftgen\util\B::VINE){
				return $y;
			}
		}
		return 0;
	}

	/* --------------------------------------------------------------- 装饰 */

	public function decorate($view, \vftgen\biome\Biome $biome, \vftgen\util\Rng $rng, $ox, $oz){
		$flowerCount = $biome->flowerPerChunk;
		$grassCount = $biome->grassPerChunk;
		$this->biomePreDecorate($view, $biome, $rng, $ox, $oz, $flowerCount, $grassCount);

		$this->decorateOres($view, $biome, $rng, $ox, $oz);

		// 沙/黏土/沙砾：只在水面（水下）生成，和原版一样替换水下的泥土/草
		for($i = 0; $i < $biome->sandPerChunk; ++$i){
			$x = $ox + $rng->nextInt(16);
			$z = $oz + $rng->nextInt(16);
			$this->f['sand']->place($view, $rng, $x, $this->topNonAir($view, $x, $z), $z);
		}
		for($i = 0; $i < $biome->clayPerChunk; ++$i){
			$x = $ox + $rng->nextInt(16);
			$z = $oz + $rng->nextInt(16);
			$this->f['clay']->place($view, $rng, $x, $this->topNonAir($view, $x, $z), $z);
		}
		for($i = 0; $i < $biome->gravelPerChunk; ++$i){
			$x = $ox + $rng->nextInt(16);
			$z = $oz + $rng->nextInt(16);
			$this->f['gravel']->place($view, $rng, $x, $this->topNonAir($view, $x, $z), $z);
		}

		// 树
		if($biome->treeDensity > 0.0){
			$trees = 0;
			if($rng->nextInt(10) === 0){
				$grassCount = 10;
				$trees = (int) ($rng->nextFloat() * $biome->treeDensity);
			}elseif($biome->treeDensity < 1.0){
				$trees = $rng->nextFloat() < $biome->treeDensity ? 1 : 0;
			}else{
				$trees = (int) $biome->treeDensity;
				$delta = $rng->nextInt(10) - 7;
				if($delta >= 0){
					$trees += $delta;
				}
			}
			for($i = 0; $i < $trees; ++$i){
				$name = $biome->getTreeFeature($rng);
				$x = $ox + 1 + $rng->nextInt(14);
				$z = $oz + 1 + $rng->nextInt(14);
				$y = $this->topSolid($view, $x, $z);
				if($y > 0){
					$this->place($view, $name, $rng, $x, $y + 1, $z);
					$this->f['grass']->place($view, $rng, $x, $y + 1, $z);
				}
			}
		}

		
		for($i = 0; $i < $biome->hugeMushroomPerChunk; ++$i){
			$x = $ox + $rng->nextInt(16);
			$z = $oz + $rng->nextInt(16);
			$y = $this->topSolid($view, $x, $z);
			if($y > 0){
				$this->f['hugeMushroom']->place($view, $rng, $x, $y + 1, $z);
			}
		}

		// 花：在随机高度附近找有草方块支撑的位置（原版 FlowerFeature 的 64 次尝试）
		for($i = 0; $i < $flowerCount; ++$i){
			$x = $ox + $rng->nextInt(16);
			$z = $oz + $rng->nextInt(16);
			$yy = $rng->nextInt(max(1, $this->topSolid($view, $x, $z) + 1 + 32));
			list($id, $data) = $biome->getRandomFlowerType($rng, $x, $z);
			$this->f['flower']->placeFlower($view, $id, $data, $x, $yy, $z, $rng);
		}

		// 草
		for($i = 0; $i < $grassCount; ++$i){
			$x = $ox + $rng->nextInt(16);
			$z = $oz + $rng->nextInt(16);
			$y = $this->randomHeight($view, $x, $z, $rng);
			$name = $biome->getGrassFeature($rng);
			$this->f[$name]->place($view, $rng, $x, $y, $z);
		}

		// 枯木
		for($i = 0; $i < $biome->deadBushPerChunk; ++$i){
			$x = $ox + $rng->nextInt(16);
			$z = $oz + $rng->nextInt(16);
			$y = $this->randomHeight($view, $x, $z, $rng);
			$this->f['deadBush']->place($view, $rng, $x, $y, $z);
		}

		// 荷叶
		for($i = 0; $i < $biome->waterlilyPerChunk; ++$i){
			$dx = $rng->nextInt(16);
			$dz = $rng->nextInt(16);
			$x = $ox + $dx;
			$z = $oz + $dz;
			$y = $this->randomHeight($view, $x, $z, $rng);
			while($y > 0 && $view->getBlockId($x, $y - 1, $z) === 0){
				--$y;
			}
			$this->f['waterlily']->place($view, $rng, $x, $y, $z);
		}

		// 蘑菇
		for($i = 0; $i < $biome->mushroomsPerChunk; ++$i){
			if($rng->nextInt(4) !== 0){
				if($rng->nextInt(8) !== 0){
					continue;
				}
			}else{
				$x = $ox + $rng->nextInt(16);
				$z = $oz + $rng->nextInt(16);
				$this->f['brownMushroom']->place($view, $rng, $x, $this->topSolid($view, $x, $z) + 1, $z);
				if($rng->nextInt(8) !== 0){
					continue;
				}
			}
			$x = $ox + $rng->nextInt(16);
			$z = $oz + $rng->nextInt(16);
			$y = $this->randomHeight($view, $x, $z, $rng);
			$this->f['redMushroom']->place($view, $rng, $x, $y, $z);
		}
		if($rng->nextInt(4) === 0){
			$x = $ox + $rng->nextInt(16);
			$z = $oz + $rng->nextInt(16);
			$y = $this->randomHeight($view, $x, $z, $rng);
			$this->f['brownMushroom']->place($view, $rng, $x, $y, $z);
		}
		if($rng->nextInt(8) === 0){
			$x = $ox + $rng->nextInt(16);
			$z = $oz + $rng->nextInt(16);
			$y = $this->randomHeight($view, $x, $z, $rng);
			$this->f['redMushroom']->place($view, $rng, $x, $y, $z);
		}

		// 甘蔗
		for($i = 0; $i < $biome->reedsPerChunk; ++$i){
			$x = $ox + $rng->nextInt(16);
			$z = $oz + $rng->nextInt(16);
			$y = $this->randomHeight($view, $x, $z, $rng);
			$this->f['reeds']->place($view, $rng, $x, $y, $z);
		}
		for($i = 0; $i < 10; ++$i){
			$x = $ox + $rng->nextInt(16);
			$z = $oz + $rng->nextInt(16);
			$y = $this->randomHeight($view, $x, $z, $rng);
			$this->f['reeds']->place($view, $rng, $x, $y, $z);
		}

		// 南瓜
		if($rng->nextInt(32) === 0){
			$x = $ox + $rng->nextInt(16);
			$z = $oz + $rng->nextInt(16);
			$y = $rng->nextInt(max(1, $this->topSolid($view, $x, $z) + 1));
			$this->f['pumpkin']->place($view, $rng, $x, $y, $z);
		}

		// 仙人掌
		for($i = 0; $i < $biome->cactusPerChunk; ++$i){
			$x = $ox + $rng->nextInt(16);
			$z = $oz + $rng->nextInt(16);
			$y = $this->randomHeight($view, $x, $z, $rng);
			$this->f['cactus']->place($view, $rng, $x, $y, $z);
		}

		// 泉水
		for($i = 0; $i < 50; ++$i){
			$x = $ox + $rng->nextInt(16);
			$y = $rng->nextInt($rng->nextInt(120) + 8);
			$z = $oz + $rng->nextInt(16);
			$this->f['waterSpring']->place($view, $rng, $x, $y, $z);
		}
		for($i = 0; $i < 20; ++$i){
			$x = $ox + $rng->nextInt(16);
			$y = $rng->nextInt($rng->nextInt($rng->nextInt(112) + 8) + 8);
			$z = $oz + $rng->nextInt(16);
			$this->f['lavaSpring']->place($view, $rng, $x, $y, $z);
		}

		$this->biomeExtras($view, $biome, $rng, $ox, $oz);
	}

	private function place($view, $name, \vftgen\util\Rng $rng, $x, $y, $z){
		if(isset($this->f[$name])){
			$this->f[$name]->place($view, $rng, $x, $y, $z);
		}
	}

	private function decorateOres($view, \vftgen\biome\Biome $biome, \vftgen\util\Rng $rng, $ox, $oz){
		$this->depthSpan($view, $rng, $ox, $oz, 10, 'dirtOre', 0, 128);
		$this->depthSpan($view, $rng, $ox, $oz, 8, 'gravelOre', 0, 128);
		if($rng->nextInt(16) === 0){
			$this->depthSpan($view, $rng, $ox, $oz, 80, 'gravelOre', 0, 50);
		}
		$this->depthSpan($view, $rng, $ox, $oz, 10, 'granite', 0, 80);
		$this->depthSpan($view, $rng, $ox, $oz, 10, 'diorite', 0, 80);
		$this->depthSpan($view, $rng, $ox, $oz, 10, 'andesite', 0, 80);
		$this->depthSpan($view, $rng, $ox, $oz, 20, 'coalOre', 0, 128);
		$this->depthSpan($view, $rng, $ox, $oz, 20, 'ironOre', 0, 64);
		$this->depthSpan($view, $rng, $ox, $oz, 2, 'goldOre', 0, 32);
		$this->depthSpan($view, $rng, $ox, $oz, 8, 'redStoneOre', 0, 16);
		$this->depthSpan($view, $rng, $ox, $oz, 1, 'diamondOre', 0, 16);
		$this->depthAverage($view, $rng, $ox, $oz, 1, 'lapisOre', 16, 16);
		if($biome->kind === 'mesa'){
			$this->depthSpan($view, $rng, $ox, $oz, 20, 'goldOre', 32, 80);
		}
	}

	private function depthSpan($view, \vftgen\util\Rng $rng, $ox, $oz, $count, $name, $minY, $maxY){
		for($i = 0; $i < $count; ++$i){
			$x = $ox + $rng->nextInt(16);
			$y = $rng->nextInt($maxY - $minY) + $minY;
			$z = $oz + $rng->nextInt(16);
			$this->f[$name]->place($view, $rng, $x, $y, $z);
		}
	}

	private function depthAverage($view, \vftgen\util\Rng $rng, $ox, $oz, $count, $name, $center, $spread){
		for($i = 0; $i < $count; ++$i){
			$x = $ox + $rng->nextInt(16);
			$dy = $rng->nextInt($spread) + $rng->nextInt($spread) + $center - $spread;
			$z = $oz + $rng->nextInt(16);
			$this->f[$name]->place($view, $rng, $x, $dy, $z);
		}
	}

	/* ---------------------------------------------------------- 群系附加 */

	/** 原版 FoliageColor::buildGrassColor：按 5x5 群系取草色 + GRASS_NOISE + 随机扰动 */
	private function buildGrassColors($view, \vftgen\util\Rng $rng, $baseX, $baseZ){
		$noise = \vftgen\util\FoliageColor::grassNoise();
		for($x = 0; $x < 16; ++$x){
			for($z = 0; $z < 16; ++$z){
				$wx = $baseX + $x;
				$wz = $baseZ + $z;
				$r = 0; $g = 0; $b = 0;
				for($dz = -2; $dz <= 2; ++$dz){
					for($dx = -2; $dx <= 2; ++$dx){
						$bid = $view->getBiomeId($wx + 4 * $dx, $wz + 4 * $dz);
						$c = \vftgen\biome\Biomes::require_($bid)->getGrassColorRGB($wx + $dx, $wz + $dz);
						$r += 4 * $c[0];
						$g += 4 * $c[1];
						$b += 4 * $c[2];
					}
				}
				$delta = (int) ((floor($noise->getValue3($wx, 0, $wz)) - 30.0) * 0.5) + $rng->nextInt(8) - 4;
				$view->setBiomeColor($x, $z,
					max(0, min(255, intdiv($r, 96) + $delta)),
					max(0, min(255, intdiv($g, 96) + $delta)),
					max(0, min(255, intdiv($b, 96) + $delta)));
			}
		}
	}

	/** 原版各群系 Biome::decorate 的“先执行”部分（在基础装饰之前） */
	private function biomePreDecorate($view, \vftgen\biome\Biome $biome, \vftgen\util\Rng $rng, $ox, $oz, &$flowerCount, &$grassCount){
		switch($biome->kind){
			case 'plains':
				$noise = $biome->grassValue($ox + 8, $oz + 8);
				if($noise < -0.8){
					$flowerCount = 15;
					$grassCount = 5;
				}else{
					$flowerCount = 4;
					$grassCount = 10;
					$plant = new \vftgen\feature\DoublePlantFeature(2);
					for($i = 0; $i < 7; ++$i){
						$x = $ox + $rng->nextInt(16);
						$z = $oz + $rng->nextInt(16);
						$y = $rng->nextInt($this->topSolid($view, $x, $z) + 32);
						$plant->place($view, $rng, $x, $y, $z);
					}
				}
				if($biome->mutated){
					$plant = new \vftgen\feature\DoublePlantFeature(0);
					for($i = 0; $i < 10; ++$i){
						$x = $ox + $rng->nextInt(16);
						$z = $oz + $rng->nextInt(16);
						$y = $rng->nextInt($this->topSolid($view, $x, $z) + 32);
						$plant->place($view, $rng, $x, $y, $z);
					}
				}
				break;
			case 'forest':
				if($biome->variant === 3){
					for($i = 1; $i < 17; $i += 4){
						for($j = 1; $j < 17; $j += 4){
							$x = $ox + $i + $rng->nextInt(3);
							$z = $oz + $j + $rng->nextInt(3);
							if($rng->nextInt(20) === 0){
								$this->f['hugeMushroom']->place($view, $rng, $x, $this->topSolid($view, $x, $z) + 1, $z);
							}else{
								$name = $biome->getTreeFeature($rng);
								$this->place($view, $name, $rng, $x, $this->topSolid($view, $x, $z) + 1, $z);
							}
						}
					}
				}
				$roll = $rng->nextInt(5);
				$tries = $biome->variant !== 1 ? $roll - 3 : $roll - 1;
				if($tries > 0){
					for($n = 0; $n < $tries; ++$n){
						$kind = $rng->nextInt(3);
						$data = $kind === 0 ? 1 : ($kind === 1 ? 4 : 5);
						$plant = new \vftgen\feature\DoublePlantFeature($data);
						$left = 5;
						do{
							$x = $ox + $rng->nextInt(16);
							$z = $oz + $rng->nextInt(16);
							$h = $this->topSolid($view, $x, $z);
							$y = $rng->nextInt($h + 32);
							if($plant->placeOne($view, $x, $y, $z, $rng)){
								break;
							}
							--$left;
						}while($left !== 0);
					}
				}
				break;
			case 'taiga':
				if($biome->variant === 1 || $biome->variant === 2){
					$count = $rng->nextInt(3);
					for($i = 0; $i < $count; ++$i){
						$x = $ox + $rng->nextInt(16);
						$z = $oz + $rng->nextInt(16);
						$this->f['mossStone']->place($view, $rng, $x, $this->topSolid($view, $x, $z), $z);
					}
				}
				$x = $ox + $rng->nextInt(16);
				$z = $oz + $rng->nextInt(16);
				(new \vftgen\feature\DoublePlantFeature(3))->place($view, $rng, $x, $this->topSolid($view, $x, $z) + 1, $z);
				break;
			case 'savanna':
				$x = $ox + $rng->nextInt(16);
				$z = $oz + $rng->nextInt(16);
				(new \vftgen\feature\DoublePlantFeature(2))->place($view, $rng, $x, $this->topSolid($view, $x, $z) + 1, $z);
				break;
		}
	}

	private function biomeExtras($view, \vftgen\biome\Biome $biome, \vftgen\util\Rng $rng, $ox, $oz){
		switch($biome->kind){
			case 'jungle':
				$x = $ox + $rng->nextInt(16);
				$z = $oz + $rng->nextInt(16);
				$height = $this->topSolid($view, $x, $z) * 2;
				$y = $height === 0 ? 0 : $rng->nextInt($height);
				$this->f['melon']->place($view, $rng, $x, $y, $z);
				for($i = 0; $i < 50; ++$i){
					$x = $ox + $rng->nextInt(16) + 8;
					$z = $oz + $rng->nextInt(16) + 8;
					(new \vftgen\feature\VinesFeature())->place($view, $rng, $x, 64, $z);
				}
				break;
			case 'extremeHills':
			case 'extremeHillsPlus':
			case 'extremeHillsEdge':
				$count = 3 + $rng->nextInt(6);
				for($i = 0; $i < $count; ++$i){
					$x = $ox + $rng->nextInt(16);
					$y = $rng->nextInt(28) + 4;
					$z = $oz + $rng->nextInt(16);
					if($view->getBlockId($x, $y, $z) === \vftgen\util\B::STONE){
						$view->setBlock($x, $y, $z, \vftgen\util\B::EMERALD_ORE, 0);
					}
				}
				break;
			case 'icePlains':
			case 'iceMountains':
				if($biome->iceSpikes){
					for($i = 0; $i < 3; ++$i){
						$x = $ox + $rng->nextInt(16);
						$z = $oz + $rng->nextInt(16);
						$y = $this->topSolid($view, $x, $z);
						$h = 6 + $rng->nextInt(10);
						for($yy = 1; $yy <= $h; ++$yy){
							$view->setBlock($x, $y + $yy, $z, \vftgen\util\B::ICE, 0);
						}
					}
				}
				break;
		}
	}
}
