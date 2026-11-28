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

class PerlinSimplexNoise{
	public $levels;
	/** @var SimplexNoise[] */
	public $noiseLevels = [];

	public function __construct($arg, $levels){
		$this->levels = $levels;
		$random = $arg instanceof \vftgen\util\Rng ? $arg : new \vftgen\util\Rng($arg);
		for($i = 0; $i < $levels; ++$i){
			$this->noiseLevels[] = new SimplexNoise($random);
		}
	}

	public function getValue($x, $y){
		$value = 0.0;
		$scale = 1.0;
		for($i = 0; $i < $this->levels; ++$i){
			$value += $this->noiseLevels[$i]->getValue2($scale * $x, $scale * $y) / $scale;
			$scale *= 0.5;
		}
		return \vftgen\util\M::f($value);
	}

	public function getValue3($x, $y, $z){
		$value = 0.0;
		$scale = 1.0;
		for($i = 0; $i < $this->levels; ++$i){
			$value += $this->noiseLevels[$i]->getValue($scale * $x, $scale * $y, $scale * $z) / $scale;
			$scale *= 0.5;
		}
		return \vftgen\util\M::f($value);
	}

	/** 索引 = ((x * zSize) + z) * ySize + y */
	public function getRegion($posX, $posY, $posZ, $xSize, $ySize, $zSize, $sx, $sy, $sz){
		$buffer = array_fill(0, $xSize * $ySize * $zSize, 0.0);
		$octave = 1.0;
		for($i = 0; $i < $this->levels; ++$i){
			$this->noiseLevels[$i]->add3($buffer, $posX, $posY, $posZ, $xSize, $ySize, $zSize,
				$sx * $octave, $sy * $octave, $sz * $octave, $octave);
			$octave *= 0.5;
		}
		return $buffer;
	}

	/** 2D 区域（ySize = 1），索引 = x * zSize + z */
	public function getRegion2D($posX, $posZ, $xSize, $zSize, $sx, $sz){
		return $this->getRegion($posX, 10.0, $posZ, $xSize, 1, $zSize, $sx, 1.0, $sz);
	}
}
