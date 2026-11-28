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
 * 原版 ScatteredFeaturePiece（沙漠神殿 / 沼泽小屋的公共基类）。
 * 额外实现了原版 StructurePiece 里这里要用到的 getOrientationData（楼梯等朝向）与
 * fillColumnDown（向下填柱子）的完整逻辑。
 */
abstract class ScatteredFeaturePiece extends StructurePiece{
	public $width;
	public $height;
	public $depth;
	/** 平均地面高度，-1 = 还没算过 */
	public $field48 = -1;

	/** 楼梯类方块 id（原版 BlockShape==10） */
	private static $stairIds = [
		53 => true, 67 => true, 108 => true, 109 => true, 114 => true, 128 => true,
		134 => true, 135 => true, 136 => true, 156 => true, 163 => true, 164 => true, 180 => true,
	];

	public function __construct(\vftgen\util\Rng $rng, $x, $y, $z, $width, $height, $depth){
		parent::__construct(0);
		$this->width = $width;
		$this->height = $height;
		$this->depth = $depth;
		$this->field48 = -1;
		$this->orientation = 0;
		$this->boundingBox = new BoundingBox($x, $y, $z,
			$x + $width - 1, $y + $height - 1, $z + $depth - 1);
	}

	/**
	 * 原版 StructurePiece::getOrientationData：按 piece 朝向换算楼梯/门/梯子等的 data。
	 * 本结构族只会用到楼梯（orientation 恒为 0），其余分支照原版补全。
	 */
	public function getOrientationData($blockId, $data){
		if($blockId === 66){ // rail
			if($this->orientation === 1 || $this->orientation === 3){
				return $data === 0 ? 1 : 0;
			}
			return $data;
		}
		if($blockId === 64 || $blockId === 71){ // 木门 / 铁门
			if($this->orientation === 0){
				if($data === 0){
					return 2;
				}
				if($data === 2){
					return 0;
				}
			}elseif($this->orientation === 1){
				return ($data + 1) & 3;
			}elseif($this->orientation === 3){
				return ($data + 3) & 3;
			}
			return $data;
		}
		if(isset(self::$stairIds[$blockId])){
			if($this->orientation === 0){
				if($data === 2){
					return 3;
				}
				if($data === 3){
					return 2;
				}
			}elseif($this->orientation === 1){
				$map = [0 => 2, 1 => 3, 2 => 0, 3 => 1];
				return isset($map[$data]) ? $map[$data] : $data;
			}elseif($this->orientation === 3){
				$map = [0 => 2, 1 => 3, 2 => 1, 3 => 0];
				return isset($map[$data]) ? $map[$data] : $data;
			}
			return $data;
		}
		if($blockId === 65){ // ladder
			if($this->orientation === 0){
				if($data === 2){
					return 3;
				}
				if($data === 3){
					return 2;
				}
			}elseif($this->orientation === 1){
				$map = [2 => 4, 3 => 5, 4 => 2, 5 => 3];
				return isset($map[$data]) ? $map[$data] : $data;
			}elseif($this->orientation === 3){
				$map = [2 => 5, 3 => 4, 4 => 2, 5 => 3];
				return isset($map[$data]) ? $map[$data] : $data;
			}
			return $data;
		}
		if($blockId === 50){ // torch
			return $this->getTorchData($data);
		}
		return $data;
	}

	/**
	 * 原版 StructurePiece::fillColumnDown：
	 * 在 box 内从 (x,y,z) 往下把空气/液体换成指定方块，直到碰到实心块；
	 * 最后把柱脚处的草方块换成泥土。
	 */
	public function fillColumnDown($view, $id, $data, $x, $y, $z, BoundingBox $box){
		$wx = $this->getWorldX($x, $z);
		$wy = $this->getWorldY($y);
		$wz = $this->getWorldZ($x, $z);
		if(!$box->isInside($wx, $wy, $wz)){
			return;
		}
		while($wy > 1){
			$cur = $view->getBlockId($wx, $wy, $wz);
			if($cur !== 0 && !self::isLiquid($cur)){
				break;
			}
			$view->setBlock($wx, $wy, $wz, $id, $data);
			--$wy;
		}
		if($view->getBlockId($wx, $wy, $wz) === \vftgen\util\B::GRASS){
			$view->setBlock($wx, $wy, $wz, \vftgen\util\B::DIRT, 0);
		}
	}

	/**
	 * 原版 BlockSource::getTopSolidBlock(pos, includeWater) 的等价实现
	 * （pos.y = 64，见 ScatteredFeaturePiece.cpp：BlockPos(x, 64, z)）。
	 * 从 startY 向下找第一个挡人的方块（跳过空气/树叶；includeWater=false 时也跳过液体），
	 * 返回它上面一格（原版 LevelChunk::getTopSolidBlock 返回 height+2，即实心方块 y+1）。
	 */
	public function getTopSolidBlock($view, $x, $z, $includeWater = true, $startY = 64){
		if($startY > 127){
			$startY = 127;
		}
		for($y = $startY; $y >= 1; --$y){
			$id = $view->getBlockId($x, $y, $z);
			if($includeWater && self::isLiquid($id)){
				return $y + 1;
			}
			if(\vftgen\structure\StructurePiece::isTerrainBlock($id)){
				return $y + 1;
			}
		}
		return 0;
	}

	/** 原版 ScatteredFeaturePiece::updateAverageGroundHeight */
	public function updateAverageGroundHeight($view, BoundingBox $box, $yOffset){
		if($this->field48 >= 0){
			return true;
		}
		$sum = 0;
		$count = 0;
		for($z = $this->boundingBox->z0; $z <= $this->boundingBox->z1; ++$z){
			for($x = $this->boundingBox->x0; $x <= $this->boundingBox->x1; ++$x){
				++$count;
				$top = $this->getTopSolidBlock($view, $x, $z, true, 64);
				$ground = 0; // 原版 Dimension::getSpawnYPosition()（基础实现返回 0）
				$sum += $top < $ground ? $ground : $top;
			}
		}
		if($count === 0){
			return false;
		}
		$this->field48 = intdiv($sum, $count);
		$dy = $this->field48 - $this->boundingBox->y0 + $yOffset;
		$this->boundingBox->y0 += $dy;
		$this->boundingBox->y1 += $dy;
		return true;
	}

	/**
	 * 本族（沙漠神殿/沼泽小屋）按“第 1/2 个方块给内部、第 3/4 个给边界”的约定写调用，
	 * 与基类（原版 C++ 顺序：第 1 个给边界）相反，这里覆写以保持调用不变。
	 */
	public function generateBox($view, BoundingBox $box, $x0, $y0, $z0, $x1, $y1, $z1, $id, $data, $edgeId, $edgeData, $skipAir){
		for($x = $x0; $x <= $x1; ++$x){
			for($y = $y0; $y <= $y1; ++$y){
				$wy = $this->getWorldY($y);
				for($z = $z0; $z <= $z1; ++$z){
					$wx = $this->getWorldX($x, $z);
					$wz = $this->getWorldZ($x, $z);
					if(!$box->isInside($wx, $wy, $wz)){
						continue;
					}
					if($skipAir && $view->getBlockId($wx, $wy, $wz) === 0){
						continue;
					}
					$edge = ($x === $x0 || $x === $x1 || $y === $y0 || $y === $y1 || $z === $z0 || $z === $z1);
					if($edge){
						$view->setBlock($wx, $wy, $wz, $edgeId, $edgeData);
					}else{
						$view->setBlock($wx, $wy, $wz, $id, $data);
					}
				}
			}
		}
	}
}
