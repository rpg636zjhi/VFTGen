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
 * 原版 PigHouse.cpp / PigHouse.h（带猪圈的两进房）。
 */
class PigHouse extends VillagePiece{
	public function __construct($startPiece = null, $type = 0, \vftgen\util\Rng $rng = null, BoundingBox $box = null, $orientation = 0){
		if($box === null){
			parent::__construct();
			return;
		}
		parent::__construct($startPiece, $type);
		$this->orientation = $orientation;
		$this->boundingBox = $box;
	}

	public function getVillagerProfession($villagerIndex = 0){
		return $villagerIndex === 0 ? 4 : 0;
	}

	public static function createPiece($startPiece, array &$pieces, \vftgen\util\Rng $rng, $x, $y, $z, $orientation, $pieceType){
		$box = BoundingBox::orientBox($x, $y, $z, 0, 0, 0, 9, 7, 11, $orientation);
		if(StructurePiece::findCollisionPiece($pieces, $box) !== null){
			return null;
		}
		return new PigHouse($startPiece, $pieceType, $rng, $box, $orientation);
	}

	public function postProcess($view, \vftgen\util\Rng $rng, BoundingBox $box){
		if($this->hPos < 0){
			$height = $this->getAverageGroundHeight($view, $box);
			$this->hPos = $height;
			if($height < 0){
				return true;
			}
			$moveY = $height - $this->boundingBox->y1 + 6;
			$this->boundingBox->y0 += $moveY;
			$this->boundingBox->y1 += $moveY;
		}

		$cobble = VillageBlocks::COBBLESTONE;
		$planks = VillageBlocks::PLANKS;
		$fence = VillageBlocks::FENCE;
		$glass = VillageBlocks::GLASS_PANE;
		$air = VillageBlocks::AIR;
		$oak = VillageBlocks::OAK_STAIRS;

		$this->genBox($view, $box, 1, 1, 1, 7, 4, 4, $air, 0, $air, 0, false);
		$this->genBox($view, $box, 2, 1, 6, 8, 4, 10, $air, 0, $air, 0, false);
		$this->genBox($view, $box, 2, 0, 6, 8, 0, 10, VillageBlocks::DIRT, 0, VillageBlocks::DIRT, 0, false);
		$this->placeBlock($view, $cobble, 0, 6, 0, 6, $box);
		$this->genBox($view, $box, 2, 1, 6, 2, 1, 10, $fence, 0, $fence, 0, false);
		$this->genBox($view, $box, 8, 1, 6, 8, 1, 10, $fence, 0, $fence, 0, false);
		$this->genBox($view, $box, 3, 1, 10, 7, 1, 10, $fence, 0, $fence, 0, false);
		$this->genBox($view, $box, 1, 0, 1, 7, 0, 4, $planks, 0, $planks, 0, false);
		$this->genBox($view, $box, 0, 0, 0, 0, 3, 5, $cobble, 0, $cobble, 0, false);
		$this->genBox($view, $box, 8, 0, 0, 8, 3, 5, $cobble, 0, $cobble, 0, false);
		$this->genBox($view, $box, 1, 0, 0, 7, 1, 0, $cobble, 0, $cobble, 0, false);
		$this->genBox($view, $box, 1, 0, 5, 7, 1, 5, $cobble, 0, $cobble, 0, false);
		$this->genBox($view, $box, 1, 2, 0, 7, 3, 0, $planks, 0, $planks, 0, false);
		$this->genBox($view, $box, 1, 2, 5, 7, 3, 5, $planks, 0, $planks, 0, false);
		$this->genBox($view, $box, 0, 4, 1, 8, 4, 1, $planks, 0, $planks, 0, false);
		$this->genBox($view, $box, 0, 4, 4, 8, 4, 4, $planks, 0, $planks, 0, false);
		$this->genBox($view, $box, 0, 5, 2, 8, 5, 3, $planks, 0, $planks, 0, false);
		$this->placeBlock($view, $planks, 0, 0, 4, 2, $box);
		$this->placeBlock($view, $planks, 0, 0, 4, 3, $box);
		$this->placeBlock($view, $planks, 0, 8, 4, 2, $box);
		$this->placeBlock($view, $planks, 0, 8, 4, 3, $box);

		$roofSouth = $this->getOrientationData($oak, 3);
		$roofNorth = $this->getOrientationData($oak, 2);
		for($z = -1; $z !== 3; ++$z){
			for($x = 0; $x !== 9; ++$x){
				$this->placeBlock($view, $oak, $roofSouth, $x, $z + 4, $z, $box);
				$this->placeBlock($view, $oak, $roofNorth, $x, $z + 4, 5 - $z, $box);
			}
		}

		$this->placeBlock($view, VillageBlocks::LOG, 0, 0, 2, 1, $box);
		$this->placeBlock($view, VillageBlocks::LOG, 0, 0, 2, 4, $box);
		$this->placeBlock($view, VillageBlocks::LOG, 0, 8, 2, 1, $box);
		$this->placeBlock($view, VillageBlocks::LOG, 0, 8, 2, 4, $box);
		$this->placeBlock($view, $glass, 0, 0, 2, 2, $box);
		$this->placeBlock($view, $glass, 0, 0, 2, 3, $box);
		$this->placeBlock($view, $glass, 0, 8, 2, 2, $box);
		$this->placeBlock($view, $glass, 0, 8, 2, 3, $box);
		$this->placeBlock($view, $glass, 0, 2, 2, 5, $box);
		$this->placeBlock($view, $glass, 0, 3, 2, 5, $box);
		$this->placeBlock($view, $glass, 0, 5, 2, 0, $box);
		$this->placeBlock($view, $glass, 0, 6, 2, 5, $box);

		$this->placeBlock($view, $fence, 0, 2, 1, 3, $box);
		$this->placeBlock($view, VillageBlocks::WOOL_CARPET, 12, 2, 2, 3, $box);
		$this->placeBlock($view, $planks, 0, 1, 1, 4, $box);
		$this->placeBlock($view, $oak, $this->getOrientationData($oak, 3), 2, 1, 4, $box);
		$this->placeBlock($view, $oak, $this->getOrientationData($oak, 1), 1, 1, 3, $box);

		$this->genBox($view, $box, 5, 0, 1, 7, 0, 3,
			VillageBlocks::DOUBLE_STONE_SLAB, 0, VillageBlocks::DOUBLE_STONE_SLAB, 0, false);
		$this->placeBlock($view, VillageBlocks::DOUBLE_STONE_SLAB, 0, 6, 1, 1, $box);
		$this->placeBlock($view, VillageBlocks::DOUBLE_STONE_SLAB, 0, 6, 1, 2, $box);

		$this->placeBlock($view, $air, 0, 2, 1, 0, $box);
		$this->placeBlock($view, $air, 0, 2, 2, 0, $box);
		$this->placeBlock($view, VillageBlocks::TORCH, $this->getTorchData(0), 2, 3, 1, $box);
		$this->createDoor($view, $box, $rng, 2, 1, 0,
			$this->getOrientationData(VillageBlocks::WOODEN_DOOR, 1));

		if($this->getBlock($view, 2, 0, -1, $box) === 0 && $this->getBlock($view, 2, -1, -1, $box) !== 0){
			$this->placeBlock($view, VillageBlocks::STONE_STAIRS,
				$this->getOrientationData(VillageBlocks::STONE_STAIRS, 3), 2, 0, -1, $box);
		}

		$this->placeBlock($view, $air, 0, 6, 1, 5, $box);
		$this->placeBlock($view, $air, 0, 6, 2, 5, $box);
		$this->placeBlock($view, VillageBlocks::TORCH, $this->getTorchData(2), 6, 3, 4, $box);
		$this->createDoor($view, $box, $rng, 6, 1, 5,
			$this->getOrientationData(VillageBlocks::WOODEN_DOOR, 1));

		for($z = 0; $z !== 5; ++$z){
			for($x = 0; $x !== 9; ++$x){
				$this->generateAirColumnUp($view, $x, 7, $z, $box);
				$this->fillColumnDown($view, $cobble, 0, $x, -1, $z, $box);
			}
		}
		return true;
	}

	public function postProcessMobsAt($view, \vftgen\util\Rng $rng, BoundingBox $box){
		$this->spawnVillagers($view, $box, 4, 1, 2, 2);
	}
}
