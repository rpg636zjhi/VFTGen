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

/** 原版 SHFiveCrossing：十字路口（含上下层）。 */
class SHFiveCrossing extends StrongholdPiece{
	public $leftHigh = false;
	public $leftLow = false;
	public $rightHigh = false;
	public $rightLow = false;

	public function __construct($depth = 0, \vftgen\util\Rng $rng = null, BoundingBox $box = null, $orientation = 0){
		parent::__construct($depth);
		if($rng === null || $box === null){
			return;
		}
		$this->orientation = $orientation;
		$this->entryDoor = $this->randomSmallDoor($rng);
		$this->boundingBox = $box;
		$this->leftLow = $rng->nextBoolean();
		$this->leftHigh = $rng->nextBoolean();
		$this->rightLow = $rng->nextBoolean();
		$this->rightHigh = $rng->nextInt(3) > 0;
	}

	public static function createPiece(array &$pieces, \vftgen\util\Rng $rng, $x, $y, $z, $orientation, $depth){
		$box = BoundingBox::orientBox($x, $y, $z, -4, -3, 0, 10, 9, 11, $orientation);
		if(!self::isOkBox($box) || StructurePiece::findCollisionPiece($pieces, $box) !== null){
			return null;
		}
		return new SHFiveCrossing($depth, $rng, $box, $orientation);
	}

	public function addChildren($start, array &$pieces, \vftgen\util\Rng $rng){
		$a = 3;
		$b = 5;
		if($this->orientation === 1 || $this->orientation === 2){
			$a = 5;
			$b = 3;
		}
		$this->generateSmallDoorChildForward($start, $pieces, $rng, 5, 1);
		if($this->leftLow){
			$this->generateSmallDoorChildLeft($start, $pieces, $rng, $a, 1);
		}
		if($this->leftHigh){
			$this->generateSmallDoorChildLeft($start, $pieces, $rng, $b, 7);
		}
		if($this->rightLow){
			$this->generateSmallDoorChildRight($start, $pieces, $rng, $a, 1);
		}
		if($this->rightHigh){
			$this->generateSmallDoorChildRight($start, $pieces, $rng, $b, 7);
		}
	}

	public function postProcess($view, \vftgen\util\Rng $rng, BoundingBox $box){
		$this->genSmoothBox($view, $box, 0, 0, 0, 9, 8, 10, false, $rng);
		$this->generateSmallDoor($view, $rng, $box, $this->entryDoor, 4, 3, 0);
		if($this->leftLow){
			$this->genBox($view, $box, 0, 3, 1, 0, 5, 3, 0, 0, 0, 0, false);
		}
		if($this->rightLow){
			$this->genBox($view, $box, 9, 3, 1, 9, 5, 3, 0, 0, 0, 0, false);
		}
		if($this->leftHigh){
			$this->genBox($view, $box, 0, 5, 7, 0, 7, 9, 0, 0, 0, 0, false);
		}
		if($this->rightHigh){
			$this->genBox($view, $box, 9, 5, 7, 9, 7, 9, 0, 0, 0, 0, false);
		}
		$this->genBox($view, $box, 5, 1, 10, 7, 3, 10, 0, 0, 0, 0, false);
		$this->genSmoothBox($view, $box, 1, 2, 1, 8, 2, 6, false, $rng);
		$this->genSmoothBox($view, $box, 4, 1, 5, 4, 4, 9, false, $rng);
		$this->genSmoothBox($view, $box, 8, 1, 5, 8, 4, 9, false, $rng);
		$this->genSmoothBox($view, $box, 1, 4, 7, 3, 4, 9, false, $rng);
		$this->genSmoothBox($view, $box, 1, 3, 5, 3, 3, 6, false, $rng);
		$this->genBox($view, $box, 1, 3, 4, 3, 3, 4, self::BLOCK_STONE_SLAB, 5, 0, 0, false);
		$this->genBox($view, $box, 1, 4, 6, 3, 4, 6, self::BLOCK_STONE_SLAB, 5, 0, 0, false);
		$this->genSmoothBox($view, $box, 5, 1, 7, 7, 1, 8, false, $rng);
		$this->genBox($view, $box, 5, 1, 9, 7, 1, 9, self::BLOCK_STONE_SLAB, 5, 0, 0, false);
		$this->genBox($view, $box, 5, 2, 7, 7, 2, 7, self::BLOCK_STONE_SLAB, 5, 0, 0, false);
		$this->genBox($view, $box, 4, 5, 7, 4, 5, 9, self::BLOCK_STONE_SLAB, 5, 0, 0, false);
		$this->genBox($view, $box, 8, 5, 7, 8, 5, 9, self::BLOCK_STONE_SLAB, 5, 0, 0, false);
		$this->genBox($view, $box, 5, 5, 7, 7, 5, 9, self::BLOCK_DOUBLE_STONE_SLAB, 0, 0, 0, false);
		$this->placeBlock($view, self::BLOCK_TORCH, $this->getTorchData(2), 6, 5, 6, $box);
		return true;
	}
}
