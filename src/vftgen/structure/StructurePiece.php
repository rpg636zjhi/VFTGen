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
 * 原版 StructurePiece 基类（只保留 0.14.1 结构用到的那部分辅助方法）。
 */
abstract class StructurePiece{
	/** @var string|null 战利品队列文件（工作线程写，主线程读取生成箱子方块实体） */
	public static $lootQueue = null;
	/** @var BoundingBox */
	public $boundingBox;
	public $orientation = 255;
	public $pieceType = 0;

	public function __construct($pieceType = 0){
		$this->pieceType = $pieceType;
		$this->boundingBox = new BoundingBox();
	}

	abstract public function postProcess($view, \vftgen\util\Rng $rng, BoundingBox $box);

	public function postProcessMobsAt($view, \vftgen\util\Rng $rng, BoundingBox $box){}

	public function addChildren($start, array &$pieces, \vftgen\util\Rng $rng){}

	public function isInChunk($chunkX, $chunkZ){
		$x = $chunkX * 16;
		$z = $chunkZ * 16;
		return $this->boundingBox->x1 >= $x && $x + 15 >= $this->boundingBox->x0
			&& $this->boundingBox->z1 >= $z && $z + 15 >= $this->boundingBox->z0;
	}

	/** @param StructurePiece[] $pieces */
	public static function findCollisionPiece(array $pieces, BoundingBox $box){
		foreach($pieces as $piece){
			if($box->intersects($piece->boundingBox)){
				return $piece;
			}
		}
		return null;
	}

	public function getWorldX($x, $z){
		switch($this->orientation){
			case 0:
			case 2:
				return $this->boundingBox->x0 + $x;
			case 1:
				return $this->boundingBox->x1 - $z;
			case 3:
				return $this->boundingBox->x0 + $z;
		}
		return $x;
	}

	/** 自然地形方块（用于结构选高度时忽略已放置的结构方块，避免跨区块算出不同高度） */
	public static function isTerrainBlock($id){
		static $ok = [1 => true, 2 => true, 3 => true, 12 => true, 13 => true, 24 => true,
			48 => true, 79 => true, 80 => true, 82 => true, 110 => true, 243 => true];
		return isset($ok[$id]);
	}

	/** 只按自然地形取地表高度（跨工作线程一致） */
	public function getTerrainHeight($view, $x, $z){
		for($y = 127; $y > 0; --$y){
			if(self::isTerrainBlock($view->getBlockId($x, $y, $z))){
				return $y;
			}
		}
		return 0;
	}

	public function getWorldY($y){
		if($this->orientation === 255){
			return $y;
		}
		return $this->boundingBox->y0 + $y;
	}

	public function getWorldZ($x, $z){
		switch($this->orientation){
			case 0:
				return $this->boundingBox->z0 + $z;
			case 1:
			case 3:
				return $this->boundingBox->z0 + $x;
			case 2:
				return $this->boundingBox->z1 - $z;
		}
		return $z;
	}

	public function placeBlock($view, $id, $data, $x, $y, $z, BoundingBox $box){
		$wx = $this->getWorldX($x, $z);
		$wy = $this->getWorldY($y);
		$wz = $this->getWorldZ($x, $z);
		if($box->isInside($wx, $wy, $wz)){
			$view->setBlock($wx, $wy, $wz, $id, $data);
		}
	}

	public function generateBox($view, BoundingBox $box, $x0, $y0, $z0, $x1, $y1, $z1, $id, $data, $edgeId, $edgeData, $skipAir){
		for($x = $x0; $x <= $x1; ++$x){
			for($y = $y0; $y <= $y1; ++$y){
				$wy = $this->getWorldY($y);
				for($z = $z0; $z <= $z1; ++$z){
					$wx2 = $this->getWorldX($x, $z);
					$wz2 = $this->getWorldZ($x, $z);
					if(!$box->isInside($wx2, $wy, $wz2)){
						continue;
					}
					if($skipAir && $view->getBlockId($wx2, $wy, $wz2) === 0){
						continue;
					}
					$useEdge = ($x === $x0 || $x === $x1 || $y === $y0 || $y === $y1 || $z === $z0 || $z === $z1);
					if($useEdge){
						$view->setBlock($wx2, $wy, $wz2, $id, $data);
					}else{
						$view->setBlock($wx2, $wy, $wz2, $edgeId, $edgeData);
					}
				}
			}
		}
	}

	public function generateAirBox($view, BoundingBox $box, $x0, $y0, $z0, $x1, $y1, $z1){
		$this->generateBox($view, $box, $x0, $y0, $z0, $x1, $y1, $z1, 0, 0, 0, 0, false);
	}

	public function generateMaybeBox($view, BoundingBox $box, \vftgen\util\Rng $rng, $probability, $x0, $y0, $z0, $x1, $y1, $z1,
		$id, $edgeId, $skipAir, $brightness = 0){
		for($x = $x0; $x <= $x1; ++$x){
			for($y = $y0; $y <= $y1; ++$y){
				for($z = $z0; $z <= $z1; ++$z){
					if($rng->nextFloat() > $probability){
						continue;
					}
					$wx = $this->getWorldX($x, $z);
					$wy = $this->getWorldY($y);
					$wz = $this->getWorldZ($x, $z);
					if(!$box->isInside($wx, $wy, $wz)){
						continue;
					}
					if($skipAir && $view->getBlockId($wx, $wy, $wz) === 0){
						continue;
					}
					$isEdge = ($y === $y0 || $y === $y1 || $x === $x0 || $x === $x1 || $z === $z0 || $z === $z1);
					$view->setBlock($wx, $wy, $wz, $isEdge ? $id : $edgeId, 0);
				}
			}
		}
	}

	public function generateUpperHalfSphere($view, BoundingBox $box, $x0, $y0, $z0, $x1, $y1, $z1, $id, $skipAir){
		$width = $x1 - $x0 + 1;
		$height = $y1 - $y0 + 1;
		$length = $z1 - $z0 + 1;
		$centerX = $x0 + $width / 2.0;
		$centerZ = $z0 + $length / 2.0;
		for($y = $y0; $y <= $y1; ++$y){
			$fy = ($y - $y0) / $height;
			for($x = $x0; $x <= $x1; ++$x){
				$fx = ($x - $centerX) / ($width * 0.5);
				for($z = $z0; $z <= $z1; ++$z){
					$fz = ($z - $centerZ) / ($length * 0.5);
					if($skipAir && $this->getBlock($view, $x, $y, $z, $box) === 0){
						continue;
					}
					if($fx * $fx + $fy * $fy + $fz * $fz <= 1.05){
						$this->placeBlock($view, $id, 0, $x, $y, $z, $box);
					}
				}
			}
		}
	}

	public function fillColumnDown($view, $id, $data, $x, $y, $z, BoundingBox $box){
		$wx = $this->getWorldX($x, $z);
		$wy = $this->getWorldY($y);
		$wz = $this->getWorldZ($x, $z);
		if(!$box->isInside($wx, $wy, $wz)){
			return;
		}
		while(($view->getBlockId($wx, $wy, $wz) === 0 || self::isLiquid($view->getBlockId($wx, $wy, $wz))) && $wy > 1){
			$view->setBlock($wx, $wy, $wz, $id, $data);
			--$wy;
		}
		if($view->getBlockId($wx, $wy, $wz) === \vftgen\util\B::GRASS){
			$view->setBlock($wx, $wy, $wz, \vftgen\util\B::DIRT, 0);
		}
	}

	public function isAir($view, $x, $y, $z, BoundingBox $box){
		$wx = $this->getWorldX($x, $z);
		$wy = $this->getWorldY($y);
		$wz = $this->getWorldZ($x, $z);
		return $view->getBlockId($wx, $wy, $wz) === 0;
	}

	public function getBlock($view, $x, $y, $z, BoundingBox $box){
		$wx = $this->getWorldX($x, $z);
		$wy = $this->getWorldY($y);
		$wz = $this->getWorldZ($x, $z);
		return $box->isInside($wx, $wy, $wz) ? $view->getBlockId($wx, $wy, $wz) : 0;
	}

	public function edgesLiquid($view, BoundingBox $chunkBox){
		$minX = max($this->boundingBox->x0 - 1, $chunkBox->x0);
		$minY = max($this->boundingBox->y0 - 1, $chunkBox->y0);
		$minZ = max($this->boundingBox->z0 - 1, $chunkBox->z0);
		$maxX = min($this->boundingBox->x1 + 1, $chunkBox->x1);
		$maxY = min($this->boundingBox->y1 + 1, $chunkBox->y1);
		$maxZ = min($this->boundingBox->z1 + 1, $chunkBox->z1);
		for($x = $minX; $x <= $maxX; ++$x){
			for($z = $minZ; $z <= $maxZ; ++$z){
				if(self::isLiquid($view->getBlockId($x, $minY, $z)) || self::isLiquid($view->getBlockId($x, $maxY, $z))){
					return true;
				}
			}
		}
		for($x = $minX; $x <= $maxX; ++$x){
			for($y = $minY; $y <= $maxY; ++$y){
				if(self::isLiquid($view->getBlockId($x, $y, $minZ)) || self::isLiquid($view->getBlockId($x, $y, $maxZ))){
					return true;
				}
			}
		}
		for($z = $minZ; $z <= $maxZ; ++$z){
			for($y = $minY; $y <= $maxY; ++$y){
				if(self::isLiquid($view->getBlockId($minX, $y, $z)) || self::isLiquid($view->getBlockId($maxX, $y, $z))){
					return true;
				}
			}
		}
		return false;
	}

	public static function isLiquid($id){
		return $id === \vftgen\util\B::STILL_WATER || $id === \vftgen\util\B::FLOWING_WATER || $id === 10 || $id === 11;
	}

	public function getBrightness($x, $y, $z, $view){
		// 生成期没有光照：地下按 0（保证蜘蛛网/刷怪笼按原版放置）
		return 0;
	}

	public function getTorchData($data){
		if($data === 255){
			return 5;
		}
		$map = [
			2 => [2 => 3, 0 => 4, 1 => 1, 3 => 2],
			0 => [2 => 4, 0 => 3, 1 => 1, 3 => 2],
			1 => [2 => 1, 0 => 2, 1 => 3, 3 => 4],
			3 => [2 => 2, 0 => 1, 1 => 3, 3 => 4],
		];
		return isset($map[$this->orientation][$data]) ? $map[$this->orientation][$data] : 5;
	}

	public function getOrientationData($blockId, $data){
		if($blockId === 66){ // rail
			if($this->orientation === 1 || $this->orientation === 3){
				return $data === 0 ? 1 : 0;
			}
		}
		return $data;
	}

	public function createChest($view, BoundingBox $box, \vftgen\util\Rng $rng, $x, $y, $z, $data, array $items, $count){
		$wx = $this->getWorldX($x, $z);
		$wy = $this->getWorldY($y);
		$wz = $this->getWorldZ($x, $z);
		if(!$box->isInside($wx, $wy, $wz) || $view->getBlockId($wx, $wy, $wz) === 54){
			return false;
		}
		$view->setBlock($wx, $wy, $wz, 54, $data & 7);
		// 抽取战利品（消耗的随机数和原版一致），再交给主线程加方块实体
		$loot = self::rollChestLoot($rng, $items, $count);
		if(self::$lootQueue !== null && count($loot) > 0){
			@file_put_contents(self::$lootQueue, json_encode([
				"x" => $wx, "y" => $wy, "z" => $wz, "items" => $loot,
			]) . "\n", FILE_APPEND | LOCK_EX);
		}
		return true;
	}

	/** 原版 WeighedTreasureItem::addChestItems 的随机顺序与堆叠逻辑 */
	private static function rollChestLoot(\vftgen\util\Rng $rng, array $items, $count){
		$result = [];
		if(count($items) === 0){
			return $result;
		}
		$total = 0;
		foreach($items as $entry){
			$total += is_array($entry) ? $entry[1] : $entry->weight;
		}
		for($i = 0; $i < $count; ++$i){
			$remainder = $rng->nextInt($total);
			$picked = null;
			foreach($items as $entry){
				$remainder -= is_array($entry) ? $entry[1] : $entry->weight;
				if($remainder < 0){
					$picked = $entry;
					break;
				}
			}
			if($picked === null){
				continue;
			}
			if(is_array($picked)){
				$itemId = $picked[0]; $minC = $picked[2]; $maxC = $picked[3];
			}else{
				$itemId = $picked->itemId; $minC = $picked->minCount; $maxC = $picked->maxCount;
			}
			$wanted = $maxC <= $minC ? $minC : $minC + $rng->nextInt($maxC - $minC + 1);
			$maxStack = self::maxStackSize($itemId);
			if($wanted > $maxStack){
				$placed = 0;
				do{
					$part = min($wanted - $placed, $maxStack);
					$placed += $part;
					$result[] = [$itemId, $part, $rng->nextInt(27)];
				}while($wanted > $placed);
			}else{
				$result[] = [$itemId, $wanted, $rng->nextInt(27)];
			}
		}
		return $result;
	}

	private static function maxStackSize($id){
		static $single = [
			256, 257, 258, 259, 260, 261, 262, 267, 268, 269, 270, 271, 272, 273, 274, 275, 276, 277, 278, 279,
			280, 281, 282, 283, 284, 285, 286, 290, 291, 292, 293, 294, 295, 296, 297, 298, 299, 300, 301, 302,
			303, 304, 305, 306, 307, 308, 309, 310, 311, 312, 313, 314, 315, 316, 317, 318, 319, 320, 321, 322,
			323, 324, 325, 326, 327, 328, 329, 330, 331, 332, 333, 334, 335, 336, 337, 338, 339, 340, 341, 342,
			343, 344, 345, 346, 347, 348, 349, 350, 354, 355, 356, 357, 358, 359, 360, 361, 362, 363, 364, 365,
			366, 367, 368, 369, 370, 371, 372, 373, 374, 375, 376, 377, 378, 379, 380, 381, 382, 383, 384, 385,
			386, 387, 388, 389, 390, 391, 392, 393, 394, 395, 396, 397, 398, 399, 400, 401, 402, 403, 404, 405,
			406, 407, 408, 409, 410, 411, 412, 413, 414, 415, 416, 417, 418, 419, 420, 421, 422,
		];
		return in_array($id, $single, true) ? 1 : 64;
	}
}
