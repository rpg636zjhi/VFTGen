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

/** 原版 PieceWeight：要塞/村庄等结构生成时的部件权重。 */
class PieceWeight{
	public $name;
	public $weight;
	public $generatedCount = 0;
	public $maxCount = 0;
	public $minDepth = 0;
	public $noRepeat = false;

	/**
	 * 对应 PieceWeight(name, weight, maxPlace, depth)。
	 * 原版另有一个 (name, weight, maxPlace, bool allowInRow) 重载，要塞没有用到。
	 */
	public function __construct($name = "", $weight = 0, $maxPlace = 0, $minDepth = 0){
		$this->name = $name;
		$this->weight = $weight;
		$this->maxCount = $maxPlace;
		$this->minDepth = $minDepth;
	}
}
