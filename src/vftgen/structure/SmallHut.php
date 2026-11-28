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
 * 原版 SmallHut.cpp / SmallHut.h（带箱子/床的小屋）。
 */
class SmallHut extends VillagePiece{
	/** @var bool */
	public $hasChest = false;
	/** @var int */
	public $hutType = 0;

	public function __construct($startPiece = null, $type = 0, \vftgen\util\Rng $rng = null, BoundingBox $box = null, $orientation = 0){
		if($box === null){
			parent::__construct();
			return;
		}
		parent::__construct($startPiece, $type);
		$this->orientation = $orientation;
		$this->boundingBox = $box;
		$this->hasChest = $rng->nextBoolean();
		$this->hutType = $rng->nextInt(3);
	}

	public static function createPiece($startPiece, array &$pieces, \vftgen\util\Rng $rng, $x, $y, $z, $orientation, $pieceType){
		$box = BoundingBox::orientBox($x, $y, $z, 0, 0, 0, 4, 6, 5, $orientation);
		if(StructurePiece::findCollisionPiece($pieces, $box) !== null){
			return null;
		}
		return new SmallHut($startPiece, $pieceType, $rng, $box, $orientation);
	}

	public function postProcess($view, \vftgen\util\Rng $rng, BoundingBox $box){
		if($this->hPos < 0){
			$height = $this->getAverageGroundHeight($view, $box);
			$this->hPos = $height;
			if($height < 0){
				return true;
			}
			$moveY = $height - $this->boundingBox->y1 + 5;
			$this->boundingBox->y0 += $moveY;
			$this->boundingBox->y1 += $moveY;
		}

		$cobble = VillageBlocks::COBBLESTONE;
		$log = VillageBlocks::LOG;
		$planks = VillageBlocks::PLANKS;
		$air = VillageBlocks::AIR;

		$this->genBox($view, $box, 1, 1, 1, 3, 5, 4, $air, 0, $air, 0, false);
		$this->genBox($view, $box, 0, 0, 0, 3, 0, 4, $cobble, 0, $cobble, 0, false);
		$this->genBox($view, $box, 1, 0, 1, 2, 0, 3, VillageBlocks::DIRT, 0, VillageBlocks::DIRT, 0, false);
		if($this->hasChest){
			$this->genBox($view, $box, 1, 4, 1, 2, 4, 3, $log, 0, $log, 0, false);
		}else{
			$this->genBox($view, $box, 1, 5, 1, 2, 5, 3, $log, 0, $log, 0, false);
		}

		$this->placeBlock($view, $log, 0, 1, 4, 0, $box);
		$this->placeBlock($view, $log, 0, 2, 4, 0, $box);
		$this->placeBlock($view, $log, 0, 1, 4, 4, $box);
		$this->placeBlock($view, $log, 0, 2, 4, 4, $box);
		$this->placeBlock($view, $log, 0, 0, 4, 1, $box);
		$this->placeBlock($view, $log, 0, 0, 4, 2, $box);
		$this->placeBlock($view, $log, 0, 0, 4, 3, $box);
		$this->placeBlock($view, $log, 0, 3, 4, 1, $box);
		$this->placeBlock($view, $log, 0, 3, 4, 2, $box);
		$this->placeBlock($view, $log, 0, 3, 4, 3, $box);

		$this->genBox($view, $box, 0, 1, 0, 0, 3, 0, $log, 0, $log, 0, false);
		$this->genBox($view, $box, 3, 1, 0, 3, 3, 0, $log, 0, $log, 0, false);
		$this->genBox($view, $box, 0, 1, 4, 0, 3, 4, $log, 0, $log, 0, false);
		$this->genBox($view, $box, 3, 1, 4, 3, 3, 4, $log, 0, $log, 0, false);
		$this->genBox($view, $box, 0, 1, 1, 0, 3, 3, $planks, 0, $planks, 0, false);
		$this->genBox($view, $box, 3, 1, 1, 3, 3, 3, $planks, 0, $planks, 0, false);
		$this->genBox($view, $box, 1, 1, 0, 2, 3, 0, $planks, 0, $planks, 0, false);
		$this->genBox($view, $box, 1, 1, 4, 2, 3, 4, $planks, 0, $planks, 0, false);

		$this->placeBlock($view, VillageBlocks::GLASS_PANE, 0, 0, 2, 2, $box);
		$this->placeBlock($view, VillageBlocks::GLASS_PANE, 0, 3, 2, 2, $box);

		if($this->hutType > 0){
			$this->placeBlock($view, VillageBlocks::FENCE, 0, $this->hutType, 1, 3, $box);
			$this->placeBlock($view, VillageBlocks::WOOL_CARPET, 12, $this->hutType, 2, 3, $box);
		}

		$this->placeBlock($view, $air, 0, 1, 1, 0, $box);
		$this->placeBlock($view, $air, 0, 1, 2, 0, $box);

		$doorData = $this->getOrientationData(VillageBlocks::WOODEN_DOOR, 1);
		$this->createDoor($view, $box, $rng, 1, 1, 0, $doorData);

		if($this->getBlock($view, 1, 0, -1, $box) === 0 && $this->getBlock($view, 1, -1, -1, $box) !== 0){
			$this->placeBlock($view, VillageBlocks::STONE_STAIRS,
				$this->getOrientationData(VillageBlocks::STONE_STAIRS, 3), 1, 0, -1, $box);
		}

		for($x = 0; $x !== 5; ++$x){
			for($z = 0; $z !== 4; ++$z){
				$this->generateAirColumnUp($view, $z, 6, $x, $box);
				$this->fillColumnDown($view, $cobble, 0, $z, -1, $x, $box);
			}
		}
		return true;
	}

	public function postProcessMobsAt($view, \vftgen\util\Rng $rng, BoundingBox $box){
		$this->spawnVillagers($view, $box, 1, 1, 2, 1);
	}
}
