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

/** 原版 SHRightTurn：右转弯。 */
class SHRightTurn extends StrongholdPiece{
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
		$box = BoundingBox::orientBox($x, $y, $z, -1, -1, 0, 5, 5, 5, $orientation);
		if(!self::isOkBox($box) || StructurePiece::findCollisionPiece($pieces, $box) !== null){
			return null;
		}
		return new SHRightTurn($depth, $rng, $box, $orientation);
	}

	public function addChildren($start, array &$pieces, \vftgen\util\Rng $rng){
		// 原版 static_cast<unsigned int>(orientation - 2) > 1  <=>  orientation < 2
		if($this->orientation >= 2){
			$this->generateSmallDoorChildRight($start, $pieces, $rng, 1, 1);
		}else{
			$this->generateSmallDoorChildLeft($start, $pieces, $rng, 1, 1);
		}
	}

	public function postProcess($view, \vftgen\util\Rng $rng, BoundingBox $box){
		$this->genSmoothBox($view, $box, 0, 0, 0, 4, 4, 4, false, $rng);
		$this->generateSmallDoor($view, $rng, $box, $this->entryDoor, 1, 1, 0);
		if($this->orientation >= 2){
			$this->genBox($view, $box, 4, 1, 1, 4, 3, 3, 0, 0, 0, 0, false);
		}else{
			$this->genBox($view, $box, 0, 1, 1, 0, 3, 3, 0, 0, 0, 0, false);
		}
		return true;
	}
}
