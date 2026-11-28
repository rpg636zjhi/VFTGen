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
namespace vftgen\structure;

/**
 * 原版 StructurePiece.h 里的 BlockSelector。
 * block 用 [id, data] 表示，next() 由子类按位置/是否边缘决定要放的方块。
 */
abstract class BlockSelector{
	/** @var int[] [id, data] */
	public $block = [0, 0];

	/**
	 * @param \vftgen\util\Rng $rng
	 * @param int $x
	 * @param int $y
	 * @param int $z
	 * @param bool $edge
	 */
	abstract public function next(\vftgen\util\Rng $rng, $x, $y, $z, $edge);
}
