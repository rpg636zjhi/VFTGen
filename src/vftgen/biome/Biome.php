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

class Biome{
	public $id;
	public $kind;
	public $name;
	public $biomeType = 0;
	public $color = 0;
	public $oddColor = 0;
	public $leafColor = 0x4ee031;
	public $topBlock = \vftgen\util\B::GRASS;
	public $topBlockData = 0;
	public $fillerBlock = \vftgen\util\B::DIRT;
	public $temperature = 0.5;
	public $downfall = 0.5;
	public $snowMin = 0.0;
	public $snowMax = 0.125;
	public $depth = 0.1;
	public $scale = 0.2;
	public $mutated = false;
	public $variant = 0;
	public $iceSpikes = false;
	public $bigJungle = false;
	public $mesaBryce = false;
	public $mesaForest = false;

	// BiomeDecorator 计数
	public $treeDensity = 0.0;
	public $flowerPerChunk = 2;
	public $grassPerChunk = 1;
	public $deadBushPerChunk = 0;
	public $mushroomsPerChunk = 0;
	public $reedsPerChunk = 0;
	public $cactusPerChunk = 0;
	public $clayPerChunk = 1;
	public $sandPerChunk = 3;
	public $gravelPerChunk = 1;
	public $waterlilyPerChunk = 0;
	public $hugeMushroomPerChunk = 0;

	private $grassRGBCache = null;

	/** @var \vftgen\noise\PerlinSimplexNoise|null */
	private $grassColorNoise = null;

	public function __construct($id, $kind, $biomeType = 0){
		$this->id = $id;
		$this->kind = $kind;
		$this->name = $kind;
		$this->biomeType = $biomeType;
	}

	public function grassNoise(){
		if($this->grassColorNoise === null){
			$this->grassColorNoise = new \vftgen\noise\PerlinSimplexNoise(new \vftgen\util\Rng(2345), 1);
		}
		return $this->grassColorNoise;
	}

	/** 草色噪声采样（原版 Plains/Forest 用来决定花/草数量） */
	public function grassValue($x, $z, $scale = 0.005){
		return $this->grassNoise()->getValue($x * $scale, $z * $scale);
	}

	public function getTemperature(){
		return $this->temperature;
	}

	public function isSnowCovered(){
		return $this->snowMin > 0.0;
	}

	/** @return int[] [r,g,b]，原版 Biome::getGrassColor */
	public function getGrassColorRGB($x, $z){
		if($this->kind === 'swampland'){
			$noise = $this->grassNoise()->getValue($x * 0.0225, $z * 0.0225);
			return $noise < -0.1 ? [0x4C, 0x76, 0x3C] : [0x6A, 0x70, 0x39];
		}
		if($this->kind === 'mesa'){
			return [0x90, 0x81, 0x4D];
		}
		if($this->grassRGBCache !== null){
			return $this->grassRGBCache;
		}
		$t = $this->temperature;
		$d = $this->downfall;
		if($t < 0.0){ $t = 0.0; }elseif($t > 1.0){ $t = 1.0; }
		if($d < 0.0){ $d = 0.0; }elseif($d > 1.0){ $d = 1.0; }
		$this->grassRGBCache = \vftgen\util\FoliageColor::getGrassColor($t, $d);
		return $this->grassRGBCache;
	}

	public function getTemperatureCategory(){
		if($this->kind === 'ocean' || $this->kind === 'frozenOcean' || $this->kind === 'deepOcean'){
			return 0;
		}
		if($this->temperature < 0.2){
			return 1;
		}
		if($this->temperature < 1.0){
			return 2;
		}
		return 3;
	}

	public function isSame(Biome $other){
		return $other === $this || $this->biomeType === $other->biomeType;
	}

	/* ---------------------------------------------------------------- 树/草 */

	/** @return string 原版 BiomeDecorator 里的 feature 字段名 */
	public function getTreeFeature(\vftgen\util\Rng $r){
		switch($this->kind){
			case 'plains':
				return $r->nextInt(3) === 0 ? 'bigTree' : 'tree';
			case 'forest':
				if($this->variant === 4){
					return $r->nextBoolean() ? 'tallBirch' : 'birchTree';
				}
				if($this->variant === 3 && $r->nextInt(3) === 0){
					return 'roofTree';
				}
				if($this->variant === 2 || $r->nextInt(5) === 0){
					return 'birchTree';
				}
				return $r->nextInt(10) === 0 ? 'bigTree' : 'tree';
			case 'taiga':
				if(($this->variant === 1 || $this->variant === 2) && $r->nextInt(3) === 0){
					if($this->variant === 2 || $r->nextInt(13) === 0){
						return 'megaSpruceTree';
					}
					return 'megaPineTree';
				}
				if($r->nextInt(3) === 0){
					return 'pineTree';
				}
				return 'taigaTree';
			case 'swampland':
				return $r->nextInt(20) === 0 ? 'hugeMushroom' : 'swampTree';
			case 'jungle':
				if($r->nextInt(10) === 0){
					return 'bigTree';
				}
				if($r->nextInt(2) === 0){
					return 'groundBush';
				}
				if(!$this->bigJungle && $r->nextInt(10) === 0){
					return 'megaJungleTree';
				}
				return 'jungleTree';
			case 'savanna':
				return $r->nextInt(5) !== 0 ? 'acaciaTree' : 'tree';
			case 'mesa':
				return 'tree';
			case 'icePlains':
			case 'iceMountains':
				return 'taigaTree';
			case 'extremeHills':
			case 'extremeHillsPlus':
			case 'extremeHillsEdge':
				return $r->nextInt(3) === 0 ? ($r->nextInt(10) === 0 ? 'bigTree' : 'tree') : 'taigaTree';
		}
		return $r->nextInt(10) === 0 ? 'bigTree' : 'tree';
	}

	public function getGrassFeature(\vftgen\util\Rng $r){
		if($this->kind === 'taiga'){
			return $r->nextInt(5) !== 0 ? 'fern' : 'grass';
		}
		if($this->kind === 'jungle'){
			return $r->nextInt(4) === 0 ? 'fern' : 'grass';
		}
		return 'grass';
	}

	/** @return int[] [blockId, data] */
	public function getRandomFlowerType(\vftgen\util\Rng $r, $x, $z){
		if($this->kind === 'plains'){
			$noise = $this->grassNoise()->getValue($x * 0.005, $z * 0.005);
			if($noise < -0.8){
				return [\vftgen\util\B::POPPY, $r->nextInt(4) + 4];
			}
			if($r->nextInt(3) > 0){
				$type = $r->nextInt(3);
				return [\vftgen\util\B::POPPY, $type === 0 ? 0 : ($type === 1 ? 3 : 8)];
			}
			return [\vftgen\util\B::DANDELION, 0];
		}
		if($this->kind === 'forest' && $this->variant === 1){
			$noise = $this->grassNoise()->getValue($x * 0.02083333395421505, $z * 0.02083333395421505);
			$value = 0.5 + $noise * 0.5;
			if($value > 0.9998999834060669){
				$value = 0.9998999834060669;
			}elseif($value < 0.0){
				$value = 0.0;
			}
			$data = (int) ($value * 9.0);
			if($data === 1){
				$data = 0;
			}
			return [\vftgen\util\B::POPPY, $data];
		}
		if($this->kind === 'swampland'){
			return [\vftgen\util\B::POPPY, 1];
		}
		return [\vftgen\util\B::DANDELION, 0];
	}

	/* ------------------------------------------------------------ 地表生成 */

	private function placeBedrock(\vftgen\util\Rng $r, $view, $x, $z){
		$height = $r->nextInt(4) + 2;
		for($y = 0; $y < $height; ++$y){
			$view->setBlock($x, $y, $z, \vftgen\util\B::BEDROCK, 0);
		}
	}

	/**
	 * 原版 Biome::buildSurfaceAtDefault
	 */
	public function buildSurfaceAtDefault(\vftgen\util\Rng $r, $view, $x, $z, $noise){
		$top = $this->topBlock;
		$topData = $this->topBlockData;
		$filler = $this->fillerBlock;
		$depth = (int) ($noise * 0.33333334 + 3.0 + $r->nextFloat() * 0.25);
		$this->placeBedrock($r, $view, $x, $z);
		$run = -1;
		for($y = 127; $y > 0; --$y){
			$id = $view->getBlockId($x, $y, $z);
			if($id === \vftgen\util\B::BEDROCK){
				break;
			}
			if($id === \vftgen\util\B::AIR){
				$run = -1;
			}elseif($id === \vftgen\util\B::STONE){
				if($run === -1){
					if($depth <= 0){
						$top = \vftgen\util\B::AIR;
						$topData = 0;
						$filler = \vftgen\util\B::STONE;
					}elseif($y >= 59 && $y <= 64){
						$top = $this->topBlock;
						$topData = $this->topBlockData;
						$filler = $this->fillerBlock;
					}
					if($y < 63 && $top === \vftgen\util\B::AIR){
						$top = $this->getTemperature() < 0.15 ? \vftgen\util\B::ICE : \vftgen\util\B::STILL_WATER;
						$topData = 0;
					}
					$run = $depth;
					if($y >= 62){
						$view->setBlock($x, $y, $z, $top, $topData);
					}elseif($y < 56 - $depth){
						$top = \vftgen\util\B::AIR;
						$filler = \vftgen\util\B::STONE;
						$view->setBlock($x, $y, $z, \vftgen\util\B::GRAVEL, 0);
					}else{
						$view->setBlock($x, $y, $z, $filler, 0);
					}
				}elseif($run > 0){
					--$run;
					$view->setBlock($x, $y, $z, $filler, 0);
					if($run === 0 && $filler === \vftgen\util\B::SAND){
						$run = $r->nextInt(4) + max(0, $y - 63);
						$filler = \vftgen\util\B::SANDSTONE;
					}
				}
			}
		}
	}

	/**
	 * 原版各群系的 buildSurfaceAt 覆写。
	 */
	public function buildSurfaceAt(\vftgen\util\Rng $r, $view, $x, $z, $noise){
		switch($this->kind){
			case 'taiga':
				if($this->variant === 1 || $this->variant === 2){
					$this->topBlock = \vftgen\util\B::GRASS;
					$this->topBlockData = 0;
					$this->fillerBlock = \vftgen\util\B::DIRT;
					if($noise > 1.75){
						$this->topBlock = \vftgen\util\B::DIRT;
						$this->topBlockData = 1;
					}elseif($noise > -0.95){
						$this->topBlock = \vftgen\util\B::PODZOL;
					}
				}
				break;
			case 'extremeHills':
			case 'extremeHillsPlus':
			case 'extremeHillsEdge':
				$this->topBlock = \vftgen\util\B::GRASS;
				$this->topBlockData = 0;
				$this->fillerBlock = \vftgen\util\B::DIRT;
				if($this->variant === 2 && ($noise < -0.1 || $noise > 0.2)){
					$this->topBlock = \vftgen\util\B::GRAVEL;
					$this->fillerBlock = \vftgen\util\B::GRAVEL;
				}elseif($noise > 1.0 && $this->variant !== 1){
					$this->topBlock = \vftgen\util\B::STONE;
					$this->fillerBlock = \vftgen\util\B::STONE;
				}
				break;
			case 'swampland':
				$value = $this->grassNoise()->getValue($x * 0.25, $z * 0.25);
				if($value > 0.0){
					for($y = 127; $y >= 0; --$y){
						if($view->getBlockId($x, $y, $z) === \vftgen\util\B::AIR){
							if($y === 62){
								$view->setBlock($x, $y, $z, \vftgen\util\B::STILL_WATER, 0);
								if($value < 0.12){
									$view->setBlock($x, $y + 1, $z, \vftgen\util\B::WATER_LILY, 0);
								}
							}
							break;
						}
					}
				}
				break;
			case 'savanna':
				if($this->mutated){
					$this->topBlock = \vftgen\util\B::GRASS;
					$this->topBlockData = 0;
					$this->fillerBlock = \vftgen\util\B::DIRT;
					if($noise > 1.75){
						$this->topBlock = \vftgen\util\B::STONE;
						$this->fillerBlock = \vftgen\util\B::STONE;
					}elseif($noise > -0.5){
						$this->topBlock = \vftgen\util\B::DIRT;
						$this->topBlockData = 1;
					}
				}
				break;
			case 'mesa':
				$this->buildMesaSurface($r, $view, $x, $z, $noise);
				return;
		}
		$this->buildSurfaceAtDefault($r, $view, $x, $z, $noise);
	}

	/**
	 * Mesa 地表：原版用 64 层染色黏土带 + 柱状噪声。
	 * 这里保留分层黏土的观感（按高度取色带），不实现 bryce 柱。
	 */
	private function buildMesaSurface(\vftgen\util\Rng $r, $view, $x, $z, $noise){
		$this->placeBedrock($r, $view, $x, $z);
		$pillarTop = 0.0;
		if($this->mesaBryce){
			$fx = (float) $x;
			$fz = (float) $z;
			$pillar = min(abs($noise), \vftgen\biome\MesaData::$pillarNoise->getValue($fx * 0.1, $fz * 0.1));
			if($pillar > 0.0){
				$roof = \vftgen\biome\MesaData::$pillarRoofNoise->getValue($fx * 0.001953125, $fz * 0.001953125);
				$height = $pillar * $pillar * 35.5;
				$cap = ceil(abs($roof) * 50.0) + 14.0;
				$pillarTop = min($height, $cap) + 64.0;
			}
		}
		$pillarY = (int) $pillarTop;
		$depth = (int) ($noise * 0.33333334 + 3.0 + $r->nextFloat() * 0.25);
		$coarse = cos($noise * M_PI) > 0.5;
		$filler = $this->fillerBlock;
		$run = -1;
		$layers = 0;
		$underTop = false;
		$baseX = $view->chunkX << 4;
		$baseZ = $view->chunkZ << 4;
		$localX = $x - $baseX;
		$localZ = $z - $baseZ;
		for($y = 127; $y > 0; --$y){
			$id = $view->getBlockId($x, $y, $z);
			if($id === \vftgen\util\B::BEDROCK){
				break;
			}
			if(($id === 0 || $id === \vftgen\util\B::STILL_WATER || $id === \vftgen\util\B::FLOWING_WATER) && $y < $pillarY){
				$view->setBlock($x, $y, $z, \vftgen\util\B::STONE, 0);
				$id = \vftgen\util\B::STONE;
			}
			if($id === 0){
				$run = -1;
			}elseif($id === \vftgen\util\B::STONE){
				if($run === -1){
					$underTop = false;
					if($depth <= 0){
						$filler = \vftgen\util\B::STONE;
					}elseif($y >= 59 && $y <= 64){
						$filler = $this->fillerBlock;
					}
					$run = $depth + max(0, $y - 63);
					if($y < 62){
						$view->setBlock($x, $y, $z, $filler, $filler === \vftgen\util\B::STAINED_CLAY ? \vftgen\biome\MesaData::ORANGE : 0);
					}elseif($this->mesaForest && $y > 86 + $depth * 2){
						if($coarse){
							$view->setBlock($x, $y, $z, \vftgen\util\B::DIRT, 1);
						}else{
							$view->setBlock($x, $y, $z, \vftgen\util\B::GRASS, 0);
						}
					}elseif($y <= 66 + $depth){
						$view->setBlock($x, $y, $z, $this->topBlock, $this->topBlockData);
						$underTop = true;
					}else{
						$band = \vftgen\biome\MesaData::HARDENED;
						if($y < 64 || $y > 127){
							$band = \vftgen\biome\MesaData::ORANGE;
						}elseif(!$coarse){
							$band = \vftgen\biome\MesaData::band($x, $y, $z);
						}
						if($band < 16){
							$view->setBlock($x, $y, $z, \vftgen\util\B::STAINED_CLAY, $band);
						}else{
							$view->setBlock($x, $y, $z, \vftgen\util\B::HARDENED_CLAY, 0);
						}
						++$layers;
					}
				}elseif($run > 0){
					--$run;
					if($underTop){
						$view->setBlock($x, $y, $z, \vftgen\util\B::STAINED_CLAY, \vftgen\biome\MesaData::ORANGE);
					}else{
						$band = \vftgen\biome\MesaData::band($x, $y, $z);
						if($band < 16){
							$view->setBlock($x, $y, $z, \vftgen\util\B::STAINED_CLAY, $band);
						}else{
							$view->setBlock($x, $y, $z, \vftgen\util\B::HARDENED_CLAY, 0);
						}
						++$layers;
					}
				}
			}
			if($layers > 14){
				break;
			}
		}
	}

}

/**
 * 生物群系注册表。id 与原版 initBiomes() 一致，变异群系为 原 id+128。
 */
