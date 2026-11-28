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

class MineshaftCrossing extends MineshaftPiece{
	public $direction;
	public $isTwoWay;

	public function __construct(MineshaftData $data, $type = 0, \vftgen\util\Rng $rng = null, BoundingBox $box = null, $orientation = 0){
		parent::__construct($data, $type);
		$this->orientation = 255;
		if($box !== null){
			$this->boundingBox = $box;
			$this->direction = $orientation;
			$this->isTwoWay = $box->getYSpan() > 3;
		}
	}

	public static function findCrossing(array $pieces, \vftgen\util\Rng $rng, $x, $y, $z, $dir){
		$box = new BoundingBox($x, $y, $z, $x, $y + 2, $z);
		if($rng->nextInt(4) === 0){
			$box->y1 += 4;
		}
		switch($dir){
			case 2:
				$box->x0 = $x - 1;
				$box->x1 = $x + 3;
				$box->z0 = $z - 4;
				break;
			case 0:
				$box->x0 = $x - 1;
				$box->x1 = $x + 3;
				$box->z1 = $z + 4;
				break;
			case 1:
				$box->x0 = $x - 4;
				$box->z0 = $z - 1;
				$box->z1 = $z + 3;
				break;
			case 3:
				$box->x1 = $x + 4;
				$box->z0 = $z - 1;
				$box->z1 = $z + 3;
				break;
		}
		if(StructurePiece::findCollisionPiece($pieces, $box) !== null){
			return BoundingBox::emptyBox();
		}
		return $box;
	}

	private function placeSupportPillar($view, BoundingBox $box, $x, $y0, $z, $y1){
		if($this->getBlock($view, $x, $y1 + 1, $z, $box) === 0){
			return;
		}
		$this->generateBox($view, $box, $x, $y0, $z, $x, $y1, $z, 5, $this->data->plankData, 0, 0, false);
	}

	public function postProcess($view, \vftgen\util\Rng $rng, BoundingBox $box){
		if($this->edgesLiquid($view, $box)){
			return false;
		}
		$b = $this->boundingBox;
		if($this->isTwoWay){
			$this->generateBox($view, $box, $b->x0 + 1, $b->y0, $b->z0, $b->x1 - 1, $b->y0 + 2, $b->z1, 0, 0, 0, 0, false);
			$this->generateBox($view, $box, $b->x0, $b->y0, $b->z0 + 1, $b->x1, $b->y0 + 2, $b->z1 - 1, 0, 0, 0, 0, false);
			$this->generateBox($view, $box, $b->x0 + 1, $b->y1 - 2, $b->z0, $b->x1 - 1, $b->y1, $b->z1, 0, 0, 0, 0, false);
			$this->generateBox($view, $box, $b->x0, $b->y1 - 2, $b->z0 + 1, $b->x1, $b->y1, $b->z1 - 1, 0, 0, 0, 0, false);
			$this->generateBox($view, $box, $b->x0 + 1, $b->y0 + 3, $b->z0 + 1, $b->x1 - 1, $b->y0 + 3, $b->z1 - 1, 0, 0, 0, 0, false);
		}else{
			$this->generateBox($view, $box, $b->x0 + 1, $b->y0, $b->z0, $b->x1 - 1, $b->y1, $b->z1, 0, 0, 0, 0, false);
			$this->generateBox($view, $box, $b->x0, $b->y0, $b->z0 + 1, $b->x1, $b->y1, $b->z1 - 1, 0, 0, 0, 0, false);
		}
		$this->placeSupportPillar($view, $box, $b->x0 + 1, $b->y0, $b->z0 + 1, $b->y1);
		$this->placeSupportPillar($view, $box, $b->x0 + 1, $b->y0, $b->z1 - 1, $b->y1);
		$this->placeSupportPillar($view, $box, $b->x1 - 1, $b->y0, $b->z0 + 1, $b->y1);
		$this->placeSupportPillar($view, $box, $b->x1 - 1, $b->y0, $b->z1 - 1, $b->y1);
		for($x = $b->x0; $x <= $b->x1; ++$x){
			for($z = $b->z0; $z <= $b->z1; ++$z){
				if($this->isAir($view, $x, $b->y0 - 1, $z, $box)){
					$this->placeBlock($view, 5, $this->data->plankData, $x, $b->y0 - 1, $z, $box);
				}
			}
		}
		return true;
	}

	public function addChildren($start, array &$pieces, \vftgen\util\Rng $rng){
		$type = $this->pieceType;
		$b = $this->boundingBox;
		switch($this->direction){
			case 0:
				MineshaftPiece::generateAndAddPiece($start, $pieces, $rng, $b->x0 + 1, $b->y0, $b->z1 + 1, 0, $type);
				MineshaftPiece::generateAndAddPiece($start, $pieces, $rng, $b->x0 - 1, $b->y0, $b->z0 + 1, 1, $type);
				MineshaftPiece::generateAndAddPiece($start, $pieces, $rng, $b->x1 + 1, $b->y0, $b->z0 + 1, 3, $type);
				break;
			case 1:
				MineshaftPiece::generateAndAddPiece($start, $pieces, $rng, $b->x0 + 1, $b->y0, $b->z0 - 1, 2, $type);
				MineshaftPiece::generateAndAddPiece($start, $pieces, $rng, $b->x0 + 1, $b->y0, $b->z1 + 1, 0, $type);
				MineshaftPiece::generateAndAddPiece($start, $pieces, $rng, $b->x0 - 1, $b->y0, $b->z0 + 1, 1, $type);
				break;
			case 2:
				MineshaftPiece::generateAndAddPiece($start, $pieces, $rng, $b->x0 + 1, $b->y0, $b->z0 - 1, 2, $type);
				MineshaftPiece::generateAndAddPiece($start, $pieces, $rng, $b->x0 - 1, $b->y0, $b->z0 + 1, 1, $type);
				MineshaftPiece::generateAndAddPiece($start, $pieces, $rng, $b->x1 + 1, $b->y0, $b->z0 + 1, 3, $type);
				break;
			case 3:
				MineshaftPiece::generateAndAddPiece($start, $pieces, $rng, $b->x0 + 1, $b->y0, $b->z0 - 1, 2, $type);
				MineshaftPiece::generateAndAddPiece($start, $pieces, $rng, $b->x0 + 1, $b->y0, $b->z1 + 1, 0, $type);
				MineshaftPiece::generateAndAddPiece($start, $pieces, $rng, $b->x1 + 1, $b->y0, $b->z0 + 1, 3, $type);
				break;
		}
		if($this->isTwoWay){
			if($rng->nextBoolean()){
				MineshaftPiece::generateAndAddPiece($start, $pieces, $rng, $b->x0 + 1, $b->y0 + 4, $b->z0 - 1, 2, $type);
			}
			if($rng->nextBoolean()){
				MineshaftPiece::generateAndAddPiece($start, $pieces, $rng, $b->x0 - 1, $b->y0 + 4, $b->z0 + 1, 1, $type);
			}
			if($rng->nextBoolean()){
				MineshaftPiece::generateAndAddPiece($start, $pieces, $rng, $b->x1 + 1, $b->y0 + 4, $b->z0 + 1, 3, $type);
			}
			if($rng->nextBoolean()){
				MineshaftPiece::generateAndAddPiece($start, $pieces, $rng, $b->x0 + 1, $b->y0 + 4, $b->z1 + 1, 0, $type);
			}
		}
	}
}
