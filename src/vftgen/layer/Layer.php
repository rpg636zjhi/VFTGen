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
namespace vftgen\layer;

abstract class Layer{
	const C1 = 6364136223846793005;
	const C2 = 1442695040888963407;

	/** @var int 64 位种子（PHP 有符号整数按位模式使用） */
	public $worldGenSeed = 0;
	/** @var int */
	public $chunkSeed = 0;
	/** @var int */
	public $baseSeed = 0;
	/** @var Layer|null */
	public $parent = null;

	public function __construct($seed, $parent = null){
		$this->parent = $parent;
		$base = (int) $seed;
		for($i = 0; $i < 3; ++$i){
			$base = \vftgen\util\M::add64(\vftgen\util\M::mul64($base, \vftgen\util\M::add64(\vftgen\util\M::mul64($base, self::C1), self::C2)), (int) $seed);
		}
		$this->baseSeed = $base;
	}

	public function init($seed){
		$seed = (int) $seed;
		$this->worldGenSeed = $seed;
		if($this->parent !== null){
			$this->parent->init($seed);
		}
		for($i = 0; $i < 3; ++$i){
			$this->worldGenSeed = \vftgen\util\M::add64(\vftgen\util\M::mul64($this->worldGenSeed,
				\vftgen\util\M::add64(\vftgen\util\M::mul64($this->worldGenSeed, self::C1), self::C2)), $this->baseSeed);
		}
	}

	public function initRandom($x, $z){
		$cs = (int) $this->worldGenSeed;
		for($i = 0; $i < 2; ++$i){
			$cs = \vftgen\util\M::mul64($cs, \vftgen\util\M::add64(\vftgen\util\M::mul64($cs, self::C1), self::C2));
			$cs = \vftgen\util\M::add64($cs, (int) $x);
			$cs = \vftgen\util\M::mul64($cs, \vftgen\util\M::add64(\vftgen\util\M::mul64($cs, self::C1), self::C2));
			$cs = \vftgen\util\M::add64($cs, (int) $z);
		}
		$this->chunkSeed = $cs;
	}

	public function nextRandom($bound){
		$bound = (int) $bound;
		$r = ($this->chunkSeed >> 24) % $bound;
		if($r < 0){
			$r += $bound;
		}
		$this->chunkSeed = \vftgen\util\M::add64(\vftgen\util\M::mul64($this->chunkSeed,
			\vftgen\util\M::add64(\vftgen\util\M::mul64($this->chunkSeed, self::C1), self::C2)), $this->worldGenSeed);
		return $r;
	}

	public function randomOf(array $values){
		return $values[$this->nextRandom(count($values))];
	}

	public function modeOrRandom($a, $b, $c, $d){
		if($b === $c && $c === $d) return $b;
		if($a === $b && $a === $c) return $a;
		if($a === $b && $a === $d) return $a;
		if($a === $c && $a === $d) return $a;
		if($a === $b && $c !== $d) return $a;
		if($a === $c && $b !== $d) return $a;
		if($a === $d && $b !== $c) return $a;
		if($b === $c && $a !== $d) return $b;
		if($b === $d && $a !== $c) return $b;
		if($c === $d && $a !== $b) return $c;
		return $this->randomOf([$a, $b, $c, $d]);
	}

	public static function isSame($a, $b){
		if($a === $b){
			return true;
		}
		if($a === 38 || $a === 39){
			return $b === 38 || $b === 39;
		}
		$ba = \vftgen\biome\Biomes::get($a);
		$bb = \vftgen\biome\Biomes::get($b);
		if($ba !== null && $bb !== null){
			return $ba->isSame($bb);
		}
		return false;
	}

	public static function isOcean($id){
		return $id === 0 || $id === 24 || $id === 10;
	}

	/**
	 * @param LayerData $data
	 */
	abstract public function fillArea($data, $x, $z, $width, $height);
}
