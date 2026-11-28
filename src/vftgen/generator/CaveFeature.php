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

class CaveFeature{
	private $radius = 8;

	public function apply(ChunkView $view, \vftgen\biome\BiomeSource $biomeSource, \vftgen\util\Rng $random){
		$random->setSeed($biomeSource->seed);
		$xScale = intdiv($random->nextInt(), 2) * 2 + 1;
		$zScale = intdiv($random->nextInt(), 2) * 2 + 1;
		$cx = $view->chunkX;
		$cz = $view->chunkZ;
		for($x = $cx - $this->radius; $x <= $cx + $this->radius; ++$x){
			for($z = $cz - $this->radius; $z <= $cz + $this->radius; ++$z){
				$seed = (($x * $xScale + $z * $zScale) ^ $biomeSource->seed) & 0xFFFFFFFF;
				$random->setSeed($seed);
				$this->addFeature($view, $random, $x, $z);
			}
		}
	}

	public function addFeature(ChunkView $view, \vftgen\util\Rng $random, $chunkX, $chunkZ){
		$caves = $random->nextInt($random->nextInt($random->nextInt(40) + 1) + 1);
		if($random->nextInt(15) !== 0){
			$caves = 0;
		}
		for($cave = 0; $cave < $caves; ++$cave){
			$caveX = (float) ($chunkX * 16 + $random->nextInt(16));
			$caveY = (float) $random->nextInt($random->nextInt(120) + 8);
			$caveZ = (float) ($chunkZ * 16 + $random->nextInt(16));
			$tunnels = 1;
			if($random->nextInt(4) === 0){
				$this->addRoom($view, $random, $caveX, $caveY, $caveZ);
				$tunnels += $random->nextInt(4);
			}
			for($i = 0; $i < $tunnels; ++$i){
				$yaw = $random->nextFloat() * M_PI * 2;
				$pitch = (($random->nextFloat() - 0.5) * 2) / 8;
				$thickness = $random->nextFloat() * 2 + $random->nextFloat();
				$this->addTunnel($view, $random, $caveX, $caveY, $caveZ, $thickness, $yaw, $pitch, 0, 0, 1.0);
			}
		}
	}

	private function addRoom(ChunkView $view, \vftgen\util\Rng $random, $x, $y, $z){
		$this->addTunnel($view, $random, $x, $y, $z, 1.0 + $random->nextFloat() * 6.0, 0.0, 0.0, -1, -1, 0.5);
	}

	private function isDiggable($id, $above){
		if($id === \vftgen\util\B::STONE || $id === \vftgen\util\B::DIRT || $id === \vftgen\util\B::GRASS || $id === \vftgen\util\B::HARDENED_CLAY
			|| $id === \vftgen\util\B::STAINED_CLAY || $id === \vftgen\util\B::SANDSTONE || $id === \vftgen\util\B::MYCELIUM || $id === \vftgen\util\B::PODZOL){
			return true;
		}
		if($id !== \vftgen\util\B::SAND){
			return false;
		}
		return $above !== \vftgen\util\B::STILL_WATER;
	}

	private function thinSand(ChunkView $view, $x, $y, $z){
		return $view->getBlockId($x, $y + 1, $z) === \vftgen\util\B::SAND
			&& $view->getBlockId($x, $y + 2, $z) === \vftgen\util\B::SAND
			&& $view->getBlockId($x, $y + 3, $z) === \vftgen\util\B::SAND;
	}

	private function addTunnel(ChunkView $view, \vftgen\util\Rng $random, $startX, $startY, $startZ, $thickness, $yRot, $xRot,
		$step, $dist, $yScale){
		$xMid = $view->chunkX * 16 + 8;
		$zMid = $view->chunkZ * 16 + 8;
		$x = $startX;
		$y = $startY;
		$z = $startZ;
		$yRota = 0.0;
		$xRota = 0.0;
		$rnd = new \vftgen\util\Rng($random->nextInt());

		if($dist <= 0){
			$max = $this->radius * 16 - 16;
			$dist = $max - $rnd->nextInt((int) ($max / 4));
		}
		$singleStep = false;
		if($step === -1){
			$step = (int) ($dist / 2);
			$singleStep = true;
		}
		$splitPoint = $rnd->nextInt((int) ($dist / 2)) + (int) ($dist / 4);
		$steep = $rnd->nextInt(6) === 0;

		for(; $step < $dist; ++$step){
			$rad = 1.5 + sin($step * M_PI / $dist) * $thickness;
			$yRad = $rad * $yScale;
			$xc = cos($xRot);
			$xs = sin($xRot);
			$x += cos($yRot) * $xc;
			$y += $xs;
			$z += sin($yRot) * $xc;
			$xRot *= $steep ? 0.92 : 0.7;
			$xRot += $xRota * 0.1;
			$yRot += $yRota * 0.1;
			$xRota *= 0.9;
			$yRota *= 0.75;
			$xRota += ($rnd->nextFloat() - $rnd->nextFloat()) * $rnd->nextFloat() * 2.0;
			$yRota += ($rnd->nextFloat() - $rnd->nextFloat()) * $rnd->nextFloat() * 4.0;

			if(!$singleStep && $step === $splitPoint && $thickness > 1.0){
				$this->addTunnel($view, $rnd, $x, $y, $z, $rnd->nextFloat() * 0.5 + 0.5, $yRot - M_PI / 2, $xRot / 3, $step, $dist, 1.0);
				$this->addTunnel($view, $rnd, $x, $y, $z, $rnd->nextFloat() * 0.5 + 0.5, $yRot + M_PI / 2, $xRot / 3, $step, $dist, 1.0);
				return;
			}
			if(!$singleStep && $rnd->nextInt(4) === 0){
				continue;
			}

			$xd = $x - $xMid;
			$zd = $z - $zMid;
			$remaining = $dist - $step;
			$rr = $thickness + 2.0 + 16.0;
			if($xd * $xd + $zd * $zd - $remaining * $remaining > $rr * $rr){
				return;
			}
			if($x < $xMid - 16.0 - $rad * 2.0 || $z < $zMid - 16.0 - $rad * 2.0
				|| $x > $xMid + 16.0 + $rad * 2.0 || $z > $zMid + 16.0 + $rad * 2.0){
				continue;
			}

			$x0 = ((int) floor($x - $rad)) - $view->chunkX * 16 - 1;
			$x1 = ((int) floor($x + $rad)) - $view->chunkX * 16 + 1;
			$y0 = ((int) floor($y - $yRad)) - 1;
			$y1 = ((int) floor($y + $yRad)) + 1;
			$z0 = ((int) floor($z - $rad)) - $view->chunkZ * 16 - 1;
			$z1 = ((int) floor($z + $rad)) - $view->chunkZ * 16 + 1;

			$x0 = max(0, $x0); $x1 = min(16, $x1);
			$y0 = max(1, $y0); $y1 = min(120, $y1);
			$z0 = max(0, $z0); $z1 = min(16, $z1);

			$detectedWater = false;
			$blocks = &$view->blocks;
			for($xx = $x0; !$detectedWater && $xx < $x1; ++$xx){
				for($zz = $z0; !$detectedWater && $zz < $z1; ++$zz){
					for($yy = $y1 + 1; !$detectedWater && $yy >= $y0 - 1; --$yy){
						if($yy < 0 || $yy >= 128){
							continue;
						}
						$id = $blocks[($xx << 11) | ($zz << 7) | $yy];
						if($id === \vftgen\util\B::FLOWING_WATER || $id === \vftgen\util\B::STILL_WATER){
							$detectedWater = true;
						}
						if($yy !== $y0 - 1 && $xx !== $x0 && $xx !== $x1 - 1 && $zz !== $z0 && $zz !== $z1 - 1){
							$yy = $y0;
						}
					}
				}
			}
			if($detectedWater){
				continue;
			}

			$baseX = $view->chunkX * 16;
			$baseZ = $view->chunkZ * 16;
			for($xx = $x0; $xx < $x1; ++$xx){
				$xd = ($baseX + $xx + 0.5 - $x) / $rad;
				for($zz = $z0; $zz < $z1; ++$zz){
					$zd = ($baseZ + $zz + 0.5 - $z) / $rad;
					$hasGrass = false;
					if($xd * $xd + $zd * $zd < 1.0){
						for($yy = $y1 - 1; $yy >= $y0; --$yy){
							$yd = ($yy + 0.5 - $y) / $yRad;
							if($yd > -0.7 && $xd * $xd + $yd * $yd + $zd * $zd < 1.0){
								$ci = ($xx << 11) | ($zz << 7) | $yy;
								$block = $blocks[$ci];
								if($block === \vftgen\util\B::GRASS){
									$hasGrass = true;
								}
								if($this->isDiggable($block, $blocks[$ci + 128])){
									if($yy < 10){
										$blocks[$ci] = 11;
										$view->dirtyB[$ci] = true;
									}else{
										if($yy > 124 || $blocks[$ci + 128] !== \vftgen\util\B::SAND || $blocks[$ci + 256] !== \vftgen\util\B::SAND || $blocks[$ci + 384] !== \vftgen\util\B::SAND){
											// 不是薄沙层，跳过
										}else{
											$blocks[$ci + 128] = \vftgen\util\B::SANDSTONE;
											$view->dirtyB[$ci + 128] = true;
										}
										$blocks[$ci] = 0;
										$view->dirtyB[$ci] = true;
										if($hasGrass && $blocks[$ci - 128] === \vftgen\util\B::DIRT){
											$blocks[$ci - 128] = \vftgen\util\B::GRASS;
											$view->dirtyB[$ci - 128] = true;
										}
									}
								}
							}
						}
					}
				}
			}
			if($singleStep){
				break;
			}
		}
	}
}
