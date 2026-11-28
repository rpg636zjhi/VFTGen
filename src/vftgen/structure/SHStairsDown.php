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

/** 原版 SHStairsDown：楼梯间（也是起始部件的父类）。 */
class SHStairsDown extends StrongholdPiece{
	public $source = false;

	public function __construct($depth = 0, \vftgen\util\Rng $rng = null, BoundingBox $box = null, $orientation = 0){
		parent::__construct($depth);
		if($rng === null || $box === null){
			return;
		}
		$this->pieceType = $depth;
		$this->orientation = $orientation;
		$this->entryDoor = $this->randomSmallDoor($rng);
		$this->boundingBox = $box;
	}

	/** 原版 SHStairsDown(int depth, Random&, int x, int z) 的起始布局，由 SHStartPiece 调用。 */
	protected function initSourceLayout(\vftgen\util\Rng $rng, $x, $z){
		$this->source = true;
		$this->orientation = $rng->nextInt(4);
		// 两个 switch 分支完全一样，都是 5x11x5（y 64..74）
		$this->boundingBox = new BoundingBox($x, 64, $z, $x + 5 - 1, 74, $z + 5 - 1);
	}

	public static function createPiece(array &$pieces, \vftgen\util\Rng $rng, $x, $y, $z, $orientation, $depth){
		$box = BoundingBox::orientBox($x, $y, $z, -1, -7, 0, 5, 11, 5, $orientation);
		if(!self::isOkBox($box) || StructurePiece::findCollisionPiece($pieces, $box) !== null){
			return null;
		}
		return new SHStairsDown($depth, $rng, $box, $orientation);
	}

	public function addChildren($start, array &$pieces, \vftgen\util\Rng $rng){
		if($this->source){
			$start->nextPiece = "FiveCrossing";
		}
		$this->generateSmallDoorChildForward($start, $pieces, $rng, 1, 1);
	}

	public function postProcess($view, \vftgen\util\Rng $rng, BoundingBox $box){
		$this->genSmoothBox($view, $box, 0, 0, 0, 4, 10, 4, false, $rng);
		$this->generateSmallDoor($view, $rng, $box, $this->entryDoor, 1, 7, 0);
		$this->generateSmallDoor($view, $rng, $box, self::DOOR_OPENING, 1, 1, 4);
		$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, 2, 6, 1, $box);
		$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, 1, 5, 1, $box);
		$this->placeBlock($view, self::BLOCK_STONE_SLAB, 5, 1, 6, 1, $box);
		$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, 1, 5, 2, $box);
		$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, 1, 4, 3, $box);
		$this->placeBlock($view, self::BLOCK_STONE_SLAB, 5, 1, 5, 3, $box);
		$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, 2, 4, 3, $box);
		$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, 3, 3, 3, $box);
		$this->placeBlock($view, self::BLOCK_STONE_SLAB, 5, 3, 4, 3, $box);
		$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, 3, 3, 2, $box);
		$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, 3, 2, 1, $box);
		$this->placeBlock($view, self::BLOCK_STONE_SLAB, 5, 3, 3, 1, $box);
		$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, 2, 2, 1, $box);
		$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, 1, 1, 1, $box);
		$this->placeBlock($view, self::BLOCK_STONE_SLAB, 5, 1, 2, 1, $box);
		$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, 1, 1, 2, $box);
		$this->placeBlock($view, self::BLOCK_STONE_SLAB, 5, 1, 1, 3, $box);
		return true;
	}
}
