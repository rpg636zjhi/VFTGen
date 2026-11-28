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
namespace vftgen\noise;

class ImprovedNoise{
	public $xo = 0.0;
	public $yo = 0.0;
	public $zo = 0.0;
	/** @var int[] */
	public $p = [];

	public function __construct(\vftgen\util\Rng $random = null){
		$this->p = array_fill(0, 512, 0);
		if($random !== null){
			$this->init($random);
		}
	}

	public function init(\vftgen\util\Rng $random){
		$this->xo = \vftgen\util\M::f($random->nextFloat() * 256.0);
		$this->yo = \vftgen\util\M::f($random->nextFloat() * 256.0);
		$this->zo = \vftgen\util\M::f($random->nextFloat() * 256.0);
		for($i = 0; $i < 256; ++$i){
			$this->p[$i] = $i;
		}
		for($i = 0; $i < 256; ++$i){
			$j = $random->nextInt(256 - $i) + $i;
			$old = $this->p[$i];
			$this->p[$i] = $this->p[$j];
			$this->p[$j] = $old;
			$this->p[$i + 256] = $this->p[$i];
		}
	}

	private static function grad2($hash, $x, $z){
		$h = $hash & 15;
		$u = $x * (1 - (($h & 8) >> 3));
		$v = $h < 4 ? 0.0 : ($h === 12 || $h === 14 ? $x : $z);
		return (($h & 1) === 0 ? $u : -$u) + (($h & 2) === 0 ? $v : -$v);
	}

	private static function grad($hash, $x, $y, $z){
		$h = $hash & 15;
		$u = $h < 8 ? $x : $y;
		$v = $h < 4 ? $y : ($h === 12 || $h === 14 ? $x : $z);
		return (($h & 1) === 0 ? $u : -$u) + (($h & 2) === 0 ? $v : -$v);
	}

	/** 返回 [floor, cell, fade] */
	private static function calcValues($value){
		$floored = (int) $value;
		if($value < (float) $floored){
			--$floored;
		}
		$cell = $floored & 255;
		$t = $value - (float) $floored;
		$fade = $t * $t * $t * (($t * 6.0 - 15.0) * $t + 10.0);
		return [$t, $cell, $fade];
	}

	private function blendCube($fx, $fy, $fz, $x, $y, $z, $fadeX, &$a, &$b, &$c, &$d){
		$p = $this->p;
		$A = $p[$x] + $y;
		$AA = $p[$A] + $z;
		$AB = $p[$A + 1] + $z;
		$B = $p[$x + 1] + $y;
		$BA = $p[$B] + $z;
		$BB = $p[$B + 1] + $z;
		$x1 = $fx - 1.0;
		$y1 = $fy - 1.0;
		$z1 = $fz - 1.0;
		$a = \vftgen\util\M::lerp($fadeX, self::grad($p[$AA], $fx, $fy, $fz), self::grad($p[$BA], $x1, $fy, $fz));
		$b = \vftgen\util\M::lerp($fadeX, self::grad($p[$AB], $fx, $y1, $fz), self::grad($p[$BB], $x1, $y1, $fz));
		$c = \vftgen\util\M::lerp($fadeX, self::grad($p[$AA + 1], $fx, $fy, $z1), self::grad($p[$BA + 1], $x1, $fy, $z1));
		$d = \vftgen\util\M::lerp($fadeX, self::grad($p[$AB + 1], $fx, $y1, $z1), self::grad($p[$BB + 1], $x1, $y1, $z1));
	}

	public function getValue($x, $y, $z){
		$px = \vftgen\util\M::f($x + $this->xo);
		$py = \vftgen\util\M::f($y + $this->yo);
		$pz = \vftgen\util\M::f($z + $this->zo);
		list($fx, $x, $fadeX) = self::calcValues($px);
		list($fy, $y, $fadeY) = self::calcValues($py);
		list($fz, $z, $fadeZ) = self::calcValues($pz);
		$a = $b = $c = $d = 0.0;
		$this->blendCube($fx, $fy, $fz, $x, $y, $z, $fadeX, $a, $b, $c, $d);
		return \vftgen\util\M::lerp($fadeZ, \vftgen\util\M::lerp($fadeY, $a, $b), \vftgen\util\M::lerp($fadeY, $c, $d));
	}

	/**
	 * 原版 _readArea：把一个八度的噪声累加到 buffer。
	 */
	public function readArea(&$buffer, $posX, $posY, $posZ, $xSize, $ySize, $zSize, $sx, $sy, $sz, $octaveScale){
		$amplitude = 1.0 / $octaveScale;
		$p = $this->p;
		if($ySize === 1){
			$index = 0;
			for($ix = 0; $ix < $xSize; ++$ix){
				$fx0 = \vftgen\util\M::f($this->xo + ((float) $ix + $posX) * $sx);
				list($fx, $x, $fadeX) = self::calcValues($fx0);
				for($iz = 0; $iz < $zSize; ++$iz){
					$fz0 = \vftgen\util\M::f($this->zo + ((float) $iz + $posZ) * $sz);
					list($fz, $z, $fadeZ) = self::calcValues($fz0);
					$A = $p[$x];
					$AA = $p[$A] + $z;
					$B = $p[$x + 1];
					$BA = $p[$B] + $z;
					$nearZ = \vftgen\util\M::lerp($fadeX, self::grad2($p[$AA], $fx, $fz), self::grad($p[$BA], $fx - 1.0, 0.0, $fz));
					$farZ = \vftgen\util\M::lerp($fadeX, self::grad($p[$AA + 1], $fx, 0.0, $fz - 1.0),
						self::grad($p[$BA + 1], $fx - 1.0, 0.0, $fz - 1.0));
					$value = \vftgen\util\M::lerp($fadeZ, $nearZ, $farZ);
					$buffer[$index] = \vftgen\util\M::f($buffer[$index] + $value * $amplitude);
					++$index;
				}
			}
			return;
		}

		$index = 0;
		$lastY = -1;
		$a = $b = $c = $d = 0.0;
		for($ix = 0; $ix < $xSize; ++$ix){
			$fx0 = \vftgen\util\M::f($this->xo + ((float) $ix + $posX) * $sx);
			list($fx, $x, $fadeX) = self::calcValues($fx0);
			for($iz = 0; $iz < $zSize; ++$iz){
				$fz0 = \vftgen\util\M::f($this->zo + ((float) $iz + $posZ) * $sz);
				list($fz, $z, $fadeZ) = self::calcValues($fz0);
				for($iy = 0; $iy < $ySize; ++$iy){
					$fy0 = \vftgen\util\M::f($this->yo + ((float) $iy + $posY) * $sy);
					list($fy, $y, $fadeY) = self::calcValues($fy0);
					if($iy === 0 || $y !== $lastY){
						$lastY = $y;
						$this->blendCube($fx, $fy, $fz, $x, $y, $z, $fadeX, $a, $b, $c, $d);
					}
					$nearZ = \vftgen\util\M::lerp($fadeY, $a, $b);
					$farZ = \vftgen\util\M::lerp($fadeY, $c, $d);
					$value = \vftgen\util\M::lerp($fadeZ, $nearZ, $farZ);
					$buffer[$index] = \vftgen\util\M::f($buffer[$index] + $value * $amplitude);
					++$index;
				}
			}
		}
	}
}
