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

/** 原版 SHFillerCorridor：补空走廊。 */
class SHFillerCorridor extends StrongholdPiece{
	public $steps = 0;

	public function __construct($depth = 0, \vftgen\util\Rng $rng = null, BoundingBox $box = null, $orientation = 0){
		parent::__construct($depth);
		if($rng === null || $box === null){
			return;
		}
		$this->orientation = $orientation;
		$this->entryDoor = $this->randomSmallDoor($rng);
		$this->boundingBox = $box;
		// 原版 (orientation & ~2) == 0 <=> orientation 为 0 或 2
		$this->steps = ($orientation === 0 || $orientation === 2) ? $box->getZSpan() : $box->getXSpan();
	}

	/** 原版 findPieceBox */
	public static function findPieceBox(array $pieces, \vftgen\util\Rng $rng, $x, $y, $z, $direction){
		$box = BoundingBox::orientBox($x, $y, $z, -1, -1, 0, 5, 5, 4, $direction);
		$collision = StructurePiece::findCollisionPiece($pieces, $box);
		if($collision !== null && $collision->boundingBox->y0 === $box->y0){
			$other = $collision->boundingBox;
			$depth = 3;
			while($depth > 0){
				$box = BoundingBox::orientBox($x, $y, $z, -1, -1, 0, 5, 5, $depth - 1, $direction);
				if(!$other->intersects($box)){
					break;
				}
				--$depth;
			}
			if($depth > 0){
				return BoundingBox::orientBox($x, $y, $z, -1, -1, 0, 5, 5, $depth, $direction);
			}
		}
		return BoundingBox::emptyBox();
	}

	public function addChildren($start, array &$pieces, \vftgen\util\Rng $rng){
	}

	public function postProcess($view, \vftgen\util\Rng $rng, BoundingBox $box){
		for($z = 0; $z < $this->steps; ++$z){
			$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, 0, 0, $z, $box);
			$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, 1, 0, $z, $box);
			$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, 2, 0, $z, $box);
			$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, 3, 0, $z, $box);
			$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, 4, 0, $z, $box);
			for($y = 1; $y < 4; ++$y){
				$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, 0, $y, $z, $box);
				$this->placeBlock($view, 0, 0, 1, $y, $z, $box);
				$this->placeBlock($view, 0, 0, 2, $y, $z, $box);
				$this->placeBlock($view, 0, 0, 3, $y, $z, $box);
				$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, 4, $y, $z, $box);
			}
			$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, 0, 4, $z, $box);
			$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, 1, 4, $z, $box);
			$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, 2, 4, $z, $box);
			$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, 3, 4, $z, $box);
			$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, 4, 4, $z, $box);
		}
		return true;
	}
}
