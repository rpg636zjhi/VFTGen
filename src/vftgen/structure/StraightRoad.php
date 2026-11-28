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

/**
 * 原版 StraightRoad.cpp / StraightRoad.h。
 */
class StraightRoad extends VillagePiece{
	/** @var int */
	public $length = 0;

	public function __construct($startPiece = null, $type = 0, \vftgen\util\Rng $rng = null, BoundingBox $box = null, $orientation = 0){
		if($box === null){
			parent::__construct();
			return;
		}
		parent::__construct($startPiece, $type);
		$this->orientation = $orientation;
		$this->boundingBox = $box;
		$this->length = max($box->getXSpan(), $box->getZSpan());
	}

	private static function largerSpan(StructurePiece $piece){
		$zSpan = $piece->boundingBox->z1 - $piece->boundingBox->z0 + 1;
		$xSpan = $piece->boundingBox->x1 - $piece->boundingBox->x0 + 1;
		return $zSpan >= $xSpan ? $zSpan : $xSpan;
	}

	public function postProcess($view, \vftgen\util\Rng $rng, BoundingBox $box){
		$path = $this->biomeBlock(VillageBlocks::GRASS_PATH, 0);
		$planks = $this->biomeBlock(VillageBlocks::PLANKS, 0);
		$bb = $this->boundingBox;
		for($x = $bb->x0; $x <= $bb->x1; ++$x){
			for($z = $bb->z0; $z <= $bb->z1; ++$z){
				if($box->isInside($x, 64, $z)){
					$y = $view->getTopSolidBlock($x, $z, true) - 1;
					$id = $view->getBlockId($x, $y, $z);
					if($id === VillageBlocks::FLOWING_WATER || $id === VillageBlocks::STILL_WATER
						|| $id === 10 || $id === VillageBlocks::FLOWING_LAVA){
						$view->setBlock($x, $y, $z, $planks[0], 4);
					}else{
						$view->setBlock($x, $y, $z, $path[0], 4);
					}
				}
			}
		}
		return true;
	}

	public static function findPieceBox($startPiece, array &$pieces, \vftgen\util\Rng $rng, $x, $y, $z, $orientation){
		$roadLength = 7 * MathUtil::nextInt($rng, 3, 5);
		for(; $roadLength > 6; $roadLength -= 7){
			$box = BoundingBox::orientBox($x, $y, $z, 0, 0, 0, 3, 3, $roadLength, $orientation);
			if(StructurePiece::findCollisionPiece($pieces, $box) === null){
				return $box;
			}
		}
		return BoundingBox::emptyBox();
	}

	public function addChildren($start, array &$pieces, \vftgen\util\Rng $rng){
		$startPiece = $start;
		$hasHouse = false;

		for($offset = $rng->nextInt(5); $offset < $this->length - 8; $offset += $rng->nextInt(5) + 2){
			$house = $this->generateHouseNorthernLeft($startPiece, $pieces, $rng, 0, $offset);
			if($house !== null){
				$hasHouse = true;
				$offset += self::largerSpan($house);
			}
		}
		for($offset = $rng->nextInt(5); $offset < $this->length - 8; $offset += $rng->nextInt(5) + 2){
			$house = $this->generateHouseNorthernRight($startPiece, $pieces, $rng, 0, $offset);
			if($house !== null){
				$hasHouse = true;
				$offset += self::largerSpan($house);
			}
		}

		if(!$hasHouse){
			return;
		}

		$bb = $this->boundingBox;
		if($rng->nextInt(3) !== 0){
			switch($this->orientation){
				case 0:
					$this->generateAndAddRoadPiece($startPiece, $pieces, $rng, $bb->x0 - 1, $bb->y0, $bb->z1 - 2, 1, $this->pieceType);
					break;
				case 1:
					$this->generateAndAddRoadPiece($startPiece, $pieces, $rng, $bb->x0, $bb->y0, $bb->z0 - 1, 2, $this->pieceType);
					break;
				case 2:
					$this->generateAndAddRoadPiece($startPiece, $pieces, $rng, $bb->x0 - 1, $bb->y0, $bb->z0, 1, $this->pieceType);
					break;
				case 3:
					$this->generateAndAddRoadPiece($startPiece, $pieces, $rng, $bb->x1 - 2, $bb->y0, $bb->z0 - 1, 2, $this->pieceType);
					break;
			}
		}
		if($rng->nextInt(3) !== 0){
			switch($this->orientation){
				case 0:
					$this->generateAndAddRoadPiece($startPiece, $pieces, $rng, $bb->x1 + 1, $bb->y0, $bb->z1 - 2, 3, $this->pieceType);
					break;
				case 1:
					$this->generateAndAddRoadPiece($startPiece, $pieces, $rng, $bb->x0, $bb->y0, $bb->z1 + 1, 0, $this->pieceType);
					break;
				case 2:
					$this->generateAndAddRoadPiece($startPiece, $pieces, $rng, $bb->x1 + 1, $bb->y0, $bb->z0, 3, $this->pieceType);
					break;
				case 3:
					$this->generateAndAddRoadPiece($startPiece, $pieces, $rng, $bb->x1 - 2, $bb->y0, $bb->z1 + 1, 0, $this->pieceType);
					break;
			}
		}
	}
}
