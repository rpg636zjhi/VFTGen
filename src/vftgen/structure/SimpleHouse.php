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
 * 原版 SimpleHouse.cpp / SimpleHouse.h（带露台的小房子）。
 */
class SimpleHouse extends VillagePiece{
	/** @var bool */
	public $hasTerrace = false;

	public function __construct($startPiece = null, $type = 0, \vftgen\util\Rng $rng = null, BoundingBox $box = null, $orientation = 0){
		if($box === null){
			parent::__construct();
			return;
		}
		parent::__construct($startPiece, $type);
		$this->orientation = $orientation;
		$this->boundingBox = $box;
		$this->hasTerrace = $rng->nextBoolean();
	}

	public static function createPiece($startPiece, array &$pieces, \vftgen\util\Rng $rng, $x, $y, $z, $orientation, $pieceType){
		$box = BoundingBox::orientBox($x, $y, $z, 0, 0, 0, 5, 6, 5, $orientation);
		if(StructurePiece::findCollisionPiece($pieces, $box) !== null){
			return null;
		}
		return new SimpleHouse($startPiece, $pieceType, $rng, $box, $orientation);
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

		$this->genBox($view, $box, 0, 0, 0, 4, 0, 4, $cobble, 0, $cobble, 0, false);
		$this->genBox($view, $box, 0, 4, 0, 4, 4, 4, $log, 0, $log, 0, false);
		$this->genBox($view, $box, 1, 4, 1, 3, 4, 3, $planks, 0, $planks, 0, false);

		$this->placeBlock($view, $cobble, 0, 0, 1, 0, $box);
		$this->placeBlock($view, $cobble, 0, 0, 2, 0, $box);
		$this->placeBlock($view, $cobble, 0, 0, 3, 0, $box);
		$this->placeBlock($view, $cobble, 0, 4, 1, 0, $box);
		$this->placeBlock($view, $cobble, 0, 4, 2, 0, $box);
		$this->placeBlock($view, $cobble, 0, 4, 3, 0, $box);
		$this->placeBlock($view, $cobble, 0, 0, 1, 4, $box);
		$this->placeBlock($view, $cobble, 0, 0, 2, 4, $box);
		$this->placeBlock($view, $cobble, 0, 0, 3, 4, $box);
		$this->placeBlock($view, $cobble, 0, 4, 1, 4, $box);
		$this->placeBlock($view, $cobble, 0, 4, 2, 4, $box);
		$this->placeBlock($view, $cobble, 0, 4, 3, 4, $box);

		$this->genBox($view, $box, 0, 1, 1, 0, 3, 3, $planks, 0, $planks, 0, false);
		$this->genBox($view, $box, 4, 1, 1, 4, 3, 3, $planks, 0, $planks, 0, false);
		$this->genBox($view, $box, 1, 1, 4, 3, 3, 4, $planks, 0, $planks, 0, false);

		$this->placeBlock($view, VillageBlocks::GLASS_PANE, 0, 0, 2, 2, $box);
		$this->placeBlock($view, VillageBlocks::GLASS_PANE, 0, 2, 2, 4, $box);
		$this->placeBlock($view, VillageBlocks::GLASS_PANE, 0, 4, 2, 2, $box);

		$this->placeBlock($view, $planks, 0, 1, 1, 0, $box);
		$this->placeBlock($view, $planks, 0, 1, 2, 0, $box);
		$this->placeBlock($view, $planks, 0, 1, 3, 0, $box);
		$this->placeBlock($view, $planks, 0, 2, 3, 0, $box);
		$this->placeBlock($view, $planks, 0, 3, 3, 0, $box);
		$this->placeBlock($view, $planks, 0, 3, 2, 0, $box);
		$this->placeBlock($view, $planks, 0, 3, 1, 0, $box);

		if($this->getBlock($view, 2, 0, -1, $box) === 0 && $this->getBlock($view, 2, -1, -1, $box) !== 0){
			$this->placeBlock($view, VillageBlocks::STONE_STAIRS,
				$this->getOrientationData(VillageBlocks::STONE_STAIRS, 3), 2, 0, -1, $box);
		}

		$this->genBox($view, $box, 1, 1, 1, 3, 3, 3, $air, 0, $air, 0, false);

		if($this->hasTerrace){
			for($x = 0; $x <= 4; ++$x){
				$this->placeBlock($view, VillageBlocks::FENCE, 0, $x, 5, 0, $box);
				$this->placeBlock($view, VillageBlocks::FENCE, 0, $x, 5, 4, $box);
			}
			for($z = 1; $z <= 3; ++$z){
				$this->placeBlock($view, VillageBlocks::FENCE, 0, 4, 5, $z, $box);
				$this->placeBlock($view, VillageBlocks::FENCE, 0, 0, 5, $z, $box);
			}
		}
		if($this->hasTerrace){
			$ladderData = $this->getOrientationData(VillageBlocks::LADDER, 3);
			for($y = 1; $y <= 4; ++$y){
				$this->placeBlock($view, VillageBlocks::LADDER, $ladderData, 3, $y, 3, $box);
			}
		}

		$this->placeBlock($view, VillageBlocks::TORCH, $this->getTorchData(0), 2, 3, 1, $box);

		for($z = 0; $z !== 5; ++$z){
			for($x = 0; $x !== 5; ++$x){
				$this->generateAirColumnUp($view, $x, 6, $z, $box);
				$this->fillColumnDown($view, $cobble, 0, $x, -1, $z, $box);
			}
		}
		return true;
	}

	public function postProcessMobsAt($view, \vftgen\util\Rng $rng, BoundingBox $box){
		$this->spawnVillagers($view, $box, 1, 1, 2, 1);
	}
}
