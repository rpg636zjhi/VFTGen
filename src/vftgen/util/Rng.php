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

class Rng{
	const N = 624;

	/** @var int[] */
	private $mt = [];
	/** @var int */
	private $index = 624;
	/** @var int */
	private $seed = 0;

	public function __construct($seed = 0){
		$this->mt = array_fill(0, self::N, 0);
		$this->setSeed($seed);
	}

	public function setSeed($seed){
		$seed = $seed & 0xFFFFFFFF;
		if($seed < 0){
			$seed += 4294967296;
		}
		$this->seed = $seed;
		$this->mt[0] = $seed;
		for($i = 1; $i < self::N; ++$i){
			$prev = $this->mt[$i - 1];
			$this->mt[$i] = (1812433253 * ($prev ^ (($prev >> 30) & 0xFFFFFFFF)) + $i) & 0xFFFFFFFF;
		}
		$this->index = self::N;
	}

	public function getSeed(){
		return $this->seed;
	}

	/** 原版 genrand_int32()，返回 0..2^32-1 的整数（PHP 里是正 int） */
	public function genrand(){
		if($this->index > self::N){
			$this->mt[0] = 5489;
			for($i = 1; $i < self::N; ++$i){
				$prev = $this->mt[$i - 1];
				$this->mt[$i] = (1812433253 * ($prev ^ (($prev >> 30) & 0xFFFFFFFF)) + $i) & 0xFFFFFFFF;
			}
			$this->index = 0;
		}elseif($this->index === self::N){
			$this->index = 0;
		}
		$i = $this->index;
		if($i < 227){
			$y = ($this->mt[$i] & 0x80000000) | ($this->mt[$i + 1] & 0x7FFFFFFF);
			$this->mt[$i] = $this->mt[$i + 397] ^ (($y >> 1) & 0x7FFFFFFF) ^ (($y & 1) ? 0x9908B0DF : 0);
		}elseif($i < 623){
			$y = ($this->mt[$i] & 0x80000000) | ($this->mt[$i + 1] & 0x7FFFFFFF);
			$this->mt[$i] = $this->mt[$i - 227] ^ (($y >> 1) & 0x7FFFFFFF) ^ (($y & 1) ? 0x9908B0DF : 0);
		}else{
			$y = ($this->mt[623] & 0x80000000) | ($this->mt[0] & 0x7FFFFFFF);
			$this->mt[623] = $this->mt[396] ^ (($y >> 1) & 0x7FFFFFFF) ^ (($y & 1) ? 0x9908B0DF : 0);
		}
		$y = $this->mt[$i];
		$this->index = $i + 1;

		$y ^= ($y >> 11);
		$y ^= ($y << 7) & 0x9D2C5680;
		$y ^= ($y << 15) & 0xEFC60000;
		$y ^= ($y >> 18);
		return $y & 0xFFFFFFFF;
	}

	/** 原版 nextInt()：无参数时是 genrand>>1 */
	public function nextInt($n = null){
		if($n === null){
			return $this->genrand() >> 1;
		}
		$n = (int) $n;
		if($n === 0){
			return 0;
		}
		return $this->genrand() % $n;
	}

	/** 原版 nextFloat()：genrand * 2.3283064365386963e-10 */
	public function nextFloat(){
		return $this->genrand() * 2.3283064365386963e-10;
	}

	public function nextDouble(){
		return $this->nextFloat();
	}

	public function nextBoolean(){
		return ($this->genrand() & 0x08000000) !== 0;
	}

	public function nextGaussian(){
		// 地形生成里没用到，保留以对齐原版接口
		$v1 = $this->nextFloat() * 2.0 - 1.0;
		$v2 = $this->nextFloat() * 2.0 - 1.0;
		$s = $v1 * $v1 + $v2 * $v2;
		while($s >= 1.0 || $s == 0.0){
			$v1 = $this->nextFloat() * 2.0 - 1.0;
			$v2 = $this->nextFloat() * 2.0 - 1.0;
			$s = $v1 * $v1 + $v2 * $v2;
		}
		$m = sqrt(log($s) * -2.0 / $s);
		return $v1 * $m;
	}
}

/**
 * 数学辅助：64 位回绕乘法、float32 舍入、常用函数。
 */
