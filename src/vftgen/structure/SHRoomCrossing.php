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

/** 原版 SHRoomCrossing：带装饰的十字房间。 */
class SHRoomCrossing extends StrongholdPiece{
	public $type = 0;

	public function __construct($depth = 0, \vftgen\util\Rng $rng = null, BoundingBox $box = null, $orientation = 0){
		parent::__construct($depth);
		if($rng === null || $box === null){
			return;
		}
		$this->orientation = $orientation;
		$this->entryDoor = $this->randomSmallDoor($rng);
		$this->boundingBox = $box;
		$this->type = $rng->nextInt(5);
	}

	public static function createPiece(array &$pieces, \vftgen\util\Rng $rng, $x, $y, $z, $orientation, $depth){
		$box = BoundingBox::orientBox($x, $y, $z, -4, -1, 0, 11, 7, 11, $orientation);
		if(!self::isOkBox($box) || StructurePiece::findCollisionPiece($pieces, $box) !== null){
			return null;
		}
		return new SHRoomCrossing($depth, $rng, $box, $orientation);
	}

	public function addChildren($start, array &$pieces, \vftgen\util\Rng $rng){
		$this->generateSmallDoorChildForward($start, $pieces, $rng, 4, 1);
		$this->generateSmallDoorChildLeft($start, $pieces, $rng, 1, 4);
		$this->generateSmallDoorChildRight($start, $pieces, $rng, 1, 4);
	}

	public function postProcess($view, \vftgen\util\Rng $rng, BoundingBox $box){
		$this->genSmoothBox($view, $box, 0, 0, 0, 10, 6, 10, false, $rng);
		$this->generateSmallDoor($view, $rng, $box, $this->entryDoor, 4, 1, 0);
		$this->genBox($view, $box, 4, 1, 10, 6, 3, 10, 0, 0, 0, 0, false);
		$this->genBox($view, $box, 0, 1, 4, 0, 3, 6, 0, 0, 0, 0, false);
		$this->genBox($view, $box, 10, 1, 4, 10, 3, 6, 0, 0, 0, 0, false);

		switch($this->type){
			case 0:
				$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, 5, 1, 5, $box);
				$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, 5, 2, 5, $box);
				$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, 5, 3, 5, $box);
				$this->placeBlock($view, self::BLOCK_TORCH, $this->getTorchData(3), 4, 3, 5, $box);
				$this->placeBlock($view, self::BLOCK_TORCH, $this->getTorchData(1), 6, 3, 5, $box);
				$this->placeBlock($view, self::BLOCK_TORCH, $this->getTorchData(2), 5, 3, 4, $box);
				$this->placeBlock($view, self::BLOCK_TORCH, $this->getTorchData(0), 5, 3, 6, $box);
				$this->placeBlock($view, self::BLOCK_STONE_SLAB, 0, 4, 1, 4, $box);
				$this->placeBlock($view, self::BLOCK_STONE_SLAB, 0, 4, 1, 5, $box);
				$this->placeBlock($view, self::BLOCK_STONE_SLAB, 0, 4, 1, 6, $box);
				$this->placeBlock($view, self::BLOCK_STONE_SLAB, 0, 6, 1, 4, $box);
				$this->placeBlock($view, self::BLOCK_STONE_SLAB, 0, 6, 1, 5, $box);
				$this->placeBlock($view, self::BLOCK_STONE_SLAB, 0, 6, 1, 6, $box);
				$this->placeBlock($view, self::BLOCK_STONE_SLAB, 0, 5, 1, 4, $box);
				$this->placeBlock($view, self::BLOCK_STONE_SLAB, 0, 5, 1, 6, $box);
				break;
			case 1:
				for($i = 0; $i < 5; ++$i){
					$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, 3, 1, 3 + $i, $box);
					$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, 7, 1, 3 + $i, $box);
					$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, 3 + $i, 1, 3, $box);
					$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, 3 + $i, 1, 7, $box);
				}
				$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, 5, 1, 5, $box);
				$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, 5, 2, 5, $box);
				$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, 5, 3, 5, $box);
				$this->placeBlock($view, \vftgen\util\B::FLOWING_WATER, 0, 5, 4, 5, $box);
				break;
			case 2:
				for($z = 1; $z <= 9; ++$z){
					$this->placeBlock($view, self::BLOCK_COBBLESTONE, 0, 1, 3, $z, $box);
					$this->placeBlock($view, self::BLOCK_COBBLESTONE, 0, 9, 3, $z, $box);
				}
				for($x = 1; $x <= 9; ++$x){
					$this->placeBlock($view, self::BLOCK_COBBLESTONE, 0, $x, 3, 1, $box);
					$this->placeBlock($view, self::BLOCK_COBBLESTONE, 0, $x, 3, 9, $box);
				}
				$this->placeBlock($view, self::BLOCK_COBBLESTONE, 0, 5, 1, 4, $box);
				$this->placeBlock($view, self::BLOCK_COBBLESTONE, 0, 5, 1, 6, $box);
				$this->placeBlock($view, self::BLOCK_COBBLESTONE, 0, 5, 3, 4, $box);
				$this->placeBlock($view, self::BLOCK_COBBLESTONE, 0, 5, 3, 6, $box);
				$this->placeBlock($view, self::BLOCK_COBBLESTONE, 0, 4, 1, 5, $box);
				$this->placeBlock($view, self::BLOCK_COBBLESTONE, 0, 6, 1, 5, $box);
				$this->placeBlock($view, self::BLOCK_COBBLESTONE, 0, 4, 3, 5, $box);
				$this->placeBlock($view, self::BLOCK_COBBLESTONE, 0, 6, 3, 5, $box);
				$y = 1;
				while($y <= 3){
					$this->placeBlock($view, self::BLOCK_COBBLESTONE, 0, 4, $y, 4, $box);
					$this->placeBlock($view, self::BLOCK_COBBLESTONE, 0, 6, $y, 4, $box);
					$this->placeBlock($view, self::BLOCK_COBBLESTONE, 0, 4, $y, 6, $box);
					$this->placeBlock($view, self::BLOCK_COBBLESTONE, 0, 6, $y, 6, $box);
					++$y;
				}
				$this->placeBlock($view, self::BLOCK_TORCH, 0, 5, 3, 5, $box);
				for($z = 2; $z <= 8; ++$z){
					$this->placeBlock($view, self::BLOCK_PLANKS, 0, 2, 3, $z, $box);
					$this->placeBlock($view, self::BLOCK_PLANKS, 0, 3, 3, $z, $box);
					if($z <= 3 || $z >= 7){
						$this->placeBlock($view, self::BLOCK_PLANKS, 0, 4, 3, $z, $box);
						$this->placeBlock($view, self::BLOCK_PLANKS, 0, 5, 3, $z, $box);
						$this->placeBlock($view, self::BLOCK_PLANKS, 0, 6, 3, $z, $box);
					}
					$this->placeBlock($view, self::BLOCK_PLANKS, 0, 7, 3, $z, $box);
					$this->placeBlock($view, self::BLOCK_PLANKS, 0, 8, 3, $z, $box);
				}
				$ladderData = $this->orientData(self::BLOCK_LADDER, 4);
				$this->placeBlock($view, self::BLOCK_LADDER, $ladderData, 9, 1, 3, $box);
				$this->placeBlock($view, self::BLOCK_LADDER, $ladderData, 9, 2, 3, $box);
				$this->placeBlock($view, self::BLOCK_LADDER, $ladderData, 9, 3, 3, $box);
				break;
			default:
				break;
		}
		return true;
	}
}
