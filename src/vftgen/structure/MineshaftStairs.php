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

class MineshaftStairs extends MineshaftPiece{
	public function __construct(MineshaftData $data, $type = 0, \vftgen\util\Rng $rng = null, BoundingBox $box = null, $orientation = 0){
		parent::__construct($data, $type);
		if($box !== null){
			$this->orientation = $orientation;
			$this->boundingBox = $box;
		}
	}

	public static function findStairs(array $pieces, \vftgen\util\Rng $rng, $x, $y, $z, $direction){
		$box = new BoundingBox($x, $y - 5, $z, $x, $y + 2, $z);
		switch($direction){
			case 0:
				$box->x1 = $x + 2;
				$box->z1 = $z + 8;
				break;
			case 1:
				$box->x0 = $x - 8;
				$box->z1 = $z + 2;
				break;
			case 2:
				$box->x1 = $x + 2;
				$box->z0 = $z - 8;
				break;
			case 3:
				$box->x1 = $x + 8;
				$box->z1 = $z + 2;
				break;
		}
		if(StructurePiece::findCollisionPiece($pieces, $box) !== null){
			return BoundingBox::emptyBox();
		}
		return $box;
	}

	public function postProcess($view, \vftgen\util\Rng $rng, BoundingBox $box){
		if($this->edgesLiquid($view, $box)){
			return false;
		}
		$this->generateBox($view, $box, 0, 5, 0, 2, 7, 1, 0, 0, 0, 0, false);
		$this->generateBox($view, $box, 0, 0, 7, 2, 2, 8, 0, 0, 0, 0, false);
		for($i = 0; $i < 5; ++$i){
			$y0 = 5 - $i - ($i < 4 ? 1 : 0);
			$y1 = 7 - $i;
			$z = $i + 2;
			$this->generateBox($view, $box, 0, $y0, $z, 2, $y1, $z, 0, 0, 0, 0, false);
		}
		return true;
	}

	public function addChildren($start, array &$pieces, \vftgen\util\Rng $rng){
		$type = $this->pieceType;
		$b = $this->boundingBox;
		switch($this->orientation){
			case 0:
				MineshaftPiece::generateAndAddPiece($start, $pieces, $rng, $b->x0, $b->y0, $b->z1 + 1, 0, $type);
				break;
			case 1:
				MineshaftPiece::generateAndAddPiece($start, $pieces, $rng, $b->x0 - 1, $b->y0, $b->z0, 1, $type);
				break;
			case 2:
				MineshaftPiece::generateAndAddPiece($start, $pieces, $rng, $b->x0, $b->y0, $b->z0 - 1, 2, $type);
				break;
			case 3:
				MineshaftPiece::generateAndAddPiece($start, $pieces, $rng, $b->x1 + 1, $b->y0, $b->z0, 3, $type);
				break;
		}
	}
}
