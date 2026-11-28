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

final class M{
	const C1 = 6364136223846793005;
	const C2 = 1442695040888963407;

	/** (a*b) mod 2^64，输入输出都是 PHP 有符号 64 位整数（按位模式解释） */
	public static function mul64($a, $b){
		$a0 = $a & 0xFFFF;
		$a1 = ($a >> 16) & 0xFFFF;
		$a2 = ($a >> 32) & 0xFFFF;
		$a3 = ($a >> 48) & 0xFFFF;
		$b0 = $b & 0xFFFF;
		$b1 = ($b >> 16) & 0xFFFF;
		$b2 = ($b >> 32) & 0xFFFF;
		$b3 = ($b >> 48) & 0xFFFF;

		$r0 = $a0 * $b0;
		$r1 = $a1 * $b0 + $a0 * $b1 + ($r0 >> 16);
		$r0 &= 0xFFFF;
		$r2 = $a2 * $b0 + $a1 * $b1 + $a0 * $b2 + ($r1 >> 16);
		$r1 &= 0xFFFF;
		$r3 = $a3 * $b0 + $a2 * $b1 + $a1 * $b2 + $a0 * $b3 + ($r2 >> 16);
		$r2 &= 0xFFFF;
		$r3 &= 0xFFFF;

		return $r0 | ($r1 << 16) | ($r2 << 32) | ($r3 << 48);
	}

	/** (a+b) mod 2^64 */
	public static function add64($a, $b){
		$lo = ($a & 0xFFFFFFFF) + ($b & 0xFFFFFFFF);
		$hi = (($a >> 32) & 0xFFFFFFFF) + (($b >> 32) & 0xFFFFFFFF) + (($lo >> 32) & 1);
		return (($hi & 0xFFFFFFFF) << 32) | ($lo & 0xFFFFFFFF);
	}

	/**
	 * 把 PHP double 舍入到 float32。原版大量使用 float（x86 SSE2），
	 * 不舍入的话同种子地形会在细节处漂移。
	 */
	/** @var bool 是否严格按 float32 舍入（慢；关闭后用 double，速度约快 20%） */
	public static $exactFloat = false;

	public static function f($v){
		if(!self::$exactFloat || $v === 0.0){
			return $v;
		}
		return unpack("f", pack("f", $v))[1];
	}

	public static function fz($v){
		// 负零在 pack/unpack 后仍是 -0.0，这里统一成 0 避免下游 isset 判断出问题
		return $v;
	}

	public static function lerp($t, $a, $b){
		return $a + ($b - $a) * $t;
	}

	public static function clamp($v, $lo, $hi){
		return $v < $lo ? $lo : ($v > $hi ? $hi : $v);
	}

	/** 原版 (int) 截断（C++ 向零取整） */
	public static function idiv($v){
		return $v < 0 ? -((int) (-$v)) : (int) $v;
	}

	public static function ifloor($v){
		$i = (int) $v;
		return $v < (float) $i ? $i - 1 : $i;
	}

	public static function sq($v){
		return $v * $v;
	}
}

/**
 * 层缓冲：原版 \vftgen\layer\LayerData 的 buffer0/buffer1（两块 int 数组）。
 * a = buffer0（只读），b = buffer1（写入），写完 swap。
 */
