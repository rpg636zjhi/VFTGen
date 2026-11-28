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

/** 原版 SHPrisonHall：监狱大厅（铁栏）。 */
class SHPrisonHall extends StrongholdPiece{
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
		$box = BoundingBox::orientBox($x, $y, $z, -1, -1, 0, 9, 5, 11, $orientation);
		if(!self::isOkBox($box) || StructurePiece::findCollisionPiece($pieces, $box) !== null){
			return null;
		}
		return new SHPrisonHall($depth, $rng, $box, $orientation);
	}

	public function addChildren($start, array &$pieces, \vftgen\util\Rng $rng){
		$this->generateSmallDoorChildForward($start, $pieces, $rng, 1, 1);
	}

	public function postProcess($view, \vftgen\util\Rng $rng, BoundingBox $box){
		$this->genSmoothBox($view, $box, 0, 0, 0, 8, 4, 10, false, $rng);
		$this->generateSmallDoor($view, $rng, $box, $this->entryDoor, 1, 1, 0);
		$this->genBox($view, $box, 1, 1, 10, 3, 3, 10, 0, 0, 0, 0, false);
		$this->genSmoothBox($view, $box, 4, 1, 1, 4, 3, 1, false, $rng);
		$this->genSmoothBox($view, $box, 4, 1, 3, 4, 3, 3, false, $rng);
		$this->genSmoothBox($view, $box, 4, 1, 7, 4, 3, 7, false, $rng);
		$this->genSmoothBox($view, $box, 4, 1, 9, 4, 3, 9, false, $rng);
		$this->genBox($view, $box, 4, 1, 4, 4, 3, 6, self::BLOCK_IRON_BARS, 0, self::BLOCK_IRON_BARS, 0, false);
		$this->genBox($view, $box, 5, 1, 5, 7, 3, 5, self::BLOCK_IRON_BARS, 0, self::BLOCK_IRON_BARS, 0, false);
		$this->placeBlock($view, self::BLOCK_IRON_BARS, 0, 4, 3, 2, $box);
		$this->placeBlock($view, self::BLOCK_IRON_BARS, 0, 4, 3, 8, $box);
		return true;
	}
}
