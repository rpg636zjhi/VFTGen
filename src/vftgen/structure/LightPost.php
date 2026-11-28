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
 * 原版 LightPost.cpp / LightPost.h（村口路灯）。
 */
class LightPost extends VillagePiece{
	public function __construct($startPiece = null, $type = 0, \vftgen\util\Rng $rng = null, BoundingBox $box = null, $orientation = 0){
		if($box === null){
			parent::__construct();
			return;
		}
		parent::__construct($startPiece, $type);
		$this->orientation = $orientation;
		$this->boundingBox = $box;
	}

	public static function findPieceBox($startPiece, array &$pieces, \vftgen\util\Rng $rng, $x, $y, $z, $orientation){
		$box = BoundingBox::orientBox($x, $y, $z, 0, 0, 0, 3, 4, 2, $orientation);
		if(StructurePiece::findCollisionPiece($pieces, $box) !== null){
			return BoundingBox::emptyBox();
		}
		return $box;
	}

	public function postProcess($view, \vftgen\util\Rng $rng, BoundingBox $box){
		if($this->hPos < 0){
			$height = $this->getAverageGroundHeight($view, $box);
			$this->hPos = $height;
			if($height < 0){
				return true;
			}
			$moveY = $height - $this->boundingBox->y1 + 3;
			$this->boundingBox->y0 += $moveY;
			$this->boundingBox->y1 += $moveY;
		}

		$this->genBox($view, $box, 0, 0, 0, 2, 3, 1,
			VillageBlocks::AIR, 0, VillageBlocks::AIR, 0, false);
		$this->placeBlock($view, VillageBlocks::FENCE, 0, 1, 0, 0, $box);
		$this->placeBlock($view, VillageBlocks::FENCE, 0, 1, 1, 0, $box);
		$this->placeBlock($view, VillageBlocks::FENCE, 0, 1, 2, 0, $box);
		$this->placeBlock($view, VillageBlocks::WOOL, 15, 1, 3, 0, $box);
		$this->placeBlock($view, VillageBlocks::TORCH, $this->getTorchData(3), 0, 3, 0, $box);
		$this->placeBlock($view, VillageBlocks::TORCH, $this->getTorchData(0), 1, 3, 1, $box);
		$this->placeBlock($view, VillageBlocks::TORCH, $this->getTorchData(1), 2, 3, 0, $box);
		$this->placeBlock($view, VillageBlocks::TORCH, $this->getTorchData(2), 1, 3, -1, $box);
		return true;
	}
}
