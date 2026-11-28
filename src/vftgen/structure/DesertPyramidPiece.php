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
 * 原版 DesertPyramidPiece（沙漠神殿）。
 * 尺寸 21x15x21，基准 y=64；主墓室在 y=-11 附近，4 个箱子按方向摆在主墓室四角。
 * 方块 id：砂岩 24（data 0 普通 / 1 錾制 / 2 平滑）、砂岩楼梯 128、
 * 石半砖 44（data 1 = 砂岩半砖）、染色黏土 159、石压力板 70、TNT 46、箱子 54。
 */
class DesertPyramidPiece extends ScatteredFeaturePiece{
	/** @var bool[] */
	public $hasPlacedChest = [false, false, false, false];

	public function __construct(\vftgen\util\Rng $rng, $x, $z){
		parent::__construct($rng, $x, 64, $z, 21, 15, 21);
		$this->hasPlacedChest = [false, false, false, false];
	}

	/** 原版 ColoredBlock::getBlockDataForItemAuxValue：0.14 物品 aux 与方块 data 互为按位取反 */
	private static function getBlockDataForItemAuxValue($data){
		return (~$data) & 15;
	}

	public function postProcess($view, \vftgen\util\Rng $rng, BoundingBox $box){
		$width = $this->width;   // 21
		$depth = $this->depth;   // 21

		$this->generateBox($view, $box, 0, -4, 0, $width - 1, 0, $depth - 1, 24, 0, 24, 0, false);
		for($i = 1; $i <= 9; ++$i){
			$this->generateBox($view, $box, $i, $i, $i, $width - 1 - $i, $i, $depth - 1 - $i,
				24, 0, 24, 0, false);
			$this->generateBox($view, $box, $i + 1, $i, $i + 1, $width - 2 - $i, $i, $depth - 2 - $i,
				0, 0, 0, 0, false);
		}
		for($x = 0; $x < $width; ++$x){
			for($z = 0; $z < $depth; ++$z){
				$this->fillColumnDown($view, 24, 0, $x, -5, $z, $box);
			}
		}

		$stairs3 = $this->getOrientationData(128, 3);
		$stairs2 = $this->getOrientationData(128, 2);
		$stairs0 = $this->getOrientationData(128, 0);
		$stairs1 = $this->getOrientationData(128, 1);
		$orange = self::getBlockDataForItemAuxValue(14); // 橙色染色黏土 = 1
		$blue = self::getBlockDataForItemAuxValue(4);    // 蓝色染色黏土 = 11

		$this->generateBox($view, $box, 0, 0, 0, 4, 9, 4, 0, 0, 24, 0, false);
		$this->generateBox($view, $box, 1, 10, 1, 3, 10, 3, 24, 0, 24, 0, false);
		$this->placeBlock($view, 128, $stairs3, 2, 10, 0, $box);
		$this->placeBlock($view, 128, $stairs2, 2, 10, 4, $box);
		$this->placeBlock($view, 128, $stairs0, 0, 10, 2, $box);
		$this->placeBlock($view, 128, $stairs1, 4, 10, 2, $box);
		$this->generateBox($view, $box, $width - 5, 0, 0, $width - 1, 9, 4, 0, 0, 24, 0, false);
		$this->generateBox($view, $box, $width - 4, 10, 1, $width - 2, 10, 3, 24, 0, 24, 0, false);
		$this->placeBlock($view, 128, $stairs3, $width - 3, 10, 0, $box);
		$this->placeBlock($view, 128, $stairs2, $width - 3, 10, 4, $box);
		$this->placeBlock($view, 128, $stairs0, $width - 5, 10, 2, $box);
		$this->placeBlock($view, 128, $stairs1, $width - 1, 10, 2, $box);

		$this->generateBox($view, $box, 8, 0, 0, 12, 4, 4, 0, 0, 24, 0, false);
		$this->generateBox($view, $box, 9, 1, 0, 11, 3, 4, 0, 0, 0, 0, false);
		$this->placeBlock($view, 24, 2, 9, 1, 1, $box);
		$this->placeBlock($view, 24, 2, 9, 2, 1, $box);
		$this->placeBlock($view, 24, 2, 9, 3, 1, $box);
		$this->placeBlock($view, 24, 2, 10, 3, 1, $box);
		$this->placeBlock($view, 24, 2, 11, 3, 1, $box);
		$this->placeBlock($view, 24, 2, 11, 2, 1, $box);
		$this->placeBlock($view, 24, 2, 11, 1, 1, $box);
		$this->generateBox($view, $box, 4, 1, 1, 8, 3, 3, 0, 0, 24, 0, false);
		$this->generateBox($view, $box, 4, 1, 2, 8, 2, 2, 0, 0, 0, 0, false);
		$this->generateBox($view, $box, 12, 1, 1, 16, 3, 3, 0, 0, 24, 0, false);
		$this->generateBox($view, $box, 12, 1, 2, 16, 2, 2, 0, 0, 0, 0, false);

		$this->generateBox($view, $box, 5, 4, 5, $width - 6, 4, $depth - 6, 24, 0, 24, 0, false);
		$this->generateBox($view, $box, 9, 4, 9, 11, 4, 11, 0, 0, 0, 0, false);
		$this->generateBox($view, $box, 8, 1, 8, 8, 3, 8, 24, 0, 24, 2, false);
		$this->generateBox($view, $box, 12, 1, 8, 12, 3, 8, 24, 0, 24, 2, false);
		$this->generateBox($view, $box, 8, 1, 12, 8, 3, 12, 24, 0, 24, 2, false);
		$this->generateBox($view, $box, 12, 1, 12, 12, 3, 12, 24, 0, 24, 2, false);
		$this->generateBox($view, $box, 1, 1, 5, 4, 4, 11, 24, 0, 24, 0, false);
		$this->generateBox($view, $box, $width - 5, 1, 5, $width - 2, 4, 11, 24, 0, 24, 0, false);
		$this->generateBox($view, $box, 6, 7, 9, 6, 7, 11, 24, 0, 24, 0, false);
		$this->generateBox($view, $box, $width - 7, 7, 9, $width - 7, 7, 11, 24, 0, 24, 0, false);
		$this->generateBox($view, $box, 5, 5, 9, 5, 7, 11, 24, 2, 24, 2, false);
		$this->generateBox($view, $box, $width - 6, 5, 9, $width - 6, 7, 11, 24, 2, 24, 2, false);
		$this->placeBlock($view, 0, 0, 5, 5, 10, $box);
		$this->placeBlock($view, 0, 0, 5, 6, 10, $box);
		$this->placeBlock($view, 0, 0, 6, 6, 10, $box);
		$this->placeBlock($view, 0, 0, $width - 6, 5, 10, $box);
		$this->placeBlock($view, 0, 0, $width - 6, 6, 10, $box);
		$this->placeBlock($view, 0, 0, $width - 7, 6, 10, $box);

		$this->generateBox($view, $box, 2, 4, 4, 2, 6, 4, 0, 0, 0, 0, false);
		$this->generateBox($view, $box, $width - 3, 4, 4, $width - 3, 6, 4, 0, 0, 0, 0, false);
		$this->placeBlock($view, 128, $stairs3, 2, 4, 5, $box);
		$this->placeBlock($view, 128, $stairs3, 2, 3, 4, $box);
		$this->placeBlock($view, 128, $stairs3, $width - 3, 4, 5, $box);
		$this->placeBlock($view, 128, $stairs3, $width - 3, 3, 4, $box);
		$this->generateBox($view, $box, 1, 1, 3, 2, 2, 3, 24, 0, 24, 0, false);
		$this->generateBox($view, $box, $width - 3, 1, 3, $width - 2, 2, 3, 24, 0, 24, 0, false);
		$this->placeBlock($view, 128, 0, 1, 1, 2, $box);
		$this->placeBlock($view, 128, 0, $width - 2, 1, 2, $box);
		$this->placeBlock($view, 44, 1, 1, 2, 2, $box);
		$this->placeBlock($view, 44, 1, $width - 2, 2, 2, $box);
		$this->placeBlock($view, 128, $stairs1, 2, 1, 2, $box);
		$this->placeBlock($view, 128, $stairs0, $width - 3, 1, 2, $box);
		$this->generateBox($view, $box, 4, 3, 5, 4, 3, 18, 24, 0, 24, 0, false);
		$this->generateBox($view, $box, $width - 5, 3, 5, $width - 5, 3, 17, 24, 0, 24, 0, false);
		$this->generateBox($view, $box, 3, 1, 5, 4, 2, 16, 0, 0, 0, 0, false);
		$this->generateBox($view, $box, $width - 6, 1, 5, $width - 5, 2, 16, 0, 0, 0, 0, false);
		for($z = 5; $z <= 17; $z += 2){
			$this->placeBlock($view, 24, 2, 4, 1, $z, $box);
			$this->placeBlock($view, 24, 1, 4, 2, $z, $box);
			$this->placeBlock($view, 24, 2, $width - 5, 1, $z, $box);
			$this->placeBlock($view, 24, 1, $width - 5, 2, $z, $box);
		}

		$this->placeBlock($view, 159, $orange, 10, 0, 7, $box);
		$this->placeBlock($view, 159, $orange, 10, 0, 8, $box);
		$this->placeBlock($view, 159, $orange, 9, 0, 9, $box);
		$this->placeBlock($view, 159, $orange, 11, 0, 9, $box);
		$this->placeBlock($view, 159, $orange, 8, 0, 10, $box);
		$this->placeBlock($view, 159, $orange, 12, 0, 10, $box);
		$this->placeBlock($view, 159, $orange, 7, 0, 10, $box);
		$this->placeBlock($view, 159, $orange, 13, 0, 10, $box);
		$this->placeBlock($view, 159, $orange, 9, 0, 11, $box);
		$this->placeBlock($view, 159, $orange, 11, 0, 11, $box);
		$this->placeBlock($view, 159, $orange, 10, 0, 12, $box);
		$this->placeBlock($view, 159, $orange, 10, 0, 13, $box);
		$this->placeBlock($view, 159, $blue, 10, 0, 10, $box);

		for($x = 0; $x < $width; $x += $width - 1){
			$this->placeBlock($view, 24, 2, $x, 2, 1, $box);
			$this->placeBlock($view, 159, $orange, $x, 2, 2, $box);
			$this->placeBlock($view, 24, 2, $x, 2, 3, $box);
			$this->placeBlock($view, 24, 2, $x, 3, 1, $box);
			$this->placeBlock($view, 159, $orange, $x, 3, 2, $box);
			$this->placeBlock($view, 24, 2, $x, 3, 3, $box);
			$this->placeBlock($view, 159, $orange, $x, 4, 1, $box);
			$this->placeBlock($view, 24, 1, $x, 4, 2, $box);
			$this->placeBlock($view, 159, $orange, $x, 4, 3, $box);
			$this->placeBlock($view, 24, 2, $x, 5, 1, $box);
			$this->placeBlock($view, 159, $orange, $x, 5, 2, $box);
			$this->placeBlock($view, 24, 2, $x, 5, 3, $box);
			$this->placeBlock($view, 159, $orange, $x, 6, 1, $box);
			$this->placeBlock($view, 24, 1, $x, 6, 2, $box);
			$this->placeBlock($view, 159, $orange, $x, 6, 3, $box);
			$this->placeBlock($view, 159, $orange, $x, 7, 1, $box);
			$this->placeBlock($view, 159, $orange, $x, 7, 2, $box);
			$this->placeBlock($view, 159, $orange, $x, 7, 3, $box);
			$this->placeBlock($view, 24, 2, $x, 8, 1, $box);
			$this->placeBlock($view, 24, 2, $x, 8, 2, $box);
			$this->placeBlock($view, 24, 2, $x, 8, 3, $box);
		}
		for($x = 2; $x < $width - 2; $x += $width - 2 - 3){
			$this->placeBlock($view, 24, 2, $x - 1, 2, 0, $box);
			$this->placeBlock($view, 159, $orange, $x, 2, 0, $box);
			$this->placeBlock($view, 24, 2, $x + 1, 2, 0, $box);
			$this->placeBlock($view, 24, 2, $x - 1, 3, 0, $box);
			$this->placeBlock($view, 159, $orange, $x, 3, 0, $box);
			$this->placeBlock($view, 24, 2, $x + 1, 3, 0, $box);
			$this->placeBlock($view, 159, $orange, $x - 1, 4, 0, $box);
			$this->placeBlock($view, 24, 1, $x, 4, 0, $box);
			$this->placeBlock($view, 159, $orange, $x + 1, 4, 0, $box);
			$this->placeBlock($view, 24, 2, $x - 1, 5, 0, $box);
			$this->placeBlock($view, 159, $orange, $x, 5, 0, $box);
			$this->placeBlock($view, 24, 2, $x + 1, 5, 0, $box);
			$this->placeBlock($view, 159, $orange, $x - 1, 6, 0, $box);
			$this->placeBlock($view, 24, 1, $x, 6, 0, $box);
			$this->placeBlock($view, 159, $orange, $x + 1, 6, 0, $box);
			$this->placeBlock($view, 159, $orange, $x - 1, 7, 0, $box);
			$this->placeBlock($view, 159, $orange, $x, 7, 0, $box);
			$this->placeBlock($view, 159, $orange, $x + 1, 7, 0, $box);
			$this->placeBlock($view, 24, 2, $x - 1, 8, 0, $box);
			$this->placeBlock($view, 24, 2, $x, 8, 0, $box);
			$this->placeBlock($view, 24, 2, $x + 1, 8, 0, $box);
		}

		$this->generateBox($view, $box, 8, 4, 0, 12, 6, 0, 24, 2, 24, 2, false);
		$this->placeBlock($view, 0, 0, 8, 6, 0, $box);
		$this->placeBlock($view, 0, 0, 12, 6, 0, $box);
		$this->placeBlock($view, 159, $orange, 9, 5, 0, $box);
		$this->placeBlock($view, 24, 1, 10, 5, 0, $box);
		$this->placeBlock($view, 159, $orange, 11, 5, 0, $box);
		$this->generateBox($view, $box, 8, -14, 8, 12, -11, 12, 24, 2, 24, 2, false);
		$this->generateBox($view, $box, 8, -10, 8, 12, -10, 12, 24, 1, 24, 1, false);
		$this->generateBox($view, $box, 8, -9, 8, 12, -9, 12, 24, 2, 24, 2, false);
		$this->generateBox($view, $box, 8, -8, 8, 12, -1, 12, 24, 0, 24, 0, false);
		$this->generateBox($view, $box, 9, -11, 9, 11, -1, 11, 0, 0, 0, 0, false);
		$this->placeBlock($view, 70, 0, 10, -11, 10, $box);
		$this->generateBox($view, $box, 9, -13, 9, 11, -13, 11, 0, 0, 46, 0, false);
		$this->placeBlock($view, 0, 0, 8, -11, 10, $box);
		$this->placeBlock($view, 0, 0, 8, -10, 10, $box);
		$this->placeBlock($view, 24, 1, 7, -10, 10, $box);
		$this->placeBlock($view, 24, 2, 7, -11, 10, $box);
		$this->placeBlock($view, 0, 0, 12, -11, 10, $box);
		$this->placeBlock($view, 0, 0, 12, -10, 10, $box);
		$this->placeBlock($view, 24, 1, 13, -10, 10, $box);
		$this->placeBlock($view, 24, 2, 13, -11, 10, $box);
		$this->placeBlock($view, 0, 0, 10, -11, 8, $box);
		$this->placeBlock($view, 0, 0, 10, -10, 8, $box);
		$this->placeBlock($view, 24, 1, 10, -10, 7, $box);
		$this->placeBlock($view, 24, 2, 10, -11, 7, $box);
		$this->placeBlock($view, 0, 0, 10, -11, 12, $box);
		$this->placeBlock($view, 0, 0, 10, -10, 12, $box);
		$this->placeBlock($view, 24, 1, 10, -10, 13, $box);
		$this->placeBlock($view, 24, 2, 10, -11, 13, $box);

		// 战利品表（原版顺序 / 权重）
		$items = [
			new WeighedTreasureItem(264, 3, 1, 3),   // 钻石
			new WeighedTreasureItem(265, 10, 1, 5),  // 铁锭
			new WeighedTreasureItem(266, 15, 2, 7),  // 金锭
			new WeighedTreasureItem(388, 2, 1, 3),   // 绿宝石
			new WeighedTreasureItem(352, 20, 4, 6),  // 骨头
			new WeighedTreasureItem(367, 16, 3, 7),  // 腐肉
		];
		$stepX = [0, -1, 0, 1];
		$stepZ = [1, 0, -1, 0];
		$opposite = [2, 3, 0, 1];
		for($i = 0; $i < 4; ++$i){
			if(!$this->hasPlacedChest[$i]){
				$x = $stepX[$i] * 2;
				$z = $stepZ[$i] * 2;
				// 先算数量，保持和原版一致的随机数消耗顺序
				$count = 2 + $rng->nextInt(5);
				$this->hasPlacedChest[$i] = $this->createChest($view, $box, $rng,
					10 + $x, -11, 10 + $z, $opposite[$i], $items, $count);
			}
		}
		return true;
	}
}
