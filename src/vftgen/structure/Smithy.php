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
 * 原版 Smithy.cpp / Smithy.h（铁匠铺，含熔岩池/铁栏杆/箱子）。
 */
class Smithy extends VillagePiece{
	/** @var bool */
	public $hasMadeChest = false;

	public function __construct($startPiece = null, $type = 0, \vftgen\util\Rng $rng = null, BoundingBox $box = null, $orientation = 0){
		if($box === null){
			parent::__construct();
			return;
		}
		parent::__construct($startPiece, $type);
		$this->orientation = $orientation;
		$this->boundingBox = $box;
		$this->hasMadeChest = false;
	}

	public function getVillagerProfession($villagerIndex = 0){
		return 3;
	}

	public static function createPiece($startPiece, array &$pieces, \vftgen\util\Rng $rng, $x, $y, $z, $orientation, $pieceType){
		$box = BoundingBox::orientBox($x, $y, $z, 0, 0, 0, 10, 6, 7, $orientation);
		if(StructurePiece::findCollisionPiece($pieces, $box) !== null){
			return null;
		}
		return new Smithy($startPiece, $pieceType, $rng, $box, $orientation);
	}

	private function furnaceData(){
		$facing = [3, 4, 2, 5];      // Direction::DIRECTION_FACING
		$opposite = [2, 3, 0, 1];    // Direction::DIRECTION_OPPOSITE
		return $facing[$opposite[$this->orientation]];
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
		$air = VillageBlocks::AIR;
		$planks = VillageBlocks::PLANKS;
		$log = VillageBlocks::LOG;
		$fence = VillageBlocks::FENCE;

		$this->genBox($view, $box, 0, 1, 0, 9, 4, 6, $air, 0, $air, 0, false);
		$this->genBox($view, $box, 0, 0, 0, 9, 0, 6, $cobble, 0, $cobble, 0, false);
		$this->genBox($view, $box, 0, 4, 0, 9, 4, 6, $cobble, 0, $cobble, 0, false);
		$this->genBox($view, $box, 0, 5, 0, 9, 5, 6,
			VillageBlocks::STONE_SLAB, 0, VillageBlocks::STONE_SLAB, 0, false);
		$this->genBox($view, $box, 1, 5, 1, 8, 5, 5, $air, 0, $air, 0, false);
		$this->genBox($view, $box, 1, 1, 0, 2, 3, 0, $planks, 0, $planks, 0, false);
		$this->genBox($view, $box, 0, 1, 0, 0, 4, 0, $log, 0, $log, 0, false);
		$this->genBox($view, $box, 3, 1, 0, 3, 4, 0, $log, 0, $log, 0, false);
		$this->genBox($view, $box, 0, 1, 6, 0, 4, 6, $log, 0, $log, 0, false);
		$this->placeBlock($view, $planks, 0, 3, 3, 1, $box);
		$this->genBox($view, $box, 3, 1, 2, 3, 3, 2, $planks, 0, $planks, 0, false);
		$this->genBox($view, $box, 4, 1, 3, 5, 3, 3, $planks, 0, $planks, 0, false);
		$this->genBox($view, $box, 0, 1, 1, 0, 3, 5, $planks, 0, $planks, 0, false);
		$this->genBox($view, $box, 1, 1, 6, 5, 3, 6, $planks, 0, $planks, 0, false);
		$this->genBox($view, $box, 5, 1, 0, 5, 3, 0, $fence, 0, $fence, 0, false);
		$this->genBox($view, $box, 9, 1, 0, 9, 3, 0, $fence, 0, $fence, 0, false);
		$this->genBox($view, $box, 6, 1, 4, 9, 4, 6, $cobble, 0, $cobble, 0, false);
		$this->placeBlock($view, VillageBlocks::FLOWING_LAVA, 0, 7, 1, 5, $box);
		$this->placeBlock($view, VillageBlocks::FLOWING_LAVA, 0, 8, 1, 5, $box);
		$this->placeBlock($view, VillageBlocks::IRON_FENCE, 0, 9, 2, 5, $box);
		$this->placeBlock($view, VillageBlocks::IRON_FENCE, 0, 9, 2, 4, $box);
		$this->genBox($view, $box, 7, 2, 4, 8, 2, 5, $air, 0, $air, 0, false);
		$this->placeBlock($view, $cobble, 0, 6, 1, 3, $box);
		$this->placeBlock($view, VillageBlocks::FURNACE, $this->furnaceData(), 6, 2, 3, $box);
		$this->placeBlock($view, VillageBlocks::FURNACE, $this->furnaceData(), 6, 3, 3, $box);
		$this->placeBlock($view, VillageBlocks::DOUBLE_STONE_SLAB, 0, 8, 1, 1, $box);
		$this->placeBlock($view, VillageBlocks::GLASS_PANE, 0, 0, 2, 2, $box);
		$this->placeBlock($view, VillageBlocks::GLASS_PANE, 0, 0, 2, 4, $box);
		$this->placeBlock($view, VillageBlocks::GLASS_PANE, 0, 2, 2, 6, $box);
		$this->placeBlock($view, VillageBlocks::GLASS_PANE, 0, 4, 2, 6, $box);
		$this->placeBlock($view, $fence, 0, 2, 1, 4, $box);
		$this->placeBlock($view, VillageBlocks::WOOL_CARPET, 12, 2, 2, 4, $box);
		$this->placeBlock($view, $planks, 0, 1, 1, 5, $box);
		$this->placeBlock($view, VillageBlocks::OAK_STAIRS,
			$this->getOrientationData(VillageBlocks::OAK_STAIRS, 3), 2, 1, 5, $box);
		$this->placeBlock($view, VillageBlocks::OAK_STAIRS,
			$this->getOrientationData(VillageBlocks::OAK_STAIRS, 1), 1, 1, 4, $box);

		if(!$this->hasMadeChest){
			$worldY = $this->getWorldY(1);
			$worldX = $this->getWorldX(5, 5);
			$worldZ = $this->getWorldZ(5, 5);
			if($box->isInside($worldX, $worldY, $worldZ)){
				$this->hasMadeChest = true;
				// 战利品表（框架 createChest 返回 false，暂不放箱子内容）
				$items = [
					[388, 3, 1, 3],    // emerald
					[265, 10, 1, 5],   // iron ingot
					[266, 5, 1, 3],    // gold ingot
					[297, 15, 1, 3],   // bread
					[260, 15, 1, 3],   // apple
					[257, 5, 1, 1],    // iron pickaxe
					[267, 5, 1, 1],    // iron sword
					[307, 5, 1, 1],    // iron chestplate
					[306, 5, 1, 1],    // iron helmet
					[308, 5, 1, 1],    // iron leggings
					[309, 5, 1, 1],    // iron boots
					[49, 5, 3, 7],     // obsidian
					[6, 5, 3, 7],      // sapling
					[351, 15, 3, 14],  // dye powder
					[329, 3, 1, 1],    // saddle
				];
				$this->createChest($view, $box, $rng, 5, 1, 5, 1, $items, $rng->nextInt(6) + 3);
			}
		}

		for($x = 6; $x !== 9; ++$x){
			if($this->getBlock($view, $x, 0, -1, $box) === 0 && $this->getBlock($view, $x, -1, -1, $box) !== 0){
				$this->placeBlock($view, VillageBlocks::STONE_STAIRS,
					$this->getOrientationData(VillageBlocks::STONE_STAIRS, 3), $x, 0, -1, $box);
			}
		}

		for($z = 0; $z !== 7; ++$z){
			for($x = 0; $x !== 10; ++$x){
				$this->generateAirColumnUp($view, $x, 6, $z, $box);
				$this->fillColumnDown($view, $cobble, 0, $x, -1, $z, $box);
			}
		}
		return true;
	}

	public function postProcessMobsAt($view, \vftgen\util\Rng $rng, BoundingBox $box){
		$this->spawnVillagers($view, $box, 7, 1, 1, 1);
	}
}
