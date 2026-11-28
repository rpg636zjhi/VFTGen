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

/** 原版 SHStraight：要塞直走廊。 */
class SHStraight extends StrongholdPiece{
	public $leftChild = false;
	public $rightChild = false;

	public function __construct($depth = 0, \vftgen\util\Rng $rng = null, BoundingBox $box = null, $orientation = 0){
		parent::__construct($depth);
		if($rng === null || $box === null){
			return;
		}
		$this->orientation = $orientation;
		$this->entryDoor = $this->randomSmallDoor($rng);
		$this->boundingBox = $box;
		$this->leftChild = $rng->nextInt(2) === 0;
		$this->rightChild = $rng->nextInt(2) === 0;
	}

	public static function createPiece(array &$pieces, \vftgen\util\Rng $rng, $x, $y, $z, $orientation, $depth){
		$box = BoundingBox::orientBox($x, $y, $z, -1, -1, 0, 5, 5, 7, $orientation);
		if(!self::isOkBox($box) || StructurePiece::findCollisionPiece($pieces, $box) !== null){
			return null;
		}
		return new SHStraight($depth, $rng, $box, $orientation);
	}

	public function addChildren($start, array &$pieces, \vftgen\util\Rng $rng){
		$this->generateSmallDoorChildForward($start, $pieces, $rng, 1, 1);
		if($this->leftChild){
			$this->generateSmallDoorChildLeft($start, $pieces, $rng, 1, 2);
		}
		if($this->rightChild){
			$this->generateSmallDoorChildRight($start, $pieces, $rng, 1, 2);
		}
	}

	public function postProcess($view, \vftgen\util\Rng $rng, BoundingBox $box){
		$this->genSmoothBox($view, $box, 0, 0, 0, 4, 4, 6, false, $rng);
		$this->generateSmallDoor($view, $rng, $box, $this->entryDoor, 1, 1, 0);
		$this->generateSmallDoor($view, $rng, $box, self::DOOR_OPENING, 1, 1, 6);
		$this->maybeGenBlock($view, $box, $rng, 0.1, 1, 2, 1, self::BLOCK_TORCH, $this->getTorchData(1));
		$this->maybeGenBlock($view, $box, $rng, 0.1, 3, 2, 1, self::BLOCK_TORCH, $this->getTorchData(3));
		$this->maybeGenBlock($view, $box, $rng, 0.1, 1, 2, 5, self::BLOCK_TORCH, $this->getTorchData(1));
		$this->maybeGenBlock($view, $box, $rng, 0.1, 3, 2, 5, self::BLOCK_TORCH, $this->getTorchData(3));
		if($this->leftChild){
			$this->genBox($view, $box, 0, 1, 2, 0, 3, 4, 0, 0, 0, 0, false);
		}
		if($this->rightChild){
			$this->genBox($view, $box, 4, 1, 2, 4, 3, 4, 0, 0, 0, 0, false);
		}
		return true;
	}
}
