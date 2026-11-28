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

class OreFeature extends Feature{
	private $id;
	private $size;
	private $data;

	public function __construct($id, $size, $data = 0){
		$this->id = $id;
		$this->size = $size;
		$this->data = $data;
	}

	public function place($view, \vftgen\util\Rng $rng, $x, $y, $z){
		$blocks = &$view->blocks;
		$dirty = &$view->dirtyB;
		$lx0 = $view->chunkX << 4;
		$lz0 = $view->chunkZ << 4;
		$x -= $lx0;
		$z -= $lz0;

		$angle = $rng->nextFloat() * M_PI;
		$sx = sin($angle) * $this->size / 8.0;
		$sz = cos($angle) * $this->size / 8.0;
		$fromX = $x + $sx + 8.0;
		$fromY = $y + $rng->nextInt(3) - 2;
		$fromZ = $z + $sz + 8.0;
		$toX = $x + 8.0 - $sx;
		$toY = $y + $rng->nextInt(3) - 2;
		$toZ = $z + 8.0 - $sz;

		for($i = 0; $i !== $this->size; ++$i){
			$t = (float) $i / (float) $this->size;
			$cx = $fromX + ($toX - $fromX) * $t;
			$cy = $fromY + ($toY - $fromY) * $t;
			$cz = $fromZ + ($toZ - $fromZ) * $t;
			$r = $rng->nextFloat() * $this->size / 16.0;
			$d = (sin($i * M_PI / $this->size) + 1.0) * $r + 1.0;
			$h = $d * 0.5;
			$inv = 2.0 / $d;
			$loX = (int) floor($cx - $h); $hiX = (int) floor($h + $cx);
			$loY = (int) floor($cy - $h); $hiY = (int) floor($h + $cy);
			$loZ = (int) floor($cz - $h); $hiZ = (int) floor($h + $cz);
			for($px = $loX; $px <= $hiX; ++$px){
				$dx = ($px + 0.5 - $cx) * $inv;
				if($dx * $dx >= 1.0){
					continue;
				}
				for($py = $loY; $py <= $hiY; ++$py){
					$dy = ($py + 0.5 - $cy) * $inv;
					if($dx * $dx + $dy * $dy >= 1.0){
						continue;
					}
					for($pz = $loZ; $pz <= $hiZ; ++$pz){
						$dz = ($pz + 0.5 - $cz) * $inv;
						if($dx * $dx + $dy * $dy + $dz * $dz >= 1.0){
							continue;
						}
						if($px < 0 || $px > 15 || $pz < 0 || $pz > 15 || $py < 1 || $py > 127){
							continue;
						}
						$bi = ($px << 11) | ($pz << 7) | $py;
						if($blocks[$bi] === \vftgen\util\B::STONE){
							$blocks[$bi] = $this->id;
							$dirty[$bi] = true;
						}
					}
				}
			}
		}
		return true;
	}

}

/** 沙子/沙砾/黏土/圆石团：原版 SandFeature / BlockBlobFeature */
