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
 * 原版 Farmland.cpp / Farmland.h（单块农田）。
 */
class Farmland extends VillagePiece{
	/** @var int 作物 A 的方块 id */
	public $cropA = 0;
	/** @var int 作物 \vftgen\util\B 的方块 id */
	public $cropB = 0;

	public function __construct($startPiece = null, $type = 0, \vftgen\util\Rng $rng = null, BoundingBox $box = null, $orientation = 0){
		if($box === null || $startPiece === null){
			parent::__construct();
			return;
		}
		parent::__construct($startPiece, $type);
		$this->cropA = self::selectCrops($rng, $startPiece);
		$this->cropB = self::selectCrops($rng, $startPiece);
		$this->orientation = $orientation;
		$this->boundingBox = $box;
	}

	/** 原版 Farmland::selectCrops：按村庄中心位置决定小麦/马铃薯/甜菜/胡萝卜 */
	public static function selectCrops(\vftgen\util\Rng $rng, $start){
		$roll = $rng->nextInt(3);
		if($roll !== 1){
			return VillageBlocks::WHEAT;
		}
		$center = $start->getLocatorPosition();
		$k = (((8976890 * $center[0] + 981131 * $center[1] + $center[2]) & 0xFFFFFFFF) >> 3) % 3;
		switch($k){
			case 0:
				return VillageBlocks::POTATO;
			case 1:
				return VillageBlocks::BEETROOT;
			default:
				return VillageBlocks::CARROT;
		}
	}

	public static function createPiece($startPiece, array &$pieces, \vftgen\util\Rng $rng, $x, $y, $z, $orientation, $pieceType){
		$box = BoundingBox::orientBox($x, $y, $z, 0, 0, 0, 7, 4, 9, $orientation);
		if(StructurePiece::findCollisionPiece($pieces, $box) !== null){
			return null;
		}
		return new Farmland($startPiece, $pieceType, $rng, $box, $orientation);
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

		$air = VillageBlocks::AIR;
		$log = VillageBlocks::LOG;
		$farmland = VillageBlocks::FARMLAND;
		$water = VillageBlocks::STILL_WATER;

		$this->genBox($view, $box, 0, 1, 0, 6, 4, 8, $air, 0, $air, 0, false);
		$this->genBox($view, $box, 1, 0, 1, 2, 0, 7, $farmland, 0, $farmland, 0, false);
		$this->genBox($view, $box, 4, 0, 1, 5, 0, 7, $farmland, 0, $farmland, 0, false);
		$this->genBox($view, $box, 0, 0, 0, 0, 0, 8, $log, 0, $log, 0, false);
		$this->genBox($view, $box, 6, 0, 0, 6, 0, 8, $log, 0, $log, 0, false);
		$this->genBox($view, $box, 1, 0, 0, 5, 0, 0, $log, 0, $log, 0, false);
		$this->genBox($view, $box, 1, 0, 8, 5, 0, 8, $log, 0, $log, 0, false);
		$this->genBox($view, $box, 3, 0, 1, 3, 0, 7, $water, 0, $water, 0, false);

		for($z = 1; $z !== 8; ++$z){
			$this->placeBlock($view, $this->cropA, MathUtil::nextInt($rng, 2, 7), 1, 1, $z, $box);
			$this->placeBlock($view, $this->cropA, MathUtil::nextInt($rng, 2, 7), 2, 1, $z, $box);
			$this->placeBlock($view, $this->cropB, MathUtil::nextInt($rng, 2, 7), 4, 1, $z, $box);
			$this->placeBlock($view, $this->cropB, MathUtil::nextInt($rng, 2, 7), 5, 1, $z, $box);
		}

		for($z = 0; $z !== 9; ++$z){
			for($x = 0; $x !== 7; ++$x){
				$this->generateAirColumnUp($view, $x, 4, $z, $box);
				$this->fillColumnDown($view, VillageBlocks::DIRT, 0, $x, -1, $z, $box);
			}
		}
		return true;
	}
}
