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

final class LayerData{
	/** @var int[] */
	public $a = [];
	/** @var int[] */
	public $b = [];

	public function __construct($n = 0){
		if($n > 0){
			$this->a = array_fill(0, $n, 0);
			$this->b = array_fill(0, $n, 0);
		}
	}

	public function swap(){
		$t = $this->a;
		$this->a = $this->b;
		$this->b = $t;
	}
}

/**
 * 生物群系层基类。子类只实现 fillArea()。
 */
