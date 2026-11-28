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
 * 原版 BookHouse.cpp / BookHouse.h（图书馆）。
 */
class BookHouse extends VillagePiece{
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
		return 1;
	}

	public static function createPiece($startPiece, array &$pieces, \vftgen\util\Rng $rng, $x, $y, $z, $orientation, $pieceType){
		$box = BoundingBox::orientBox($x, $y, $z, 0, 0, 0, 9, 9, 6, $orientation);
		if(StructurePiece::findCollisionPiece($pieces, $box) !== null){
			return null;
		}
		return new BookHouse($startPiece, $pieceType, $rng, $box, $orientation);
	}

	public function postProcess($view, \vftgen\util\Rng $rng, BoundingBox $box){
		if($this->hPos < 0){
			$height = $this->getAverageGroundHeight($view, $box);
			$this->hPos = $height;
			if($height < 0){
				return true;
			}
			$moveY = $height - $this->boundingBox->y1 + 8;
			$this->boundingBox->y0 += $moveY;
			$this->boundingBox->y1 += $moveY;
		}

		$cobble = VillageBlocks::COBBLESTONE;
		$planks = VillageBlocks::PLANKS;
		$glass = VillageBlocks::GLASS_PANE;
		$air = VillageBlocks::AIR;
		$oak = VillageBlocks::OAK_STAIRS;

		$this->genBox($view, $box, 1, 1, 1, 7, 5, 4, $air, 0, $air, 0, false);
		$this->genBox($view, $box, 0, 0, 0, 8, 0, 5, $cobble, 0, $cobble, 0, false);
		$this->genBox($view, $box, 0, 5, 0, 8, 5, 5, $cobble, 0, $cobble, 0, false);
		$this->genBox($view, $box, 0, 6, 1, 8, 6, 4, $cobble, 0, $cobble, 0, false);
		$this->genBox($view, $box, 0, 7, 2, 8, 7, 3, $cobble, 0, $cobble, 0, false);

		$roofSouth = $this->getOrientationData($oak, 3);
		$roofNorth = $this->getOrientationData($oak, 2);
		for($z = -1; $z !== 3; ++$z){
			for($x = 0; $x !== 9; ++$x){
				$this->placeBlock($view, $oak, $roofSouth, $x, $z + 6, $z, $box);
				$this->placeBlock($view, $oak, $roofNorth, $x, $z + 6, 5 - $z, $box);
			}
		}

		$this->genBox($view, $box, 0, 1, 0, 0, 1, 5, $cobble, 0, $cobble, 0, false);
		$this->genBox($view, $box, 1, 1, 5, 8, 1, 5, $cobble, 0, $cobble, 0, false);
		$this->genBox($view, $box, 8, 1, 0, 8, 1, 4, $cobble, 0, $cobble, 0, false);
		$this->genBox($view, $box, 2, 1, 0, 7, 1, 0, $cobble, 0, $cobble, 0, false);
		$this->genBox($view, $box, 0, 2, 0, 0, 4, 0, $cobble, 0, $cobble, 0, false);
		$this->genBox($view, $box, 0, 2, 5, 0, 4, 5, $cobble, 0, $cobble, 0, false);
		$this->genBox($view, $box, 8, 2, 5, 8, 4, 5, $cobble, 0, $cobble, 0, false);
		$this->genBox($view, $box, 8, 2, 0, 8, 4, 0, $cobble, 0, $cobble, 0, false);
		$this->genBox($view, $box, 0, 2, 1, 0, 4, 4, $planks, 0, $planks, 0, false);
		$this->genBox($view, $box, 1, 2, 5, 7, 4, 5, $planks, 0, $planks, 0, false);
		$this->genBox($view, $box, 8, 2, 1, 8, 4, 4, $planks, 0, $planks, 0, false);
		$this->genBox($view, $box, 1, 2, 0, 7, 4, 0, $planks, 0, $planks, 0, false);

		$this->placeBlock($view, $glass, 0, 4, 2, 0, $box);
		$this->placeBlock($view, $glass, 0, 5, 2, 0, $box);
		$this->placeBlock($view, $glass, 0, 6, 2, 0, $box);
		$this->placeBlock($view, $glass, 0, 4, 3, 0, $box);
		$this->placeBlock($view, $glass, 0, 5, 3, 0, $box);
		$this->placeBlock($view, $glass, 0, 6, 3, 0, $box);
		$this->placeBlock($view, $glass, 0, 0, 2, 2, $box);
		$this->placeBlock($view, $glass, 0, 0, 2, 3, $box);
		$this->placeBlock($view, $glass, 0, 0, 3, 2, $box);
		$this->placeBlock($view, $glass, 0, 0, 3, 3, $box);
		$this->placeBlock($view, $glass, 0, 8, 2, 2, $box);
		$this->placeBlock($view, $glass, 0, 8, 2, 3, $box);
		$this->placeBlock($view, $glass, 0, 8, 3, 2, $box);
		$this->placeBlock($view, $glass, 0, 8, 3, 3, $box);
		$this->placeBlock($view, $glass, 0, 2, 2, 5, $box);
		$this->placeBlock($view, $glass, 0, 3, 2, 5, $box);
		$this->placeBlock($view, $glass, 0, 5, 2, 5, $box);
		$this->placeBlock($view, $glass, 0, 6, 2, 5, $box);

		$this->genBox($view, $box, 1, 4, 1, 7, 4, 1, $planks, 0, $planks, 0, false);
		$this->genBox($view, $box, 1, 4, 4, 7, 4, 4, $planks, 0, $planks, 0, false);
		$this->genBox($view, $box, 1, 3, 4, 7, 3, 4,
			VillageBlocks::BOOKSHELF, 0, VillageBlocks::BOOKSHELF, 0, false);

		$this->placeBlock($view, $planks, 0, 7, 1, 4, $box);
		$this->placeBlock($view, $oak, $this->getOrientationData($oak, 0), 7, 1, 3, $box);
		$stairsSouth = $this->getOrientationData($oak, 3);
		$this->placeBlock($view, $oak, $stairsSouth, 6, 1, 4, $box);
		$this->placeBlock($view, $oak, $stairsSouth, 5, 1, 4, $box);
		$this->placeBlock($view, $oak, $stairsSouth, 4, 1, 4, $box);
		$this->placeBlock($view, $oak, $stairsSouth, 3, 1, 4, $box);

		$this->placeBlock($view, VillageBlocks::FENCE, 0, 6, 1, 3, $box);
		$this->placeBlock($view, VillageBlocks::WOOL_CARPET, 12, 6, 2, 3, $box);
		$this->placeBlock($view, VillageBlocks::FENCE, 0, 4, 1, 3, $box);
		$this->placeBlock($view, VillageBlocks::WOOL_CARPET, 12, 4, 2, 3, $box);
		$this->placeBlock($view, VillageBlocks::WORKBENCH, 0, 7, 1, 1, $box);

		$this->placeBlock($view, $air, 0, 1, 1, 0, $box);
		$this->placeBlock($view, $air, 0, 1, 2, 0, $box);
		$this->createDoor($view, $box, $rng, 1, 1, 0,
			$this->getOrientationData(VillageBlocks::WOODEN_DOOR, 1));

		if($this->getBlock($view, 1, 0, -1, $box) === 0 && $this->getBlock($view, 1, -1, -1, $box) !== 0){
			$this->placeBlock($view, VillageBlocks::STONE_STAIRS,
				$this->getOrientationData(VillageBlocks::STONE_STAIRS, 3), 1, 0, -1, $box);
		}

		for($z = 0; $z !== 6; ++$z){
			for($x = 0; $x !== 9; ++$x){
				$this->generateAirColumnUp($view, $x, 9, $z, $box);
				$this->fillColumnDown($view, $cobble, 0, $x, -1, $z, $box);
			}
		}
		return true;
	}

	public function postProcessMobsAt($view, \vftgen\util\Rng $rng, BoundingBox $box){
		$this->spawnVillagers($view, $box, 2, 1, 2, 1);
	}
}
