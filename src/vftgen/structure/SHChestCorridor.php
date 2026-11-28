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

/** 原版 SHChestCorridor：带箱子的走廊。 */
class SHChestCorridor extends StrongholdPiece{
	public $hasPlacedChest = false;

	public function __construct($depth = 0, \vftgen\util\Rng $rng = null, BoundingBox $box = null, $orientation = 0){
		parent::__construct($depth);
		if($rng === null || $box === null){
			return;
		}
		$this->pieceType = $depth;
		$this->orientation = $orientation;
		$this->entryDoor = $this->randomSmallDoor($rng);
		$this->boundingBox = $box;
		$this->hasPlacedChest = false;
	}

	public static function createPiece(array &$pieces, \vftgen\util\Rng $rng, $x, $y, $z, $orientation, $depth){
		$box = BoundingBox::orientBox($x, $y, $z, -1, -1, 0, 5, 5, 7, $orientation);
		if(!self::isOkBox($box) || StructurePiece::findCollisionPiece($pieces, $box) !== null){
			return null;
		}
		return new SHChestCorridor($depth, $rng, $box, $orientation);
	}

	public function addChildren($start, array &$pieces, \vftgen\util\Rng $rng){
		$this->generateSmallDoorChildForward($start, $pieces, $rng, 1, 1);
	}

	public function postProcess($view, \vftgen\util\Rng $rng, BoundingBox $box){
		$this->genSmoothBox($view, $box, 0, 0, 0, 4, 4, 6, false, $rng);
		$this->generateSmallDoor($view, $rng, $box, $this->entryDoor, 1, 1, 0);
		$this->generateSmallDoor($view, $rng, $box, self::DOOR_OPENING, 1, 1, 6);
		$this->genBox($view, $box, 3, 1, 2, 3, 1, 4, self::BLOCK_STONE_BRICK, 0, 0, 0, false);
		$this->placeBlock($view, self::BLOCK_STONE_SLAB, 5, 3, 1, 1, $box);
		$this->placeBlock($view, self::BLOCK_STONE_SLAB, 5, 3, 1, 5, $box);
		$this->placeBlock($view, self::BLOCK_STONE_SLAB, 5, 3, 2, 2, $box);
		$this->placeBlock($view, self::BLOCK_STONE_SLAB, 5, 3, 2, 4, $box);
		for($z = 2; $z <= 4; ++$z){
			$this->placeBlock($view, self::BLOCK_STONE_SLAB, 5, 2, 1, $z, $box);
		}

		if(!$this->hasPlacedChest){
			$worldY = $this->getWorldY(2);
			$worldX = $this->getWorldX(3, 3);
			$worldZ = $this->getWorldZ(3, 3);
			if($box->isInside($worldX, $worldY, $worldZ)){
				$this->hasPlacedChest = true;
				// 原版战利品表（框架 createChest 返回 false，暂不生成箱子实体）
				$items = [
					new WeighedTreasureItem(388, 3, 1, 3),   // emerald
					new WeighedTreasureItem(265, 10, 1, 5),  // iron ingot
					new WeighedTreasureItem(266, 5, 1, 3),   // gold ingot
					new WeighedTreasureItem(297, 15, 1, 3),  // bread
					new WeighedTreasureItem(260, 15, 1, 3),  // apple
					new WeighedTreasureItem(257, 5, 1, 1),   // iron pickaxe
					new WeighedTreasureItem(267, 5, 1, 1),   // iron sword
					new WeighedTreasureItem(307, 5, 1, 1),   // iron chestplate
					new WeighedTreasureItem(306, 5, 1, 1),   // iron helmet
					new WeighedTreasureItem(308, 5, 1, 1),   // iron leggings
					new WeighedTreasureItem(309, 5, 1, 1),   // iron boots
					new WeighedTreasureItem(351, 15, 3, 14), // dye powder
				];
				$this->createChest($view, $box, $rng, 3, 2, 3, 1, $items, $rng->nextInt(2) + 2);
			}
		}
		return true;
	}
}
