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

class SimplexNoise{
	const GRAD3 = [[1, 1, 0], [-1, 1, 0], [1, -1, 0], [-1, -1, 0], [1, 0, 1], [-1, 0, 1],
		[1, 0, -1], [-1, 0, -1], [0, 1, 1], [0, -1, 1], [0, 1, -1], [0, -1, -1]];

	public $xo = 0.0;
	public $yo = 0.0;
	public $zo = 0.0;
	/** @var int[] */
	public $p = [];

	public function __construct(\vftgen\util\Rng $random){
		$this->p = array_fill(0, 512, 0);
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

	private static function fastfloor($v){
		return $v > 0.0 ? (int) $v : (int) $v - 1;
	}

	public function getValue2($x, $y){
		$F2 = 0.3660254037844386;
		$G2 = 0.21132486540518713;
		$s = ($x + $y) * $F2;
		$i = self::fastfloor($x + $s);
		$j = self::fastfloor($y + $s);
		$t = ($i + $j) * $G2;
		$X0 = $i - $t;
		$Y0 = $j - $t;
		$x0 = $x - $X0;
		$y0 = $y - $Y0;
		$ox = 0;
		$oy = 0;
		if($x0 > $y0){
			$ox = 1;
		}else{
			$oy = 1;
		}
		$x1 = $G2 - $ox + $x0;
		$y1 = $G2 - $oy + $y0;
		$x2 = $x0 - 1.0 + 2.0 * $G2;
		$y2 = $y0 - 1.0 + 2.0 * $G2;
		$ii = $i & 255;
		$jj = $j & 255;
		$p = $this->p;
		$gi0 = $p[$ii + $p[$jj]] % 12;
		$gi1 = $p[$ii + $ox + $p[$jj + $oy]] % 12;
		$gi2 = $p[$ii + 1 + $p[$jj + 1]] % 12;
		$n0 = $n1 = $n2 = 0.0;
		$t0 = 0.5 - ($x0 * $x0 + $y0 * $y0);
		if($t0 >= 0.0){
			$t0 *= $t0;
			$g = self::GRAD3[$gi0];
			$n0 = $t0 * $t0 * ($g[0] * $x0 + $g[1] * $y0);
		}
		$t1 = 0.5 - ($y1 * $y1 + $x1 * $x1);
		if($t1 >= 0.0){
			$t1 *= $t1;
			$g = self::GRAD3[$gi1];
			$n1 = $t1 * $t1 * ($g[0] * $x1 + $g[1] * $y1);
		}
		$t2 = 0.5 - ($x2 * $x2 + $y2 * $y2);
		if($t2 >= 0.0){
			$t2 *= $t2;
			$g = self::GRAD3[$gi2];
			$n2 = $t2 * $t2 * ($g[0] * $x2 + $g[1] * $y2);
		}
		return \vftgen\util\M::f(($n0 + $n1 + $n2) * 70.0);
	}

	public function getValue($x, $y, $z){
		$F3 = 1.0 / 3.0;
		$G3 = 1.0 / 6.0;
		$s = ($x + $y + $z) * $F3;
		$i = self::fastfloor($x + $s);
		$j = self::fastfloor($y + $s);
		$k = self::fastfloor($z + $s);
		$t = ($i + $j + $k) * $G3;
		$x0 = $x - ($i - $t);
		$y0 = $y - ($j - $t);
		$z0 = $z - ($k - $t);
		$o1x = $o1y = $o1z = 0;
		$o2x = $o2y = $o2z = 0;
		if($x0 >= $y0){
			if($y0 >= $z0){
				$o1x = 1; $o2x = 1; $o2y = 1;
			}elseif($x0 >= $z0){
				$o1x = 1; $o2x = 1; $o2z = 1;
			}else{
				$o1z = 1; $o2x = 1; $o2z = 1;
			}
		}else{
			if($y0 < $z0){
				$o1z = 1; $o2y = 1; $o2z = 1;
			}elseif($x0 < $z0){
				$o1y = 1; $o2y = 1; $o2z = 1;
			}else{
				$o1y = 1; $o2x = 1; $o2y = 1;
			}
		}
		$x1 = $G3 - $o1x + $x0;
		$y1 = $G3 - $o1y + $y0;
		$z1 = $G3 - $o1z + $z0;
		$x2 = 2.0 * $G3 - $o2x + $x0;
		$y2 = 2.0 * $G3 - $o2y + $y0;
		$z2 = 2.0 * $G3 - $o2z + $z0;
		$x3 = $x0 - 1.0 + 3.0 * $G3;
		$y3 = $y0 - 1.0 + 3.0 * $G3;
		$z3 = $z0 - 1.0 + 3.0 * $G3;
		$ii = $i & 255;
		$jj = $j & 255;
		$kk = $k & 255;
		$p = $this->p;
		$gi0 = $p[$ii + $p[$jj + $p[$kk]]] % 12;
		$gi1 = $p[$ii + $o1x + $p[$jj + $o1y + $p[$kk + $o1z]]] % 12;
		$gi2 = $p[$ii + $o2x + $p[$jj + $o2y + $p[$kk + $o2z]]] % 12;
		$gi3 = $p[$ii + 1 + $p[$jj + 1 + $p[$kk + 1]]] % 12;
		$n0 = $n1 = $n2 = $n3 = 0.0;
		$t0 = 0.6 - $x0 * $x0 - $y0 * $y0 - $z0 * $z0;
		if($t0 >= 0.0){
			$t0 *= $t0;
			$g = self::GRAD3[$gi0];
			$n0 = $t0 * $t0 * ($x0 * $g[0] + $y0 * $g[1] + $z0 * $g[2]);
		}
		$t1 = 0.6 - $y1 * $y1 - $x1 * $x1 - $z1 * $z1;
		if($t1 >= 0.0){
			$t1 *= $t1;
			$g = self::GRAD3[$gi1];
			$n1 = $t1 * $t1 * ($x1 * $g[0] + $y1 * $g[1] + $z1 * $g[2]);
		}
		$t2 = 0.6 - $x2 * $x2 - $y2 * $y2 - $z2 * $z2;
		if($t2 >= 0.0){
			$t2 *= $t2;
			$g = self::GRAD3[$gi2];
			$n2 = $t2 * $t2 * ($x2 * $g[0] + $y2 * $g[1] + $z2 * $g[2]);
		}
		$t3 = 0.6 - $y3 * $y3 - $x3 * $x3 - $z3 * $z3;
		if($t3 >= 0.0){
			$t3 *= $t3;
			$g = self::GRAD3[$gi3];
			$n3 = $t3 * $t3 * ($x3 * $g[0] + $y3 * $g[1] + $z3 * $g[2]);
		}
		return \vftgen\util\M::f(($n0 + $n1 + $n2 + $n3) * 32.0);
	}

	public function add2(&$buffer, $x, $y, $xSize, $ySize, $xScale, $yScale, $amplitude){
		$index = 0;
		for($iy = 0; $iy < $ySize; ++$iy){
			$fy = $this->yo + ((float) $iy + $y) * $yScale;
			for($ix = 0; $ix < $xSize; ++$ix){
				$fx = $this->xo + ((float) $ix + $x) * $xScale;
				$buffer[$index] = \vftgen\util\M::f($buffer[$index] + $this->getValue2($fx, $fy) * $amplitude);
				++$index;
			}
		}
	}

	public function add3(&$buffer, $posX, $posY, $posZ, $xSize, $ySize, $zSize, $sx, $sy, $sz, $amplitude){
		$index = 0;
		for($ix = 0; $ix < $xSize; ++$ix){
			$fx = $this->xo + ((float) $ix + $posX) * $sx;
			for($iz = 0; $iz < $zSize; ++$iz){
				$fz = $this->zo + ((float) $iz + $posZ) * $sz;
				for($iy = 0; $iy < $ySize; ++$iy){
					$fy = $this->yo + ((float) $iy + $posY) * $sy;
					$buffer[$index] = \vftgen\util\M::f($this->getValue($fx, $fy, $fz) * $amplitude + $buffer[$index]);
					++$index;
				}
			}
		}
	}
}
