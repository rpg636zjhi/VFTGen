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
 * 原版 SmallTemple.cpp / SmallTemple.h（村庄教堂）。
 * VillageStart 的权重表里引用了 SmallTemple，所以一并移植。
 */
class SmallTemple extends VillagePiece{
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
		return 2;
	}

	public static function createPiece($startPiece, array &$pieces, \vftgen\util\Rng $rng, $x, $y, $z, $orientation, $pieceType){
		$box = BoundingBox::orientBox($x, $y, $z, 0, 0, 0, 5, 12, 9, $orientation);
		if(StructurePiece::findCollisionPiece($pieces, $box) !== null){
			return null;
		}
		return new SmallTemple($startPiece, $pieceType, $rng, $box, $orientation);
	}

	public function postProcess($view, \vftgen\util\Rng $rng, BoundingBox $box){
		if($this->hPos < 0){
			$height = $this->getAverageGroundHeight($view, $box);
			$this->hPos = $height;
			if($height < 0){
				return true;
			}
			$moveY = $height - $this->boundingBox->y1 + 11;
			$this->boundingBox->y0 += $moveY;
			$this->boundingBox->y1 += $moveY;
		}

		$cobble = VillageBlocks::COBBLESTONE;
		$glass = VillageBlocks::GLASS_PANE;
		$stairs = VillageBlocks::STONE_STAIRS;
		$air = VillageBlocks::AIR;

		$this->genBox($view, $box, 1, 1, 1, 3, 3, 7, $air, 0, $air, 0, false);
		$this->genBox($view, $box, 1, 5, 1, 3, 9, 3, $air, 0, $air, 0, false);
		$this->genBox($view, $box, 1, 0, 0, 3, 0, 8, $cobble, 0, $cobble, 0, false);
		$this->genBox($view, $box, 1, 1, 0, 3, 10, 0, $cobble, 0, $cobble, 0, false);
		$this->genBox($view, $box, 0, 1, 1, 0, 10, 3, $cobble, 0, $cobble, 0, false);
		$this->genBox($view, $box, 4, 1, 1, 4, 10, 3, $cobble, 0, $cobble, 0, false);
		$this->genBox($view, $box, 0, 0, 4, 0, 4, 7, $cobble, 0, $cobble, 0, false);
		$this->genBox($view, $box, 4, 0, 4, 4, 4, 7, $cobble, 0, $cobble, 0, false);
		$this->genBox($view, $box, 1, 1, 8, 3, 4, 8, $cobble, 0, $cobble, 0, false);
		$this->genBox($view, $box, 1, 5, 4, 3, 10, 4, $cobble, 0, $cobble, 0, false);
		$this->genBox($view, $box, 1, 5, 5, 3, 5, 7, $cobble, 0, $cobble, 0, false);
		$this->genBox($view, $box, 0, 9, 0, 4, 9, 4, $cobble, 0, $cobble, 0, false);
		$this->genBox($view, $box, 0, 4, 0, 4, 4, 4, $cobble, 0, $cobble, 0, false);

		$this->placeBlock($view, $cobble, 0, 0, 11, 2, $box);
		$this->placeBlock($view, $cobble, 0, 4, 11, 2, $box);
		$this->placeBlock($view, $cobble, 0, 2, 11, 0, $box);
		$this->placeBlock($view, $cobble, 0, 2, 11, 4, $box);
		$this->placeBlock($view, $cobble, 0, 1, 1, 6, $box);
		$this->placeBlock($view, $cobble, 0, 1, 1, 7, $box);
		$this->placeBlock($view, $cobble, 0, 2, 1, 7, $box);
		$this->placeBlock($view, $cobble, 0, 3, 1, 6, $box);
		$this->placeBlock($view, $cobble, 0, 3, 1, 7, $box);

		$this->placeBlock($view, $stairs, $this->getOrientationData($stairs, 3), 1, 1, 5, $box);
		$this->placeBlock($view, $stairs, $this->getOrientationData($stairs, 3), 2, 1, 6, $box);
		$this->placeBlock($view, $stairs, $this->getOrientationData($stairs, 3), 3, 1, 5, $box);
		$this->placeBlock($view, $stairs, $this->getOrientationData($stairs, 1), 1, 2, 7, $box);
		$this->placeBlock($view, $stairs, $this->getOrientationData($stairs, 0), 3, 2, 7, $box);

		$this->placeBlock($view, $glass, 0, 0, 2, 2, $box);
		$this->placeBlock($view, $glass, 0, 0, 3, 2, $box);
		$this->placeBlock($view, $glass, 0, 4, 2, 2, $box);
		$this->placeBlock($view, $glass, 0, 4, 3, 2, $box);
		$this->placeBlock($view, $glass, 0, 0, 6, 2, $box);
		$this->placeBlock($view, $glass, 0, 0, 7, 2, $box);
		$this->placeBlock($view, $glass, 0, 4, 6, 2, $box);
		$this->placeBlock($view, $glass, 0, 4, 7, 2, $box);
		$this->placeBlock($view, $glass, 0, 2, 6, 0, $box);
		$this->placeBlock($view, $glass, 0, 2, 7, 0, $box);
		$this->placeBlock($view, $glass, 0, 2, 6, 4, $box);
		$this->placeBlock($view, $glass, 0, 2, 7, 4, $box);
		$this->placeBlock($view, $glass, 0, 0, 3, 6, $box);
		$this->placeBlock($view, $glass, 0, 4, 3, 6, $box);
		$this->placeBlock($view, $glass, 0, 2, 3, 8, $box);

		$this->placeBlock($view, VillageBlocks::TORCH, $this->getTorchData(2), 2, 4, 7, $box);
		$this->placeBlock($view, VillageBlocks::TORCH, $this->getTorchData(1), 1, 4, 6, $box);
		$this->placeBlock($view, VillageBlocks::TORCH, $this->getTorchData(3), 3, 4, 6, $box);
		$this->placeBlock($view, VillageBlocks::TORCH, $this->getTorchData(0), 2, 4, 5, $box);

		$ladderData = $this->getOrientationData(VillageBlocks::LADDER, 4);
		for($i = 1; $i !== 10; ++$i){
			$this->placeBlock($view, VillageBlocks::LADDER, $ladderData, 3, $i, 3, $box);
		}

		$this->placeBlock($view, $air, 0, 2, 1, 0, $box);
		$this->placeBlock($view, $air, 0, 2, 2, 0, $box);
		$this->createDoor($view, $box, $rng, 2, 1, 0,
			$this->getOrientationData(VillageBlocks::WOODEN_DOOR, 1));

		if($this->getBlock($view, 2, 0, -1, $box) === 0 && $this->getBlock($view, 2, -1, -1, $box) !== 0){
			$this->placeBlock($view, $stairs, $this->getOrientationData($stairs, 3), 2, 0, -1, $box);
		}

		for($i = 0; $i !== 9; ++$i){
			for($j = 0; $j !== 5; ++$j){
				$this->generateAirColumnUp($view, $j, 12, $i, $box);
				$this->fillColumnDown($view, $cobble, 0, $j, -1, $i, $box);
			}
		}
		return true;
	}

	public function postProcessMobsAt($view, \vftgen\util\Rng $rng, BoundingBox $box){
		$this->spawnVillagers($view, $box, 2, 1, 2, 1);
	}
}
