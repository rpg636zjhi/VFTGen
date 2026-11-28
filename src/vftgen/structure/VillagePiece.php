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
 * 原版 VillagePiece.cpp / VillagePiece.h。
 *
 * 原版 C++ 的
 *   generateBox(..., FullBlock block, FullBlock edge, bool skipAir)
 * 语义是 **block 放在边界**、**edge 放在内部**（和原版 MC 一致）。
 * 框架 StructurePiece::generateBox 的参数约定与此相反，而且框架还在演进中，
 * 所以这里不覆盖它，而是另起 genBox() 按原版语义实现，村庄调用点全部用它，
 * 可以 1:1 照抄 C++。
 */
abstract class VillagePiece extends StructurePiece{
	/** @var int 平均地面高度缓存，-1 = 还没算 */
	public $hPos = -1;
	/** @var int 已生成的村民数 */
	public $vCount = 0;
	/** @var bool 沙漠村庄（影响建材） */
	public $desert = false;

	public function __construct($start = null, $type = 0){
		parent::__construct($type);
		$this->orientation = 255;
		if($start !== null){
			$this->desert = (bool) $start->desert;
		}
	}

	public function getVillagerProfession($villagerIndex = 0){
		return 0;
	}

	/** 原版 VillagePiece::biomeBlock：沙漠里把木材/圆石换成砂岩 */
	public function biomeBlock($id, $data){
		if($this->desert){
			if($id === VillageBlocks::LOG || $id === VillageBlocks::LOG2 || $id === VillageBlocks::COBBLESTONE){
				return [VillageBlocks::SANDSTONE, 0];
			}
			if($id === VillageBlocks::PLANKS){
				return [VillageBlocks::SANDSTONE, 2];
			}
			if($id === VillageBlocks::OAK_STAIRS || $id === VillageBlocks::STONE_STAIRS){
				return [VillageBlocks::SANDSTONE_STAIRS, $data];
			}
			if($id === VillageBlocks::GRASS_PATH){
				return [VillageBlocks::SANDSTONE, 0];
			}
		}
		return [$id, $data];
	}

	public function placeBlock($view, $id, $data, $x, $y, $z, BoundingBox $box){
		$b = $this->biomeBlock($id, $data);
		parent::placeBlock($view, $b[0], $b[1], $x, $y, $z, $box);
	}

	/**
	 * 原版 generateBox 语义：$blockId/$blockData 放在边界，$edgeId/$edgeData 放在内部。
	 * （名字避开框架的 generateBox，避免框架以后调整参数语义时影响村庄。）
	 */
	public function genBox($view, BoundingBox $box, $x0, $y0, $z0, $x1, $y1, $z1,
		$blockId, $blockData, $edgeId, $edgeData, $skipAir){
		$boundary = $this->biomeBlock($blockId, $blockData);
		$interior = $this->biomeBlock($edgeId, $edgeData);
		for($x = $x0; $x <= $x1; ++$x){
			for($y = $y0; $y <= $y1; ++$y){
				$wy = $this->getWorldY($y);
				for($z = $z0; $z <= $z1; ++$z){
					$wx = $this->getWorldX($x, $z);
					$wz = $this->getWorldZ($x, $z);
					if(!$box->isInside($wx, $wy, $wz)){
						continue;
					}
					if($skipAir && $view->getBlockId($wx, $wy, $wz) === 0){
						continue;
					}
					$onEdge = ($x === $x0 || $x === $x1 || $y === $y0 || $y === $y1
						|| $z === $z0 || $z === $z1);
					if($onEdge){
						$view->setBlock($wx, $wy, $wz, $boundary[0], $boundary[1]);
					}else{
						$view->setBlock($wx, $wy, $wz, $interior[0], $interior[1]);
					}
				}
			}
		}
	}

	/** 原版 StructurePiece::generateBox(..., skipAir, random, selector) 的变体（框架没有） */
	public function generateBoxWithSelector($view, BoundingBox $box, $x0, $y0, $z0, $x1, $y1, $z1,
		$skipAir, \vftgen\util\Rng $rng, BlockSelector $selector){
		for($y = $y0; $y <= $y1; ++$y){
			for($x = $x0; $x <= $x1; ++$x){
				for($z = $z0; $z <= $z1; ++$z){
					if($skipAir && $this->getBlock($view, $x, $y, $z, $box) === 0){
						continue;
					}
					$edge = ($y === $y0 || $y === $y1 || $x === $x0 || $x === $x1 || $z === $z0 || $z === $z1);
					$selector->next($rng, $x, $y, $z, $edge);
					$b = $selector->block;
					$this->placeBlock($view, $b[0], $b[1], $x, $y, $z, $box);
				}
			}
		}
	}

	public function fillColumnDown($view, $id, $data, $x, $y, $z, BoundingBox $box){
		$b = $this->biomeBlock($id, $data);
		parent::fillColumnDown($view, $b[0], $b[1], $x, $y, $z, $box);
	}

	/** 原版 VillagePiece::getAverageGroundHeight */
	public function getAverageGroundHeight($view, BoundingBox $box){
		$sum = 0;
		$count = 0;
		$bb = $this->boundingBox;
		for($z = $bb->z0; $z <= $bb->z1; ++$z){
			for($x = $bb->x0; $x <= $bb->x1; ++$x){
				// 按整个片段取平均（不按当前区块裁剪），保证跨区块算出同一个高度
				$sum += max($this->getTerrainHeight($view, $x, $z), 64);
				++$count;
			}
		}
		if($count === 0){
			return -1;
		}
		return intdiv($sum, $count);
	}

	public static function isOkBox(BoundingBox $box){
		return $box->y0 > 10;
	}

	/** 原版 StructurePiece::getLocatorPosition */
	public function getLocatorPosition(){
		$bb = $this->boundingBox;
		return [
			$bb->x0 + intdiv($bb->x1 - $bb->x0 + 1, 2),
			$bb->y0 + intdiv($bb->y1 - $bb->y0 + 1, 2),
			$bb->z0 + intdiv($bb->z1 - $bb->z0 + 1, 2),
		];
	}

	/** 原版 StructurePiece::generateAirColumnUp */
	public function generateAirColumnUp($view, $x, $y, $z, BoundingBox $box){
		$wx = $this->getWorldX($x, $z);
		$wy = $this->getWorldY($y);
		$wz = $this->getWorldZ($x, $z);
		if($box->isInside($wx, $wy, $wz)){
			while($view->getBlockId($wx, $wy, $wz) !== 0 && $wy < 127){
				$view->setBlock($wx, $wy, $wz, 0, 0);
				++$wy;
			}
		}
	}

	/**
	 * 覆盖框架 StructurePiece::getOrientationData：补全门 / 楼梯 / 梯子 / 火把分支
	 * （框架基类只实现了铁轨）。原版按方块对象判断，这里按方块 id 判断。
	 */
	public function getOrientationData($blockId, $data){
		if($blockId === 66){ // rail
			if($this->orientation === 1 || $this->orientation === 3){
				return $data === 0 ? 1 : 0;
			}
		}elseif($blockId === VillageBlocks::WOODEN_DOOR || $blockId === 71){ // door blocks
			if($this->orientation === 0){
				if($data === 0){
					return 2;
				}
				if($data === 2){
					return 0;
				}
			}elseif($this->orientation === 1){
				return ($data + 1) & 3;
			}elseif($this->orientation === 3){
				return ($data + 3) & 3;
			}
		}elseif($blockId === VillageBlocks::OAK_STAIRS || $blockId === VillageBlocks::STONE_STAIRS
			|| $blockId === VillageBlocks::SANDSTONE_STAIRS){ // BlockShape 10 = stairs
			if($this->orientation === 0){
				if($data === 2){
					return 3;
				}
				if($data === 3){
					return 2;
				}
			}elseif($this->orientation === 1){
				if($data === 0){
					return 2;
				}
				if($data === 1){
					return 3;
				}
				if($data === 2){
					return 0;
				}
				if($data === 3){
					return 1;
				}
			}elseif($this->orientation === 3){
				if($data === 0){
					return 2;
				}
				if($data === 1){
					return 3;
				}
				if($data === 2){
					return 1;
				}
				if($data === 3){
					return 0;
				}
			}
		}elseif($blockId === VillageBlocks::LADDER){
			if($this->orientation === 0){
				if($data === 2){
					return 3;
				}
				if($data === 3){
					return 2;
				}
			}elseif($this->orientation === 1){
				if($data === 2){
					return 4;
				}
				if($data === 3){
					return 5;
				}
				if($data === 4){
					return 2;
				}
				if($data === 5){
					return 3;
				}
			}elseif($this->orientation === 3){
				if($data === 2){
					return 5;
				}
				if($data === 3){
					return 4;
				}
				if($data === 4){
					return 2;
				}
				if($data === 5){
					return 3;
				}
			}
		}elseif($blockId === VillageBlocks::TORCH){
			return $this->getTorchData($data);
		}
		return $data;
	}

	/** 原版 StructurePiece::createDoor（DoorItem::place 的放置逻辑） */
	public function createDoor($view, BoundingBox $box, \vftgen\util\Rng $rng, $x, $y, $z, $data){
		$wx = $this->getWorldX($x, $z);
		$wy = $this->getWorldY($y);
		$wz = $this->getWorldZ($x, $z);
		if(!$box->isInside($wx, $wy, $wz)){
			return;
		}
		$dx = 0;
		$dz = 0;
		if($data === 0){
			$dz = 1;
		}elseif($data === 1){
			$dx = -1;
		}elseif($data === 2){
			$dz = -1;
		}elseif($data === 3){
			$dx = 1;
		}
		$leftLower = $view->getBlockId($wx - $dx, $wy, $wz - $dz) !== 0 ? 1 : 0;
		$leftUpper = $view->getBlockId($wx - $dx, $wy + 1, $wz - $dz) !== 0 ? 1 : 0;
		$rightLower = $view->getBlockId($wx + $dx, $wy, $wz + $dz) !== 0 ? 1 : 0;
		$rightUpper = $view->getBlockId($wx + $dx, $wy + 1, $wz + $dz) !== 0 ? 1 : 0;
		$doorLeft = $view->getBlockId($wx - $dx, $wy, $wz - $dz) === VillageBlocks::WOODEN_DOOR
			|| $view->getBlockId($wx - $dx, $wy + 1, $wz - $dz) === VillageBlocks::WOODEN_DOOR;
		$doorRight = $view->getBlockId($wx + $dx, $wy, $wz + $dz) === VillageBlocks::WOODEN_DOOR
			|| $view->getBlockId($wx + $dx, $wy + 1, $wz + $dz) === VillageBlocks::WOODEN_DOOR;
		$flip = ($doorLeft && !$doorRight) || ($leftLower + $leftUpper < $rightLower + $rightUpper);
		$view->setBlock($wx, $wy, $wz, VillageBlocks::WOODEN_DOOR, $data & 0xFF);
		$view->setBlock($wx, $wy + 1, $wz, VillageBlocks::WOODEN_DOOR, $flip ? 9 : 8);
	}

	/** 原版 StructurePiece::getTotalWeight */
	public static function getTotalWeight(array $weights){
		$count = count($weights);
		if($count === 0){
			return -1;
		}
		$hasRemaining = false;
		$total = 0;
		foreach($weights as $weight){
			if($weight->maxCount > 0 && $weight->maxCount > $weight->generatedCount){
				$hasRemaining = true;
			}
			$total += $weight->weight;
		}
		if(!$hasRemaining){
			return -1;
		}
		return $total;
	}

	/**
	 * 原版 VillagePiece::findAndCreatePieceFactory
	 * @return VillagePiece|null
	 */
	public function findAndCreatePieceFactory($start, PieceWeight $weight, array &$pieces, \vftgen\util\Rng $rng,
		$x, $y, $z, $dir, $depth){
		switch($weight->name){
			case "SimpleHouse":
				return SimpleHouse::createPiece($start, $pieces, $rng, $x, $y, $z, $dir, $depth);
			case "SmallTemple":
				return SmallTemple::createPiece($start, $pieces, $rng, $x, $y, $z, $dir, $depth);
			case "BookHouse":
				return BookHouse::createPiece($start, $pieces, $rng, $x, $y, $z, $dir, $depth);
			case "SmallHut":
				return SmallHut::createPiece($start, $pieces, $rng, $x, $y, $z, $dir, $depth);
			case "PigHouse":
				return PigHouse::createPiece($start, $pieces, $rng, $x, $y, $z, $dir, $depth);
			case "DoubleFarmland":
				return DoubleFarmland::createPiece($start, $pieces, $rng, $x, $y, $z, $dir, $depth);
			case "Farmland":
				return Farmland::createPiece($start, $pieces, $rng, $x, $y, $z, $dir, $depth);
			case "Smithy":
				return Smithy::createPiece($start, $pieces, $rng, $x, $y, $z, $dir, $depth);
			case "TwoRoomHouse":
				return TwoRoomHouse::createPiece($start, $pieces, $rng, $x, $y, $z, $dir, $depth);
		}
		return null;
	}

	/** @return VillagePiece|null */
	public function generatePieceFromSmallDoor($start, array &$pieces, \vftgen\util\Rng $rng, $x, $y, $z, $dir, $depth){
		$total = self::getTotalWeight($start->weights);
		if($total <= 0){
			return null;
		}
		for($attempt = 5; $attempt !== 0; --$attempt){
			$roll = $rng->nextInt($total);
			$n = count($start->weights);
			for($i = 0; $i < $n; ++$i){
				$weight = $start->weights[$i];
				$roll -= $weight->weight;
				if($roll >= 0){
					continue;
				}
				if(($weight->maxCount !== 0 && $weight->maxCount <= $weight->generatedCount)
					|| $weight->minDepth > $depth){
					break;
				}
				if($weight->name === $start->field48 && count($start->weights) > 1){
					break;
				}
				$piece = $this->findAndCreatePieceFactory($start, $weight, $pieces, $rng, $x, $y, $z, $dir, $depth);
				if($piece === null){
					continue;
				}
				++$weight->generatedCount;
				$start->field48 = $weight->name;
				if($weight->maxCount !== 0 && $weight->generatedCount >= $weight->maxCount){
					array_splice($start->weights, $i, 1);
				}
				return $piece;
			}
		}
		$box = LightPost::findPieceBox($start, $pieces, $rng, $x, $y, $z, $dir);
		if($box->x1 < $box->x0 || $box->y1 < $box->y0 || $box->z1 < $box->z0){
			return null;
		}
		return new LightPost($start, $depth, $rng, $box, $dir);
	}

	/** @return StructurePiece|null */
	public function generateAndAddPiece($start, array &$pieces, \vftgen\util\Rng $rng, $x, $y, $z, $dir, $depth){
		if($depth > 50){
			return null;
		}
		$dx = $x - $start->boundingBox->x0;
		if($dx < 0){
			$dx = -$dx;
		}
		if($dx > 112){
			return null;
		}
		$dz = $z - $start->boundingBox->z0;
		if($dz < 0){
			$dz = -$dz;
		}
		if($dz > 112){
			return null;
		}
		$piece = $this->generatePieceFromSmallDoor($start, $pieces, $rng, $x, $y, $z, $dir, $depth + 1);
		if($piece === null){
			return null;
		}
		$start->pendingSide[] = $piece;
		$pieces[] = $piece;
		return $piece;
	}

	/** @return StructurePiece|null */
	public function generateHouseNorthernLeft($start, array &$pieces, \vftgen\util\Rng $rng, $y, $z){
		$bb = $this->boundingBox;
		switch($this->orientation){
			case 0:
			case 2:
				return $this->generateAndAddPiece($start, $pieces, $rng, $bb->x0 - 1, $bb->y0 + $y,
					$bb->z0 + $z, 1, $this->pieceType);
			case 1:
			case 3:
				return $this->generateAndAddPiece($start, $pieces, $rng, $bb->x0 + $z, $bb->y0 + $y,
					$bb->z0 - 1, 2, $this->pieceType);
		}
		return null;
	}

	/** @return StructurePiece|null */
	public function generateHouseNorthernRight($start, array &$pieces, \vftgen\util\Rng $rng, $y, $z){
		$bb = $this->boundingBox;
		switch($this->orientation){
			case 0:
			case 2:
				return $this->generateAndAddPiece($start, $pieces, $rng, $bb->x1 + 1, $bb->y0 + $y,
					$bb->z0 + $z, 3, $this->pieceType);
			case 1:
			case 3:
				return $this->generateAndAddPiece($start, $pieces, $rng, $bb->x0 + $z, $bb->y0 + $y,
					$bb->z1 + 1, 0, $this->pieceType);
		}
		return null;
	}

	/** @return StructurePiece|null */
	public function generateAndAddRoadPiece($start, array &$pieces, \vftgen\util\Rng $rng, $x, $y, $z, $dir, $depth){
		if($depth > $start->field76 + 3){
			return null;
		}
		if(abs($x - $start->boundingBox->x0) <= 112 && abs($z - $start->boundingBox->z0) <= 112){
			$box = StraightRoad::findPieceBox($start, $pieces, $rng, $x, $y, $z, $dir);
			if($box->x1 >= $box->x0 && $box->y1 >= $box->y0 && $box->z1 >= $box->z0 && $box->y0 > 10){
				$road = new StraightRoad($start, $depth, $rng, $box, $dir);
				$pieces[] = $road;
				$start->pendingForward[] = $road;
				return $road;
			}
		}
		return null;
	}

	/**
	 * 原版会在这里生成村民实体；框架没有实体接口，这里保持计数语义但不生成实体。
	 */
	public function spawnVillagers($view, BoundingBox $box, $x, $y, $z, $count){
		for($i = $this->vCount; $i < $count; ++$i){
			++$this->vCount;
			// 原版在这里按职业创建村民实体；框架没有实体接口，职业查询保留但不生成。
			$this->getVillagerProfession($i);
		}
	}
}
