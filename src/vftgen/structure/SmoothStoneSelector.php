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
 * 原版 SmoothStoneSelector.cpp（石头/石砖/怪物蛋的随机外壳选择器）。
 * 选中的结果放在 $this->block = [id, data]。
 */
class SmoothStoneSelector extends BlockSelector{
	public function next(\vftgen\util\Rng $rng, $x, $y, $z, $edge){
		if($edge){
			$data = 0;
			$this->block = [98, 0]; // stone brick
			$selection = $rng->nextFloat();
			if($selection < 0.2){
				$data = 2;
			}elseif($selection < 0.5){
				$data = 1;
			}elseif($selection < 0.55){
				$this->block = [97, 2]; // monster stone egg, data 2
				return;
			}else{
				$data = 0;
			}
			$this->block = [98, $data];
		}else{
			$this->block = [0, 0];
		}
	}
}
