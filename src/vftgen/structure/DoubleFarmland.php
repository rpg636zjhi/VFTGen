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
 * 原版 DoubleFarmland.cpp / DoubleFarmland.h（双块农田）。
 */
class DoubleFarmland extends VillagePiece{
	/** @var int */
	public $cropA = 0;
	/** @var int */
	public $cropB = 0;
	/** @var int */
	public $cropC = 0;
	/** @var int */
	public $cropD = 0;

	public function __construct($startPiece = null, $type = 0, \vftgen\util\Rng $rng = null, BoundingBox $box = null, $orientation = 0){
		if($box === null || $startPiece === null){
			parent::__construct();
			return;
		}
		parent::__construct($startPiece, $type);
		$this->cropA = Farmland::selectCrops($rng, $startPiece);
		$this->cropB = Farmland::selectCrops($rng, $startPiece);
		$this->cropC = Farmland::selectCrops($rng, $startPiece);
		$this->cropD = Farmland::selectCrops($rng, $startPiece);
		$this->orientation = $orientation;
		$this->boundingBox = $box;
	}

	public static function createPiece($startPiece, array &$pieces, \vftgen\util\Rng $rng, $x, $y, $z, $orientation, $pieceType){
		$box = BoundingBox::orientBox($x, $y, $z, 0, 0, 0, 13, 4, 9, $orientation);
		if(StructurePiece::findCollisionPiece($pieces, $box) !== null){
			return null;
		}
		return new DoubleFarmland($startPiece, $pieceType, $rng, $box, $orientation);
	}

	public function postProcess($view, \vftgen\util\Rng $rng, BoundingBox $box){
		if($this->hPos < 0){
			$height = $this->getAverageGroundHeight($view, $box);
			$this->hPos = $height;
			if($height < 0){
				return true;
			}
			$offset = $height - $this->boundingBox->y1 + 3;
			$this->boundingBox->y0 += $offset;
			$this->boundingBox->y1 += $offset;
		}

		$air = VillageBlocks::AIR;
		$log = VillageBlocks::LOG;
		$farmland = VillageBlocks::FARMLAND;
		$water = VillageBlocks::STILL_WATER;

		$this->genBox($view, $box, 0, 1, 0, 12, 4, 8, $air, 0, $air, 0, false);
		$this->genBox($view, $box, 1, 0, 1, 2, 0, 7, $farmland, 0, $farmland, 0, false);
		$this->genBox($view, $box, 4, 0, 1, 5, 0, 7, $farmland, 0, $farmland, 0, false);
		$this->genBox($view, $box, 7, 0, 1, 8, 0, 7, $farmland, 0, $farmland, 0, false);
		$this->genBox($view, $box, 10, 0, 1, 11, 0, 7, $farmland, 0, $farmland, 0, false);
		$this->genBox($view, $box, 0, 0, 0, 0, 0, 8, $log, 0, $log, 0, false);
		$this->genBox($view, $box, 6, 0, 0, 6, 0, 8, $log, 0, $log, 0, false);
		$this->genBox($view, $box, 12, 0, 0, 12, 0, 8, $log, 0, $log, 0, false);
		$this->genBox($view, $box, 1, 0, 0, 11, 0, 0, $log, 0, $log, 0, false);
		$this->genBox($view, $box, 1, 0, 8, 11, 0, 8, $log, 0, $log, 0, false);
		$this->genBox($view, $box, 3, 0, 1, 3, 0, 7, $water, 0, $water, 0, false);
		$this->genBox($view, $box, 9, 0, 1, 9, 0, 7, $water, 0, $water, 0, false);

		for($z = 1; $z !== 8; ++$z){
			$this->placeBlock($view, $this->cropA, MathUtil::nextInt($rng, 2, 7), 1, 1, $z, $box);
			$this->placeBlock($view, $this->cropA, MathUtil::nextInt($rng, 2, 7), 2, 1, $z, $box);
			$this->placeBlock($view, $this->cropB, MathUtil::nextInt($rng, 2, 7), 4, 1, $z, $box);
			$this->placeBlock($view, $this->cropB, MathUtil::nextInt($rng, 2, 7), 5, 1, $z, $box);
			$this->placeBlock($view, $this->cropC, MathUtil::nextInt($rng, 2, 7), 7, 1, $z, $box);
			$this->placeBlock($view, $this->cropC, MathUtil::nextInt($rng, 2, 7), 8, 1, $z, $box);
			$this->placeBlock($view, $this->cropD, MathUtil::nextInt($rng, 2, 7), 10, 1, $z, $box);
			$this->placeBlock($view, $this->cropD, MathUtil::nextInt($rng, 2, 7), 11, 1, $z, $box);
		}

		for($z = 0; $z !== 9; ++$z){
			for($x = 0; $x !== 13; ++$x){
				$this->generateAirColumnUp($view, $x, 4, $z, $box);
				$this->fillColumnDown($view, VillageBlocks::DIRT, 0, $x, -1, $z, $box);
			}
		}
		return true;
	}
}
