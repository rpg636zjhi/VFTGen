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
 * 原版 SwamplandHut（沼泽小屋）。尺寸 7x7x9，基准 y=64，postProcess 时按平均地面高度整栋下移。
 * 用到的方块：木板 5:1、原木 17:0、栅栏 85、花盆 140、工作台 58、炼药锅 118、
 * 云杉楼梯 134、橡木楼梯 53。
 */
class SwamplandHut extends ScatteredFeaturePiece{
	public $witchSpawned = false;

	public function __construct(\vftgen\util\Rng $rng, $x, $z){
		parent::__construct($rng, $x, 64, $z, 7, 7, 9);
		$this->witchSpawned = false;
	}

	/**
	 * 原版 placeCauldron：炼药锅方块数据是水位（2..5），随后随机决定药水类型。
	 * 0.14 的药水存在 CauldronBlockEntity 里，\vftgen\generator\ChunkView 没有方块实体，这里只保留
	 * 原版的随机数消耗顺序（nextInt(100)），方块本身照原版放置。
	 */
	private function placeCauldron($view, \vftgen\util\Rng $rng, $x, $y, $z, BoundingBox $box){
		$wx = $this->getWorldX($x, $z);
		$wy = $this->getWorldY($y);
		$wz = $this->getWorldZ($x, $z);
		if(!$box->isInside($wx, $wy, $wz)){
			return;
		}
		if($view->getBlockId($wx, $wy, $wz) !== 118){
			$level = $rng->nextInt(6 - 2) + 2; // CauldronBlock::MAX_FILL_LEVEL = 6
			$view->setBlock($wx, $wy, $wz, 118, $level);
			$rng->nextInt(100); // 原版：药水类型（这里没有方块实体，跳过药水）
		}
	}

	/**
	 * 原版 postProcessMobsAt：在 (2,5) 生成女巫。
	 * \vftgen\generator\ChunkView 只负责方块，没有实体接口，这里保留状态机（witchSpawned）而不生成实体。
	 */
	public function postProcessMobsAt($view, \vftgen\util\Rng $rng, BoundingBox $box){
		if($this->witchSpawned){
			return;
		}
		$this->witchSpawned = true;
	}

	public function postProcess($view, \vftgen\util\Rng $rng, BoundingBox $box){
		$placed = $this->updateAverageGroundHeight($view, $box, 1);
		if(!$placed){
			return $placed;
		}

		$this->generateBox($view, $box, 0, 2, 0, 6, 3, 8, 0, 0, 0, 0, true);
		$this->generateBox($view, $box, 1, 1, 1, 5, 1, 7, 5, 1, 5, 1, false);
		$this->generateBox($view, $box, 1, 5, 2, 5, 5, 7, 5, 1, 5, 1, false);
		$this->generateBox($view, $box, 2, 1, 0, 4, 1, 0, 5, 1, 5, 1, false);
		$this->generateBox($view, $box, 2, 2, 2, 3, 4, 2, 5, 1, 5, 1, false);
		$this->generateBox($view, $box, 1, 2, 3, 1, 4, 6, 5, 1, 5, 1, false);
		$this->generateBox($view, $box, 5, 2, 3, 5, 4, 6, 5, 1, 5, 1, false);
		$this->generateBox($view, $box, 2, 2, 7, 4, 4, 7, 5, 1, 5, 1, false);
		$this->generateBox($view, $box, 1, 0, 2, 1, 4, 2, 17, 0, 17, 0, false);
		$this->generateBox($view, $box, 5, 0, 2, 5, 4, 2, 17, 0, 17, 0, false);
		$this->generateBox($view, $box, 1, 0, 7, 1, 4, 7, 17, 0, 17, 0, false);
		$this->generateBox($view, $box, 5, 0, 7, 5, 4, 7, 17, 0, 17, 0, false);

		$this->placeBlock($view, 85, 0, 2, 3, 2, $box);
		$this->placeBlock($view, 85, 0, 3, 3, 7, $box);
		$this->placeBlock($view, 0, 0, 1, 3, 4, $box);
		$this->placeBlock($view, 0, 0, 5, 3, 4, $box);
		$this->placeBlock($view, 0, 0, 5, 3, 5, $box);
		$this->placeBlock($view, 140, 0, 1, 3, 5, $box); // 花盆（原版还会放红蘑菇）
		$this->placeBlock($view, 5, 1, 4, 4, 2, $box);

		$this->placeBlock($view, 58, 0, 3, 2, 6, $box); // 工作台
		$this->placeCauldron($view, $rng, 4, 2, 6, $box);
		$this->placeBlock($view, 85, 0, 1, 2, 1, $box);
		$this->placeBlock($view, 85, 0, 5, 2, 1, $box);

		$stairs3 = $this->getOrientationData(134, 3);
		$stairs1 = $this->getOrientationData(134, 1);
		$stairs0 = $this->getOrientationData(134, 0);
		$stairs2 = $this->getOrientationData(134, 2);
		$this->generateBox($view, $box, 0, 5, 1, 6, 5, 1, 134, $stairs3, 134, $stairs3, false);
		$this->generateBox($view, $box, 0, 5, 2, 0, 5, 7, 134, $stairs0, 134, $stairs0, false);
		$this->generateBox($view, $box, 6, 5, 2, 6, 5, 7, 134, $stairs1, 134, $stairs1, false);
		$this->generateBox($view, $box, 0, 5, 8, 6, 5, 8, 134, $stairs2, 134, $stairs2, false);

		for($z = 2; $z <= 7; $z += 5){
			for($x = 1; $x <= 5; $x += 4){
				$this->fillColumnDown($view, 17, 0, $x, -1, $z, $box);
			}
		}
		return $placed;
	}
}
