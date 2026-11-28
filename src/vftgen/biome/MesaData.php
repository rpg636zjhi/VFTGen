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

/**
 * 原版 MesaBiome 的黏土带表 / 石柱噪声（每个世界种子算一次，所有 mesa 群系共享）。
 */
final class MesaData{
	const ORANGE = 1;
	const YELLOW = 4;
	const SILVER = 8;
	const BROWN = 12;
	const RED = 14;
	const HARDENED = 16;

	/** @var int[]|null */
	public static $bands = null;
	/** @var \vftgen\noise\PerlinSimplexNoise|null */
	public static $offsetNoise = null;
	/** @var \vftgen\noise\PerlinSimplexNoise|null */
	public static $pillarNoise = null;
	/** @var \vftgen\noise\PerlinSimplexNoise|null */
	public static $pillarRoofNoise = null;

	public static function init($seed){
		if(self::$bands !== null){
			return;
		}
		$bands = array_fill(0, 64, self::HARDENED);
		$random = new \vftgen\util\Rng($seed);
		self::$offsetNoise = new \vftgen\noise\PerlinSimplexNoise($random, 1);
		for($i = 0; $i < 64; ++$i){
			$i += $random->nextInt(5) + 1;
			if($i < 64){
				$bands[$i] = self::ORANGE;
			}
		}
		$yellow = $random->nextInt(4) + 2;
		for($i = 0; $i !== $yellow; ++$i){
			$length = $random->nextInt(3) + 1;
			$start = $random->nextInt(64);
			for($j = 0; $start + $j < 64 && $j < $length; ++$j){
				$bands[$start + $j] = self::YELLOW;
			}
		}
		$brown = $random->nextInt(4) + 2;
		for($i = 0; $i !== $brown; ++$i){
			$length = $random->nextInt(3) + 2;
			$start = $random->nextInt(64);
			for($j = 0; $start + $j < 64 && $j < $length; ++$j){
				$bands[$start + $j] = self::BROWN;
			}
		}
		$red = $random->nextInt(4) + 2;
		for($i = 0; $i !== $red; ++$i){
			$length = $random->nextInt(3) + 1;
			$start = $random->nextInt(64);
			for($j = 0; $start + $j < 64 && $j < $length; ++$j){
				$bands[$start + $j] = self::RED;
			}
		}
		$white = $random->nextInt(3) + 3;
		$position = 0;
		for($i = 0; $i !== $white; ++$i){
			$position += $random->nextInt(16) + 4;
			for($j = 0; $position + $j < 64 && $j < 1; ++$j){
				$bands[$position + $j] = 0;
				if($position + $j > 1 && $random->nextBoolean()){
					$bands[$position + $j - 1] = self::SILVER;
				}
				if($position + $j < 63 && $random->nextBoolean()){
					$bands[$position + $j + 1] = self::SILVER;
				}
			}
		}
		self::$bands = $bands;

		$random2 = new \vftgen\util\Rng($seed);
		self::$pillarNoise = new \vftgen\noise\PerlinSimplexNoise($random2, 4);
		self::$pillarRoofNoise = new \vftgen\noise\PerlinSimplexNoise($random2, 1);
	}

	public static function band($x, $y, $z){
		$offset = self::$offsetNoise->getValue($x * 0.001953125, $z * 0.001953125);
		$shift = (int) round($offset * 2.0);
		return self::$bands[($y + $shift + 64) % 64];
	}
}
