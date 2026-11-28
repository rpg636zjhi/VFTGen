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
 * 原版 Well.cpp / Well.h。
 * C++ 有三个构造函数，PHP 用一个带类型判断的构造函数代替：
 *   new Well()                                        默认
 *   new Well($start, $type, $rng, $box, $orientation) 指定盒子
 *   new Well($start, $type, $rng, $x, $z)             按村中心生成 6x6x15 盒子
 */
class Well extends VillagePiece{
	public function __construct($start = null, $type = 0, \vftgen\util\Rng $rng = null, $boxOrX = null, $zOrOrientation = 0){
		if($boxOrX instanceof BoundingBox){
			parent::__construct($start, $type);
			$this->orientation = $zOrOrientation;
			$this->boundingBox = $boxOrX;
		}elseif(is_int($boxOrX)){
			parent::__construct();
			$this->orientation = $rng === null ? 0 : $rng->nextInt(4);
			$x = $boxOrX;
			$z = (int) $zOrOrientation;
			switch($this->orientation){
				case 0:
				case 2:
					$this->boundingBox = new BoundingBox($x, 64, $z, $x + 6 - 1, 78, $z + 6 - 1);
					break;
				default:
					$this->boundingBox = new BoundingBox($x, 64, $z, $x + 6 - 1, 78, $z + 6 - 1);
					break;
			}
		}else{
			parent::__construct();
		}
	}

	public function postProcess($view, \vftgen\util\Rng $rng, BoundingBox $box){
		if($this->hPos < 0){
			$height = $this->getAverageGroundHeight($view, $box);
			$this->hPos = $height;
			if($height < 0){
				return true;
			}
			$offset = $height - $this->boundingBox->y1 + 3;
			$this->boundingBox->y0 += $offset;
			$this->boundingBox->y1 += $offset;
		}
		$this->genBox($view, $box, 1, 0, 1, 4, 12, 4,
			VillageBlocks::COBBLESTONE, 0, VillageBlocks::STILL_WATER, 0, false);
		$this->placeBlock($view, VillageBlocks::AIR, 0, 2, 12, 2, $box);
		$this->placeBlock($view, VillageBlocks::AIR, 0, 3, 12, 2, $box);
		$this->placeBlock($view, VillageBlocks::AIR, 0, 2, 12, 3, $box);
		$this->placeBlock($view, VillageBlocks::AIR, 0, 3, 12, 3, $box);
		$this->placeBlock($view, VillageBlocks::FENCE, 0, 1, 13, 1, $box);
		$this->placeBlock($view, VillageBlocks::FENCE, 0, 1, 14, 1, $box);
		$this->placeBlock($view, VillageBlocks::FENCE, 0, 4, 13, 1, $box);
		$this->placeBlock($view, VillageBlocks::FENCE, 0, 4, 14, 1, $box);
		$this->placeBlock($view, VillageBlocks::FENCE, 0, 1, 13, 4, $box);
		$this->placeBlock($view, VillageBlocks::FENCE, 0, 1, 14, 4, $box);
		$this->placeBlock($view, VillageBlocks::FENCE, 0, 4, 13, 4, $box);
		$this->placeBlock($view, VillageBlocks::FENCE, 0, 4, 14, 4, $box);
		$this->genBox($view, $box, 1, 15, 1, 4, 15, 4,
			VillageBlocks::COBBLESTONE, 0, VillageBlocks::COBBLESTONE, 0, false);
		for($i = 0; $i <= 5; ++$i){
			for($j = 0; $j <= 5; ++$j){
				if($j !== 0 && $j !== 5 && $i !== 0 && $i !== 5){
					continue;
				}
				$this->placeBlock($view, VillageBlocks::GRASS_PATH, 0, $j, 11, $i, $box);
				$this->generateAirColumnUp($view, $j, 12, $i, $box);
			}
		}
		return true;
	}
}
