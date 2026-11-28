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
namespace vftgen\util;

/**
 * 原版 FoliageColor：草/树叶颜色的温度-降雨插值。
 */
final class FoliageColor{
	const GRASS_TL = [0.278431386, 0.815686345, 0.200000018];
	const GRASS_TR = [0.423529446, 0.705882370, 0.576470613];
	const GRASS_BL = [0.749019623, 0.713725507, 0.333333343];
	const GRASS_BR = [0.501960814, 0.705882370, 0.592156887];

	/** @var \vftgen\noise\PerlinSimplexNoise|null */
	private static $grassNoise = null;

	public static function grassNoise(){
		if(self::$grassNoise === null){
			self::$grassNoise = new \vftgen\noise\PerlinSimplexNoise(new Rng(89328), 5);
		}
		return self::$grassNoise;
	}

	private static function sat255($v){
		$i = (int) $v;
		return $i < 0 ? 0 : ($i > 255 ? 255 : $i);
	}

	/**
	 * @return int[] [r, g, b]
	 */
	public static function getGrassColor($temperature, $downfall){
		$x = self::sat255((1.0 - $downfall) * 255.0);
		$y = self::sat255((1.0 - $temperature * $downfall) * 255.0);
		$fx = $x / 256.0;
		$fy = $y / 256.0;
		$invX = 1.0 - $fx;
		$invY = 1.0 - $fy;
		$out = [];
		for($c = 0; $c < 3; ++$c){
			$top = ($fx * self::GRASS_TR[$c] + $invX * self::GRASS_TL[$c]) * $invY;
			$bottom = ($fx * self::GRASS_BR[$c] + $invX * self::GRASS_BL[$c]) * $fy;
			$out[$c] = (int) (($top + $bottom) * 255.0);
		}
		return $out;
	}
}
