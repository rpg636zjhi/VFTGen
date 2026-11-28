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

/** 原版 SHPortalRoom：末地传送门房间。 */
class SHPortalRoom extends StrongholdPiece{
	public $hasPlacedMobSpawner = false;

	public function __construct($depth = 0, \vftgen\util\Rng $rng = null, BoundingBox $box = null, $orientation = 0){
		parent::__construct($depth);
		if($box === null){
			return;
		}
		// 原版构造函数不消耗随机数
		$this->orientation = $orientation;
		$this->boundingBox = $box;
		$this->hasPlacedMobSpawner = false;
	}

	public static function createPiece(array &$pieces, \vftgen\util\Rng $rng, $x, $y, $z, $orientation, $depth){
		$box = BoundingBox::orientBox($x, $y, $z, -4, -1, 0, 11, 8, 16, $orientation);
		if(!self::isOkBox($box) || StructurePiece::findCollisionPiece($pieces, $box) !== null){
			return null;
		}
		return new SHPortalRoom($depth, $rng, $box, $orientation);
	}

	public function addChildren($start, array &$pieces, \vftgen\util\Rng $rng){
		if($start !== null && $start instanceof SHStartPiece){
			$start->portalRoom = $this;
		}
	}

	public function postProcess($view, \vftgen\util\Rng $rng, BoundingBox $box){
		$this->genSmoothBox($view, $box, 0, 0, 0, 10, 7, 15, false, $rng);
		$this->generateSmallDoor($view, $rng, $box, self::DOOR_GRATES, 4, 1, 0);
		$this->genSmoothBox($view, $box, 1, 6, 1, 1, 6, 14, false, $rng);
		$this->genSmoothBox($view, $box, 9, 6, 1, 9, 6, 14, false, $rng);
		$this->genSmoothBox($view, $box, 2, 6, 1, 8, 6, 2, false, $rng);
		$this->genSmoothBox($view, $box, 2, 6, 14, 8, 6, 14, false, $rng);
		$this->genSmoothBox($view, $box, 1, 1, 1, 2, 1, 4, false, $rng);
		$this->genSmoothBox($view, $box, 8, 1, 1, 9, 1, 4, false, $rng);
		$this->genBox($view, $box, 1, 1, 1, 1, 1, 3, self::BLOCK_LAVA, 0, self::BLOCK_LAVA, 0, false);
		$this->genBox($view, $box, 9, 1, 1, 9, 1, 3, self::BLOCK_LAVA, 0, self::BLOCK_LAVA, 0, false);
		$this->genSmoothBox($view, $box, 3, 1, 8, 7, 1, 12, false, $rng);
		$this->genBox($view, $box, 4, 1, 9, 6, 1, 11, self::BLOCK_LAVA, 0, self::BLOCK_LAVA, 0, false);
		for($z = 3; $z < 14; $z += 2){
			$this->genBox($view, $box, 0, 3, $z, 0, 4, $z, self::BLOCK_IRON_BARS, 0, self::BLOCK_IRON_BARS, 0, false);
			$this->genBox($view, $box, 10, 3, $z, 10, 4, $z, self::BLOCK_IRON_BARS, 0, self::BLOCK_IRON_BARS, 0, false);
		}
		for($x = 2; $x < 9; $x += 2){
			$this->genBox($view, $box, $x, 3, 15, $x, 4, 15, self::BLOCK_IRON_BARS, 0, self::BLOCK_IRON_BARS, 0, false);
		}
		$stairsData = $this->orientData(self::BLOCK_STONE_BRICK_STAIRS, 3);
		$this->genSmoothBox($view, $box, 4, 1, 5, 6, 1, 7, false, $rng);
		$this->genSmoothBox($view, $box, 4, 2, 6, 6, 2, 7, false, $rng);
		$this->genSmoothBox($view, $box, 4, 3, 7, 6, 3, 7, false, $rng);
		for($x = 4; $x <= 6; ++$x){
			$this->placeBlock($view, self::BLOCK_STONE_BRICK_STAIRS, $stairsData, $x, 1, 4, $box);
			$this->placeBlock($view, self::BLOCK_STONE_BRICK_STAIRS, $stairsData, $x, 2, 5, $box);
			$this->placeBlock($view, self::BLOCK_STONE_BRICK_STAIRS, $stairsData, $x, 3, 6, $box);
		}

		$rowA = 2;
		$rowB = 0;
		$colC = 3;
		$colD = 1;
		switch($this->orientation){
			case 0:
				$rowA = 0;
				$rowB = 2;
				break;
			case 3:
				$rowA = 3;
				$rowB = 1;
				$colC = 0;
				$colD = 2;
				break;
			case 1:
				$rowA = 1;
				$rowB = 3;
				$colC = 0;
				$colD = 2;
				break;
		}
		$this->placeBlock($view, self::BLOCK_END_PORTAL_FRAME,
			($rng->nextFloat() > 0.9 ? 4 : 0) + $rowA, 4, 3, 8, $box);
		$this->placeBlock($view, self::BLOCK_END_PORTAL_FRAME,
			($rng->nextFloat() > 0.9 ? 4 : 0) + $rowA, 5, 3, 8, $box);
		$this->placeBlock($view, self::BLOCK_END_PORTAL_FRAME,
			($rng->nextFloat() > 0.9 ? 4 : 0) + $rowA, 6, 3, 8, $box);
		$this->placeBlock($view, self::BLOCK_END_PORTAL_FRAME,
			($rng->nextFloat() > 0.9 ? 4 : 0) + $rowB, 4, 3, 12, $box);
		$this->placeBlock($view, self::BLOCK_END_PORTAL_FRAME,
			($rng->nextFloat() > 0.9 ? 4 : 0) + $rowB, 5, 3, 12, $box);
		$this->placeBlock($view, self::BLOCK_END_PORTAL_FRAME,
			($rng->nextFloat() > 0.9 ? 4 : 0) + $rowB, 6, 3, 12, $box);
		$this->placeBlock($view, self::BLOCK_END_PORTAL_FRAME,
			($rng->nextFloat() > 0.9 ? 4 : 0) + $colC, 3, 3, 9, $box);
		$this->placeBlock($view, self::BLOCK_END_PORTAL_FRAME,
			($rng->nextFloat() > 0.9 ? 4 : 0) + $colC, 3, 3, 10, $box);
		$this->placeBlock($view, self::BLOCK_END_PORTAL_FRAME,
			($rng->nextFloat() > 0.9 ? 4 : 0) + $colC, 3, 3, 11, $box);
		$this->placeBlock($view, self::BLOCK_END_PORTAL_FRAME,
			($rng->nextFloat() > 0.9 ? 4 : 0) + $colD, 7, 3, 9, $box);
		$this->placeBlock($view, self::BLOCK_END_PORTAL_FRAME,
			($rng->nextFloat() > 0.9 ? 4 : 0) + $colD, 7, 3, 10, $box);
		$this->placeBlock($view, self::BLOCK_END_PORTAL_FRAME,
			($rng->nextFloat() > 0.9 ? 4 : 0) + $colD, 7, 3, 11, $box);

		if(!$this->hasPlacedMobSpawner){
			$worldY = $this->getWorldY(3);
			$worldX = $this->getWorldX(5, 6);
			$worldZ = $this->getWorldZ(5, 6);
			if($box->isInside($worldX, $worldY, $worldZ)){
				$this->hasPlacedMobSpawner = true;
				$view->setBlock($worldX, $worldY, $worldZ, self::BLOCK_MOB_SPAWNER, 0);
			}
		}
		return true;
	}
}
