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

/** 原版 SHLibrary：要塞图书馆。 */
class SHLibrary extends StrongholdPiece{
	public $isTall = false;

	public function __construct($depth = 0, \vftgen\util\Rng $rng = null, BoundingBox $box = null, $orientation = 0){
		parent::__construct($depth);
		if($rng === null || $box === null){
			return;
		}
		$this->orientation = $orientation;
		$this->entryDoor = $this->randomSmallDoor($rng);
		$this->boundingBox = $box;
		$this->isTall = $box->getYSpan() > 6;
	}

	public static function createPiece(array &$pieces, \vftgen\util\Rng $rng, $x, $y, $z, $orientation, $depth){
		$box = BoundingBox::orientBox($x, $y, $z, -4, -1, 0, 14, 11, 15, $orientation);
		if(!self::isOkBox($box) || StructurePiece::findCollisionPiece($pieces, $box) !== null){
			$box = BoundingBox::orientBox($x, $y, $z, -4, -1, 0, 14, 6, 15, $orientation);
			if(!self::isOkBox($box) || StructurePiece::findCollisionPiece($pieces, $box) !== null){
				return null;
			}
		}
		return new SHLibrary($depth, $rng, $box, $orientation);
	}

	public function addChildren($start, array &$pieces, \vftgen\util\Rng $rng){
	}

	public function postProcess($view, \vftgen\util\Rng $rng, BoundingBox $box){
		$this->genSmoothBox($view, $box, 0, 0, 0, 13, $this->isTall ? 10 : 5, 14, false, $rng);
		$this->generateSmallDoor($view, $rng, $box, $this->entryDoor, 4, 1, 0);
		$this->genMaybeBox($view, $box, $rng, 0.07, 2, 1, 1, 11, 4, 13,
			self::BLOCK_COBWEB, self::BLOCK_COBWEB, false, 0);

		for($d = 1; $d <= 13; ++$d){
			if(($d - 1) % 4 === 0){
				$this->genBox($view, $box, 1, 1, $d, 1, 4, $d, self::BLOCK_PLANKS, 0, self::BLOCK_PLANKS, 0, false);
				$this->genBox($view, $box, 12, 1, $d, 12, 4, $d, self::BLOCK_PLANKS, 0, self::BLOCK_PLANKS, 0, false);
				$this->placeBlock($view, self::BLOCK_TORCH, $this->getTorchData(1), 2, 3, $d, $box);
				$this->placeBlock($view, self::BLOCK_TORCH, $this->getTorchData(3), 11, 3, $d, $box);
				if($this->isTall){
					$this->genBox($view, $box, 1, 6, $d, 1, 9, $d, self::BLOCK_PLANKS, 0, self::BLOCK_PLANKS, 0, false);
					$this->genBox($view, $box, 12, 6, $d, 12, 9, $d, self::BLOCK_PLANKS, 0, self::BLOCK_PLANKS, 0, false);
				}
			}else{
				$this->genBox($view, $box, 1, 1, $d, 1, 4, $d, self::BLOCK_BOOKSHELF, 0, self::BLOCK_BOOKSHELF, 0, false);
				$this->genBox($view, $box, 12, 1, $d, 12, 4, $d, self::BLOCK_BOOKSHELF, 0, self::BLOCK_BOOKSHELF, 0, false);
				if($this->isTall){
					$this->genBox($view, $box, 1, 6, $d, 1, 9, $d, self::BLOCK_BOOKSHELF, 0, self::BLOCK_BOOKSHELF, 0, false);
					$this->genBox($view, $box, 12, 6, $d, 12, 9, $d, self::BLOCK_BOOKSHELF, 0, self::BLOCK_BOOKSHELF, 0, false);
				}
			}
		}

		for($d = 3; $d < 13; $d += 2){
			$this->genBox($view, $box, 3, 1, $d, 4, 3, $d, self::BLOCK_BOOKSHELF, 0, self::BLOCK_BOOKSHELF, 0, false);
			$this->genBox($view, $box, 6, 1, $d, 7, 3, $d, self::BLOCK_BOOKSHELF, 0, self::BLOCK_BOOKSHELF, 0, false);
			$this->genBox($view, $box, 9, 1, $d, 10, 3, $d, self::BLOCK_BOOKSHELF, 0, self::BLOCK_BOOKSHELF, 0, false);
		}

		if($this->isTall){
			$this->genBox($view, $box, 1, 5, 1, 3, 5, 13, self::BLOCK_PLANKS, 0, self::BLOCK_PLANKS, 0, false);
			$this->genBox($view, $box, 10, 5, 1, 12, 5, 13, self::BLOCK_PLANKS, 0, self::BLOCK_PLANKS, 0, false);
			$this->genBox($view, $box, 4, 5, 1, 9, 5, 2, self::BLOCK_PLANKS, 0, self::BLOCK_PLANKS, 0, false);
			$this->genBox($view, $box, 4, 5, 12, 9, 5, 13, self::BLOCK_PLANKS, 0, self::BLOCK_PLANKS, 0, false);
			$this->placeBlock($view, self::BLOCK_PLANKS, 0, 9, 5, 11, $box);
			$this->placeBlock($view, self::BLOCK_PLANKS, 0, 8, 5, 11, $box);
			$this->placeBlock($view, self::BLOCK_PLANKS, 0, 9, 5, 10, $box);
			$this->genBox($view, $box, 3, 6, 2, 3, 6, 12, self::BLOCK_FENCE, 0, self::BLOCK_FENCE, 0, false);
			$this->genBox($view, $box, 10, 6, 2, 10, 6, 10, self::BLOCK_FENCE, 0, self::BLOCK_FENCE, 0, false);
			$this->genBox($view, $box, 4, 6, 2, 9, 6, 2, self::BLOCK_FENCE, 0, self::BLOCK_FENCE, 0, false);
			$this->genBox($view, $box, 4, 6, 12, 8, 6, 12, self::BLOCK_FENCE, 0, self::BLOCK_FENCE, 0, false);
			$this->placeBlock($view, self::BLOCK_FENCE, 0, 9, 6, 11, $box);
			$this->placeBlock($view, self::BLOCK_FENCE, 0, 8, 6, 11, $box);
			$this->placeBlock($view, self::BLOCK_FENCE, 0, 9, 6, 10, $box);
			$ladderData = $this->orientData(self::BLOCK_LADDER, 3);
			$this->placeBlock($view, self::BLOCK_LADDER, $ladderData, 10, 1, 13, $box);
			$this->placeBlock($view, self::BLOCK_LADDER, $ladderData, 10, 2, 13, $box);
			$this->placeBlock($view, self::BLOCK_LADDER, $ladderData, 10, 3, 13, $box);
			$this->placeBlock($view, self::BLOCK_LADDER, $ladderData, 10, 4, 13, $box);
			$this->placeBlock($view, self::BLOCK_LADDER, $ladderData, 10, 5, 13, $box);
			$this->placeBlock($view, self::BLOCK_LADDER, $ladderData, 10, 6, 13, $box);
			$this->placeBlock($view, self::BLOCK_LADDER, $ladderData, 10, 7, 13, $box);
			$this->placeBlock($view, self::BLOCK_FENCE, 0, 6, 9, 7, $box);
			$this->placeBlock($view, self::BLOCK_FENCE, 0, 7, 9, 7, $box);
			$this->placeBlock($view, self::BLOCK_FENCE, 0, 6, 8, 7, $box);
			$this->placeBlock($view, self::BLOCK_FENCE, 0, 7, 8, 7, $box);
			$this->placeBlock($view, self::BLOCK_FENCE, 0, 6, 7, 7, $box);
			$this->placeBlock($view, self::BLOCK_FENCE, 0, 7, 7, 7, $box);
			$this->placeBlock($view, self::BLOCK_FENCE, 0, 5, 7, 7, $box);
			$this->placeBlock($view, self::BLOCK_FENCE, 0, 8, 7, 7, $box);
			$this->placeBlock($view, self::BLOCK_FENCE, 0, 6, 7, 6, $box);
			$this->placeBlock($view, self::BLOCK_FENCE, 0, 6, 7, 8, $box);
			$this->placeBlock($view, self::BLOCK_FENCE, 0, 7, 7, 6, $box);
			$this->placeBlock($view, self::BLOCK_FENCE, 0, 7, 7, 8, $box);
			$this->placeBlock($view, self::BLOCK_TORCH, $this->getTorchData(255), 5, 8, 7, $box);
			$this->placeBlock($view, self::BLOCK_TORCH, $this->getTorchData(255), 8, 8, 7, $box);
			$this->placeBlock($view, self::BLOCK_TORCH, $this->getTorchData(255), 6, 8, 6, $box);
			$this->placeBlock($view, self::BLOCK_TORCH, $this->getTorchData(255), 6, 8, 8, $box);
			$this->placeBlock($view, self::BLOCK_TORCH, $this->getTorchData(255), 7, 8, 6, $box);
			$this->placeBlock($view, self::BLOCK_TORCH, $this->getTorchData(255), 7, 8, 8, $box);
		}

		$worldX = $this->getWorldX(3, 5);
		$worldY = $this->getWorldY(3);
		$worldZ = $this->getWorldZ(3, 5);
		if($box->isInside($worldX, $worldY, $worldZ)){
			$items = [
				new WeighedTreasureItem(340, 20, 1, 3), // book
				new WeighedTreasureItem(339, 20, 2, 7), // paper
			];
			$this->createChest($view, $box, $rng, 3, 3, 5, 1, $items, $rng->nextInt(4) + 1);
		}
		$topChest = false;
		if($this->isTall){
			$worldX = $this->getWorldX(12, 1);
			$worldY = $this->getWorldY(8);
			$worldZ = $this->getWorldZ(12, 1);
			$topChest = $box->isInside($worldX, $worldY, $worldZ);
		}
		if($topChest){
			$items = [
				new WeighedTreasureItem(340, 20, 1, 3), // book
				new WeighedTreasureItem(339, 20, 2, 7), // paper
			];
			$this->createChest($view, $box, $rng, 12, 8, 1, 3, $items, $rng->nextInt(4) + 1);
		}
		return true;
	}
}
