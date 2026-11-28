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
namespace vftgen\generator;

use pocketmine\level\ChunkManager;
use pocketmine\level\generator\Generator;
use pocketmine\utils\Random;

class VanillaGenerator extends Generator{
	const NAME = "Vanilla";

	/** @var ChunkManager */
	private $level;
	/** @var int */
	private $seed = 0;
	/** @var \vftgen\biome\BiomeSource */
	private $biomeSource;
	/** @var \vftgen\util\Rng */
	private $noiseRandom;

	private $perlinNoise1;
	private $perlinNoise2;
	private $lperlinNoise1;
	private $lperlinNoise2;
	private $scaleNoise;
	private $depthNoise;
	private $forestNoise;
	private $biomeWeights = [];

	private $caveFeature;
	/** @var \vftgen\feature\FeatureDecorator|null */
	private $decorator = null;
	/** @var string */
	private $populators = [];

	/** @var array */
	private $config = [];

	public function __construct(array $options = []){
		$this->config = \vftgen\util\VFTGenConfig::merge($options);
		// 工作线程的静态变量是独立的，这里按配置设置浮点模式
		\vftgen\util\M::$exactFloat = (bool) $this->config["exact-float"];
		\vftgen\structure\StructurePiece::$lootQueue = isset($this->config["_lootQueue"]) ? $this->config["_lootQueue"] : null;
	}

	/** 读取配置，如 getConfig("structures.villages") */
	public function getConfig($path, $default = null){
		$node = $this->config;
		foreach(explode(".", $path) as $part){
			if(!is_array($node) || !array_key_exists($part, $node)){
				return $default;
			}
			$node = $node[$part];
		}
		return $node;
	}

	public function getName() : string{
		return self::NAME;
	}

	public function getSettings(){
		// 主线程把 config.yml 的完整配置交给工作线程
		return \vftgen\util\VFTGenConfig::$data;
	}

	public function getWaterHeight() : int{
		return 63;
	}

	public function init(ChunkManager $level, Random $random){
		$this->level = $level;
		$this->seed = $level->getSeed() & 0xFFFFFFFF;
		$this->biomeSource = new \vftgen\biome\BiomeSource($this->seed, 1);
		\vftgen\biome\MesaData::init($this->seed);

		$rng = new \vftgen\util\Rng($this->seed);
		$this->lperlinNoise1 = new \vftgen\noise\PerlinNoise($rng, 16, 0);
		$this->lperlinNoise2 = new \vftgen\noise\PerlinNoise($rng, 16, 0);
		$this->perlinNoise1 = new \vftgen\noise\PerlinNoise($rng, 8, 0);
		$this->perlinNoise2 = new \vftgen\noise\PerlinSimplexNoise($rng, 4);
		$this->scaleNoise = new \vftgen\noise\PerlinNoise($rng, 10, 0);
		$this->depthNoise = new \vftgen\noise\PerlinNoise($rng, 16, 0);
		$this->forestNoise = new \vftgen\noise\PerlinNoise($rng, 8, 0);

		for($i = -2; $i <= 2; ++$i){
			for($j = -2; $j <= 2; ++$j){
				$this->biomeWeights[$i + 2 + ($j + 2) * 5] = 10.0 / sqrt((float) ($i * $i + $j * $j) + 0.2);
			}
		}

		$this->caveFeature = new CaveFeature();
		$this->decorator = new \vftgen\feature\FeatureDecorator($this);
	}

	public function getLevel(){
		return $this->level;
	}

	/** @return \vftgen\biome\BiomeSource */
	public function getBiomeSource(){
		return $this->biomeSource;
	}

	public function getSeed(){
		return $this->seed;
	}

	public function generateChunk($chunkX, $chunkZ){
		$view = new ChunkView($this->level, $chunkX, $chunkZ);

		$zSeed = ($chunkZ * 132899541) & 0xFFFFFFFF;
		$xSeed = ($chunkX * 341872712) & 0xFFFFFFFF;
		$random = new \vftgen\util\Rng(($xSeed + $zSeed) & 0xFFFFFFFF);

		$t0 = microtime(true);
		$rawBiomes = [];
		$this->biomeSource->fillBiomeData($view, $chunkX, $chunkZ, $rawBiomes);
		$t1 = microtime(true);
		$this->prepareHeights($view, $random, $chunkX, $chunkZ, $rawBiomes);
		$t2 = microtime(true);
		$this->buildSurfaces($view, $random);
		$t3 = microtime(true);
		if($this->getConfig("features.caves", true)){
			$this->caveFeature->apply($view, $this->biomeSource, $random);
		}
		$t4 = microtime(true);
		$this->freezeSurface($view);
		$t5 = microtime(true);
		$view->flush();
		$t6 = microtime(true);
		if(getenv("GENDBG")){
			printf("GEN biome=%.0fms heights=%.0fms surf=%.0fms cave=%.0fms flush=%.0fms\n",
				($t1-$t0)*1000, ($t2-$t1)*1000, ($t3-$t2)*1000, ($t4-$t3)*1000, ($t6-$t5)*1000);
		}
	}

	/** 原版 postProcess 结尾的结冰：低温群系的水面结冰 */
	private function freezeSurface(ChunkView $view){
		$baseX = $view->chunkX << 4;
		$baseZ = $view->chunkZ << 4;
		for($x = 0; $x < 16; ++$x){
			for($z = 0; $z < 16; ++$z){
				$biome = \vftgen\biome\Biomes::require_($view->getBiomeId($baseX + $x, $baseZ + $z));
				if($biome->temperature >= 0.15){
					continue;
				}
				for($y = 127; $y > 0; --$y){
					$id = $view->getBlockId($baseX + $x, $y, $baseZ + $z);
					if($id === 0){
						continue;
					}
					if(($id === \vftgen\util\B::STILL_WATER || $id === \vftgen\util\B::FLOWING_WATER) && $view->getBlockData($baseX + $x, $y, $baseZ + $z) === 0){
						$view->setBlock($baseX + $x, $y, $baseZ + $z, \vftgen\util\B::ICE, 0);
					}
					break;
				}
			}
		}
	}

	private function getHeights(&$heights, array $biomes, $x, $z){
		$depthRegion = $this->depthNoise->getRegion2D($x, $z, 5, 5, 200.0, 200.0);
		$mainRegion = $this->perlinNoise1->getRegion($x, 0, $z, 5, 17, 5, 8.55515, 4.277575, 8.55515);
		$minRegion = $this->lperlinNoise1->getRegion($x, 0, $z, 5, 17, 5, 684.412, 855.515, 684.412);
		$maxRegion = $this->lperlinNoise2->getRegion($x, 0, $z, 5, 17, 5, 684.412, 684.412, 684.412);

		$heights = array_fill(0, 5 * 5 * 17, 0.0);
		$noiseIndex = 0;
		$depthIndex = 0;
		for($columnX = 0; $columnX < 5; ++$columnX){
			for($columnZ = 0; $columnZ < 5; ++$columnZ){
				$scale = 0.0;
				$depth = 0.0;
				$totalWeight = 0.0;
				$center = $biomes[$columnX + 2 + ($columnZ + 2) * 10];
				for($offsetX = -1; $offsetX <= 1; ++$offsetX){
					for($offsetZ = -1; $offsetZ <= 1; ++$offsetZ){
						$neighbor = $biomes[$columnX + $offsetX + 2 + ($columnZ + $offsetZ + 2) * 10];
						$weight = $this->biomeWeights[$offsetX + 2 + ($offsetZ + 2) * 5] / ($neighbor->depth + 2.0);
						if($neighbor->depth > $center->depth){
							$weight /= 2.0;
						}
						$scale += \vftgen\util\M::f($neighbor->scale * $weight);
						$depth += \vftgen\util\M::f($neighbor->depth * $weight);
						$totalWeight += $weight;
					}
				}
				$scale /= $totalWeight;
				$depth /= $totalWeight;
				$scale = $scale * 0.9 + 0.1;
				$depth = ($depth * 4.0 - 1.0) / 8.0;
				$depthNoiseValue = $depthRegion[$depthIndex] / 8000.0;
				if($depthNoiseValue < 0.0){
					$depthNoiseValue = -$depthNoiseValue * 0.3;
				}
				$depthNoiseValue = $depthNoiseValue * 3.0 - 2.0;
				if($depthNoiseValue < 0.0){
					$depthNoiseValue /= 2.0;
					if($depthNoiseValue < -1.0){
						$depthNoiseValue = -1.0;
					}
					$depthNoiseValue /= 1.4;
					$depthNoiseValue /= 2.0;
				}else{
					if($depthNoiseValue > 1.0){
						$depthNoiseValue = 1.0;
					}
					$depthNoiseValue /= 8.0;
				}
				++$depthIndex;
				$height = $depth;
				$height += $depthNoiseValue * 0.2;
				$height = $height * 8.5 / 8.0;
				$baseHeight = 8.5 + $height * 4.0;
				for($sampleY = 0; $sampleY < 17; ++$sampleY){
					$offset = ($sampleY - $baseHeight) * 12.0 / $scale;
					if($offset < 0.0){
						$offset *= 4.0;
					}
					$low = $minRegion[$noiseIndex] / 256.0;
					$high = $maxRegion[$noiseIndex] / 512.0;
					$blend = ($mainRegion[$noiseIndex] / 10.0 + 1.0) / 2.0;
					if($blend < 0.0){
						$density = $low;
					}elseif($blend > 1.0){
						$density = $high;
					}else{
						$density = $low + ($high - $low) * $blend;
					}
					$density -= $offset;
					if($sampleY > 13){
						$slide = ($sampleY - 13) / 3.0;
						$density = $density * (1.0 - $slide) + -10.0 * $slide;
					}
					$heights[$noiseIndex] = \vftgen\util\M::f($density);
					++$noiseIndex;
				}
			}
		}
	}

	private function prepareHeights(ChunkView $view, \vftgen\util\Rng $random, $chunkX, $chunkZ, array $rawBiomes = null){
		$xs = $chunkX * 4;
		$zs = $chunkZ * 4;
		if($rawBiomes === null){
			$biomes = [];
			$this->biomeSource->fillRawBiomeData($biomes, $xs - 2, $zs - 2);
		}else{
			$biomes = [];
			for($i = 0; $i < 100; ++$i){
				$biomes[$i] = \vftgen\biome\Biomes::require_($rawBiomes[$i]);
			}
		}
		$heights = [];
		$this->getHeights($heights, $biomes, $xs, $zs);

		$blocks = &$view->blocks;
		$orig = &$view->origBlocks;
		$dirty = &$view->dirtyB;
		for($xc = 0; $xc < 4; ++$xc){
			for($zc = 0; $zc < 4; ++$zc){
				$p00 = ($xc * 5 + $zc) * 17;
				$p01 = ($xc * 5 + $zc + 1) * 17;
				$p10 = (($xc + 1) * 5 + $zc) * 17;
				$p11 = (($xc + 1) * 5 + $zc + 1) * 17;
				for($yc = 0; $yc < 16; ++$yc){
					$d00 = $heights[$p00 + $yc];
					$d01 = $heights[$p01 + $yc];
					$d10 = $heights[$p10 + $yc];
					$d11 = $heights[$p11 + $yc];
					$s00 = ($heights[$p00 + $yc + 1] - $d00) * 0.125;
					$s01 = ($heights[$p01 + $yc + 1] - $d01) * 0.125;
					$s10 = ($heights[$p10 + $yc + 1] - $d10) * 0.125;
					$s11 = ($heights[$p11 + $yc + 1] - $d11) * 0.125;
					for($j = 8; $j !== 0; --$j){
						$y = $yc * 8 + 8 - $j;
						$atZ0 = $d00;
						$atZ1 = $d01;
						$xStep0 = ($d10 - $d00) * 0.25;
						$xStep1 = ($d11 - $d01) * 0.25;
						for($k = 0; $k < 4; ++$k){
							$zStep = ($atZ1 - $atZ0) * 0.25;
							$idx = ((($xc * 4 + $k) << 11) | (($zc * 4) << 7) | $y) - 128;
							$density = $atZ0 - $zStep;
							for($l = 0; $l < 4; ++$l){
								$density += $zStep;
								$idx += 128;
								if($density > 0.0){
									$v = 1;
								}elseif($y < 63){
									$v = 9;
								}else{
									$v = 0;
								}
								if($v !== $blocks[$idx]){
									$blocks[$idx] = $v;
									$dirty[$idx] = true;
								}
							}
							$atZ0 += $xStep0;
							$atZ1 += $xStep1;
						}
						$d00 += $s00;
						$d01 += $s01;
						$d10 += $s10;
						$d11 += $s11;
					}
				}
			}
		}
	}

	private function buildSurfaces(ChunkView $view, \vftgen\util\Rng $random){
		$baseX = $view->chunkX << 4;
		$baseZ = $view->chunkZ << 4;
		$surfaceDepths = $this->perlinNoise2->getRegion2D($baseX, $baseZ, 16, 16, 1.0 / 16.0, 1.0 / 16.0);
		$biomes = [];
		for($x = 0; $x < 16; ++$x){
			for($z = 0; $z < 16; ++$z){
				$biomes[$x][$z] = \vftgen\biome\Biomes::require_($view->getBiomeId($baseX + $x, $baseZ + $z));
			}
		}
		for($x = 0; $x < 16; ++$x){
			for($z = 0; $z < 16; ++$z){
				$biomes[$x][$z]->buildSurfaceAt($random, $view, $baseX + $x, $baseZ + $z, $surfaceDepths[$x * 16 + $z]);

			}
		}
	}

	public function populateChunk($chunkX, $chunkZ){
		if($this->decorator !== null){
			$this->decorator->populate($chunkX, $chunkZ);
		}
	}

	/** 调试：返回某区块的 5x5x17 密度数组 */
	public function debugHeights($chunkX, $chunkZ){
		$biomes = [];
		$xs = $chunkX * 4;
		$zs = $chunkZ * 4;
		$this->biomeSource->fillRawBiomeData($biomes, $xs - 2, $zs - 2);
		$heights = [];
		$ta = microtime(true);
		$this->getHeights($heights, $biomes, $xs, $zs);
		if(getenv("GENDBG")){ printf("  getHeights=%.0fms\n", (microtime(true)-$ta)*1000); }
		return $heights;
	}

	public function getSpawn(){
		list($x, $y, $z) = $this->biomeSource->getSpawnPosition();
		// 原版 y 直接给 128，这里落到地表附近，避免掉进虚空
		for($yy = 127; $yy > 1; --$yy){
			if($this->level->getBlockIdAt($x, $yy, $z) !== 0){
				return new \pocketmine\math\Vector3($x + 0.5, $yy + 1.6, $z + 0.5);
			}
		}
		return new \pocketmine\math\Vector3($x + 0.5, 64, $z + 0.5);
	}
}
