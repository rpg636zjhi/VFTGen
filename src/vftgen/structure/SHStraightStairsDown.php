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

/** 原版 SHStraightStairsDown：带楼梯的直走廊。 */
class SHStraightStairsDown extends StrongholdPiece{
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

	public static function createPiece(array &$pieces, \vftgen\util\Rng $rng, $x, $y, $z, $orientation, $depth){
		$box = BoundingBox::orientBox($x, $y, $z, -1, -7, 0, 5, 11, 8, $orientation);
		if(!self::isOkBox($box) || StructurePiece::findCollisionPiece($pieces, $box) !== null){
			return null;
		}
		return new SHStraightStairsDown($depth, $rng, $box, $orientation);
	}

	public function addChildren($start, array &$pieces, \vftgen\util\Rng $rng){
		$this->generateSmallDoorChildForward($start, $pieces, $rng, 1, 1);
	}

	public function postProcess($view, \vftgen\util\Rng $rng, BoundingBox $box){
		$this->genSmoothBox($view, $box, 0, 0, 0, 4, 10, 7, false, $rng);
		$this->generateSmallDoor($view, $rng, $box, $this->entryDoor, 1, 7, 0);
		$this->generateSmallDoor($view, $rng, $box, self::DOOR_OPENING, 1, 1, 7);
		$stairsData = $this->orientData(self::BLOCK_STONE_STAIRS, 2);
		for($step = 0; $step < 6; ++$step){
			$this->placeBlock($view, self::BLOCK_STONE_STAIRS, $stairsData, 1, 6 - $step, $step + 1, $box);
			$this->placeBlock($view, self::BLOCK_STONE_STAIRS, $stairsData, 2, 6 - $step, $step + 1, $box);
			$this->placeBlock($view, self::BLOCK_STONE_STAIRS, $stairsData, 3, 6 - $step, $step + 1, $box);
			if($step < 5){
				$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, 1, 5 - $step, $step + 1, $box);
				$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, 2, 5 - $step, $step + 1, $box);
				$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, 3, 5 - $step, $step + 1, $box);
			}
		}
		return true;
	}
}
