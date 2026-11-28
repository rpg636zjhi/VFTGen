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

/** 原版 FancyTreeFeature（大树/珍稀橡木） */
class FancyTreeFeature extends Feature{
	private $maxHeight = 12;
	private $branchBaseRatio = 0.618;
	private $capRadiusScale = 0.381;
	private $foliageLayers = 4;
	private $minBranchLength = 6;

	private static function free($id){
		return $id === 0 || $id === \vftgen\util\B::LEAVES || $id === \vftgen\util\B::LEAVES2;
	}

	private function steps($dx, $dy, $dz){
		$x = abs($dx); $y = abs($dy); $z = abs($dz);
		if($x < $z && $y < $z){
			return $z;
		}
		return $y < $x ? $x : $y;
	}

	/** @return int -1 表示通畅，否则返回阻挡步数 */
	private function checkLine($view, $fx, $fy, $fz, $tx, $ty, $tz){
		$dx = $tx - $fx; $dy = $ty - $fy; $dz = $tz - $fz;
		$steps = $this->steps($dx, $dy, $dz);
		if($steps === 0){
			return self::free($view->getBlockId($fx, $fy, $fz)) ? -1 : 0;
		}
		$inv = 1.0 / $steps;
		$vx = $inv * $dx; $vy = $inv * $dy; $vz = $inv * $dz;
		$end = $steps + 1;
		for($i = 0; $i !== $end; ++$i){
			$x = $fx + (int) (0.5 + $i * $vx);
			$y = $fy + (int) (0.5 + $i * $vy);
			$z = $fz + (int) (0.5 + $i * $vz);
			if(!self::free($view->getBlockId($x, $y, $z))){
				return $i;
			}
		}
		return -1;
	}

	private function checkLocation($view, $x, $y, $z, &$height){
		$below = $view->getBlockId($x, $y - 1, $z);
		if($below !== \vftgen\util\B::DIRT && $below !== \vftgen\util\B::GRASS && $below !== 60){
			return false;
		}
		$found = $this->checkLine($view, $x, $y, $z, $x, $y + $height - 1, $z);
		if($found === -1){
			return true;
		}
		if($found < $this->minBranchLength){
			return false;
		}
		$height = $found;
		return true;
	}

	private function treeShape($height, $y){
		$fh = (float) $height;
		if((float) $y < $fh * 0.3){
			return -1.0;
		}
		$half = $fh * 0.5;
		$diff = $half - (float) $y;
		$radius = sqrt($half * $half - $diff * $diff);
		if($diff == 0.0){
			$radius = $half;
		}elseif($half <= abs($diff)){
			return 0.0;
		}
		return $radius * 0.5;
	}

	private function foliageShape($layer){
		if($layer < 0 || $layer >= $this->foliageLayers){
			return -1.0;
		}
		if($layer === 0 || $layer === $this->foliageLayers - 1){
			return 2.0;
		}
		return 3.0;
	}

	private function crossection($view, $x, $y, $z, $radius){
		$r = (int) ($radius + 0.618);
		for($dx = -$r; $dx <= $r; ++$dx){
			for($dz = -$r; $dz <= $r; ++$dz){
				$fx = abs($dx) + 0.5;
				$fz = abs($dz) + 0.5;
				if($fx * $fx + $fz * $fz <= $radius * $radius){
					if(self::free($view->getBlockId($x + $dx, $y, $z + $dz))){
						$view->setBlock($x + $dx, $y, $z + $dz, \vftgen\util\B::LEAVES, 0);
					}
				}
			}
		}
	}

	private function logData($fx, $fy, $fz, $tx, $ty, $tz){
		$dx = abs($tx - $fx);
		$dz = abs($tz - $fz);
		$extent = max($dx, $dz);
		if($extent > 0){
			if($dx === $extent){
				return 4;
			}
			if($dz === $extent){
				return 8;
			}
		}
		return 0;
	}

	private function limb($view, $fx, $fy, $fz, $tx, $ty, $tz){
		$dx = $tx - $fx; $dy = $ty - $fy; $dz = $tz - $fz;
		$steps = $this->steps($dx, $dy, $dz);
		if($steps === 0){
			$view->setBlock($fx, $fy, $fz, \vftgen\util\B::LOG, 0);
			return;
		}
		$inv = 1.0 / $steps;
		$vx = $inv * $dx; $vy = $inv * $dy; $vz = $inv * $dz;
		$end = $steps + 1;
		for($i = 0; $i !== $end; ++$i){
			$x = $fx + (int) ($i * $vx + 0.5);
			$y = $fy + (int) ($i * $vy + 0.5);
			$z = $fz + (int) ($i * $vz + 0.5);
			$view->setBlock($x, $y, $z, \vftgen\util\B::LOG, $this->logData($fx, $fy, $fz, $x, $y, $z));
		}
	}

	public function place($view, \vftgen\util\Rng $rng, $x, $y, $z){
		$height = 5 + $rng->nextInt($this->maxHeight);
		if(!$this->checkLocation($view, $x, $y, $z, $height)){
			return false;
		}
		$trunkHeight = (int) ($height * $this->branchBaseRatio);
		if($trunkHeight >= $height){
			$trunkHeight = $height - 1;
		}
		$clustersPerY = (int) (1.382 + pow($height / 13.0, 2.0));
		if($clustersPerY < 1){
			$clustersPerY = 1;
		}
		$trunkTop = $y + $trunkHeight;
		$foliage = [];
		$relativeY = $height - $this->foliageLayers;
		$foliage[] = [$x, $y + $relativeY, $z, $trunkTop];
		for(; $relativeY >= 0; --$relativeY){
			$shape = $this->treeShape($height, $relativeY);
			if($shape < 0.0){
				continue;
			}
			for($i = 0; $i < $clustersPerY; ++$i){
				$radius = $shape * ($rng->nextFloat() + 0.328);
				$angle = $rng->nextFloat() * 2.0 * M_PI;
				$dx = (int) ($radius * sin($angle) + 0.5);
				$dz = (int) ($radius * cos($angle) + 0.5);
				$cx = $x + $dx;
				$cy = $y + $relativeY - 1;
				$cz = $z + $dz;
				if($this->checkLine($view, $cx, $cy, $cz, $cx, $cy + $this->foliageLayers, $cz) !== -1){
					continue;
				}
				$ddx = $x - $cx;
				$ddz = $z - $cz;
				$distance = sqrt($ddx * $ddx + $ddz * $ddz);
				$branchHeight = $cy - $distance * $this->capRadiusScale;
				$branchTop = $branchHeight > $trunkTop ? $trunkTop : (int) $branchHeight;
				if($this->checkLine($view, $x, $branchTop, $z, $cx, $cy, $cz) !== -1){
					continue;
				}
				$foliage[] = [$cx, $cy, $cz, $branchTop];
			}
		}
		foreach($foliage as $f){
			for($layer = 0; $layer < $this->foliageLayers; ++$layer){
				$r = $this->foliageShape($layer);
				if($r < 0){
					continue;
				}
				$this->crossection($view, $f[0], $f[1] + $layer, $f[2], $r);
			}
		}
		$this->limb($view, $x, $y, $z, $x, $y + $trunkHeight, $z);
		foreach($foliage as $f){
			$dy = $f[3] - $y;
			if((float) $dy >= (float) $height * 0.2){
				$this->limb($view, $x, $f[3], $z, $f[0], $f[1], $f[2]);
			}
		}
		return true;
	}
}
