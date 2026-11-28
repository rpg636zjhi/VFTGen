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
 * 原版 StrongholdPiece：要塞所有部件的基类。
 *
 * 这里包含原版 StructurePiece 里要塞用到的辅助（方块选择器、按原版参数顺序的 generateBox、
 * maybeGenerateBlock、完整版 getOrientationData）。框架的 StructurePiece 不能改，
 * 所以这些以本类的方法补齐。
 */
abstract class StrongholdPiece extends StructurePiece{
	const DOOR_OPENING = 0;
	const DOOR_WOOD = 1;
	const DOOR_GRATES = 2;
	const DOOR_IRON = 3;

	/** 原版 SmallDoorType 值 */
	public $entryDoor = 0;

	// 方块 id（\vftgen\util\B 里没有的按 0.14.1 Block.cpp 的数字）
	const BLOCK_STONE_BRICK = 98;
	const BLOCK_MONSTER_EGG = 97;
	const BLOCK_STONE_SLAB = 44;
	const BLOCK_DOUBLE_STONE_SLAB = 43;
	const BLOCK_COBBLESTONE = 4;
	const BLOCK_PLANKS = 5;
	const BLOCK_BOOKSHELF = 47;
	const BLOCK_COBWEB = 30;
	const BLOCK_FENCE = 85;
	const BLOCK_IRON_BARS = 101;
	const BLOCK_LADDER = 65;
	const BLOCK_TORCH = 50;
	const BLOCK_STONE_STAIRS = 67;       // Block::mStoneStairs（圆石楼梯）
	const BLOCK_STONE_BRICK_STAIRS = 109;
	const BLOCK_LAVA = 11;
	const BLOCK_MOB_SPAWNER = 52;
	const BLOCK_END_PORTAL_FRAME = 120;
	const BLOCK_IRON_DOOR = 71;
	const BLOCK_WOODEN_DOOR = 64;
	const BLOCK_WOOD_BUTTON = 143;

	public function __construct($depth = 0){
		parent::__construct($depth);
	}

	/** 原版 static bool isOkBox(const BoundingBox&) */
	public static function isOkBox(BoundingBox $box){
		return $box->y0 > 10;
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
		return $hasRemaining ? $total : -1;
	}

	/** 原版 weightDoPlace */
	public static function weightDoPlace(PieceWeight $w, $depth){
		return ($w->maxCount === 0 || $w->generatedCount < $w->maxCount) && $w->minDepth <= $depth;
	}

	/** 原版 weightIsValid */
	public static function weightIsValid(PieceWeight $w){
		return $w->maxCount === 0 || $w->generatedCount < $w->maxCount;
	}

	/** 原版 boxValid */
	public static function boxValid(BoundingBox $b){
		return $b->x1 >= $b->x0 && $b->y1 >= $b->y0 && $b->z1 >= $b->z0;
	}

	/**
	 * 原版 StructurePiece::generateBox(source, box, x0..z1, block, edge, skipAir)：
	 * 原版把 block 放在边缘、edge 放在内部，循环顺序是 y/x/z。
	 * 这里自己实现，不依赖框架 generateBox 的参数命名（框架里 id/edge 的语义和原版相反）。
	 */
	protected function genBox($view, BoundingBox $box, $x0, $y0, $z0, $x1, $y1, $z1,
		$blockId, $blockData, $edgeId, $edgeData, $skipAir){
		for($y = $y0; $y <= $y1; ++$y){
			for($x = $x0; $x <= $x1; ++$x){
				for($z = $z0; $z <= $z1; ++$z){
					if($skipAir && $this->getBlock($view, $x, $y, $z, $box) === 0){
						continue;
					}
					$edge = ($y === $y0 || $y === $y1 || $x === $x0 || $x === $x1 || $z === $z0 || $z === $z1);
					$this->placeBlock($view, $edge ? $blockId : $edgeId, $edge ? $blockData : $edgeData,
						$x, $y, $z, $box);
				}
			}
		}
	}

	/** 原版 maybeGenerateBlock：单点按概率放置 */
	protected function maybeGenBlock($view, BoundingBox $box, \vftgen\util\Rng $rng, $probability, $x, $y, $z, $id, $data){
		if($rng->nextFloat() < $probability){
			$this->placeBlock($view, $id, $data, $x, $y, $z, $box);
		}
	}

	/** 原版 SmoothStoneSelector::next */
	protected function pickSmoothStone(\vftgen\util\Rng $rng, $edge){
		if(!$edge){
			return [0, 0];
		}
		$selection = $rng->nextFloat();
		if($selection < 0.2){
			return [self::BLOCK_STONE_BRICK, 2];
		}
		if($selection < 0.5){
			return [self::BLOCK_STONE_BRICK, 1];
		}
		if($selection < 0.55){
			return [self::BLOCK_MONSTER_EGG, 2];
		}
		return [self::BLOCK_STONE_BRICK, 0];
	}

	/**
	 * 原版 generateBox(source, box, x0..z1, skipAir, random, &smoothStoneSelector)。
	 * 循环顺序必须是 y/x/z（原版如此），随机数消耗顺序才一致。
	 */
	protected function genSmoothBox($view, BoundingBox $box, $x0, $y0, $z0, $x1, $y1, $z1, $skipAir, \vftgen\util\Rng $rng){
		for($y = $y0; $y <= $y1; ++$y){
			for($x = $x0; $x <= $x1; ++$x){
				for($z = $z0; $z <= $z1; ++$z){
					if($skipAir && $this->getBlock($view, $x, $y, $z, $box) === 0){
						continue;
					}
					$edge = ($y === $y0 || $y === $y1 || $x === $x0 || $x === $x1 || $z === $z0 || $z === $z1);
					$b = $this->pickSmoothStone($rng, $edge);
					$this->placeBlock($view, $b[0], $b[1], $x, $y, $z, $box);
				}
			}
		}
	}

	/**
	 * 原版 generateMaybeBox：按概率填充，概率判断在点亮/越界判断之前，
	 * 循环顺序 y/x/z。
	 */
	protected function genMaybeBox($view, BoundingBox $box, \vftgen\util\Rng $rng, $probability,
		$x0, $y0, $z0, $x1, $y1, $z1, $id, $edgeId, $skipAir, $brightness = 0){
		for($y = $y0; $y <= $y1; ++$y){
			for($x = $x0; $x <= $x1; ++$x){
				for($z = $z0; $z <= $z1; ++$z){
					if($rng->nextFloat() > $probability){
						continue;
					}
					if($skipAir && $this->getBlock($view, $x, $y, $z, $box) === 0){
						continue;
					}
					if($brightness !== 0 && $this->getBrightness($x, $y, $z, $view) >= $brightness){
						continue;
					}
					if($y === $y0 || $y === $y1 || $x === $x0 || $x === $x1 || $z === $z0 || $z === $z1){
						$this->placeBlock($view, $id, 0, $x, $y, $z, $box);
					}else{
						$this->placeBlock($view, $edgeId, 0, $x, $y, $z, $box);
					}
				}
			}
		}
	}

	/** 楼梯方块（原版 blockShape == 10） */
	private static function isStairs($id){
		return in_array($id, [53, 67, 109, 128, 134, 135, 136, 156, 163, 164, 180], true);
	}

	/** 原版 StructurePiece::getOrientationData(Block*, data)（要塞用到的完整版） */
	public function orientData($blockId, $data){
		if($blockId === \vftgen\util\B::RAIL){
			if($this->orientation === 1 || $this->orientation === 3){
				return $data === 0 ? 1 : 0;
			}
			return $data;
		}
		if($blockId === self::BLOCK_WOODEN_DOOR || $blockId === self::BLOCK_IRON_DOOR){
			if($this->orientation === 0){
				if($data === 0) return 2;
				if($data === 2) return 0;
				return $data;
			}
			if($this->orientation === 1){
				return ($data + 1) & 3;
			}
			if($this->orientation === 3){
				return ($data + 3) & 3;
			}
			return $data;
		}
		if(self::isStairs($blockId)){
			if($this->orientation === 0){
				if($data === 2) return 3;
				if($data === 3) return 2;
			}elseif($this->orientation === 1){
				if($data === 0) return 2;
				if($data === 1) return 3;
				if($data === 2) return 0;
				if($data === 3) return 1;
			}elseif($this->orientation === 3){
				if($data === 0) return 2;
				if($data === 1) return 3;
				if($data === 2) return 1;
				if($data === 3) return 0;
			}
			return $data;
		}
		if($blockId === self::BLOCK_LADDER){
			if($this->orientation === 0){
				if($data === 2) return 3;
				if($data === 3) return 2;
			}elseif($this->orientation === 1){
				if($data === 2) return 4;
				if($data === 3) return 5;
				if($data === 4) return 2;
				if($data === 5) return 3;
			}elseif($this->orientation === 3){
				if($data === 2) return 5;
				if($data === 3) return 4;
				if($data === 4) return 2;
				if($data === 5) return 3;
			}
			return $data;
		}
		if($blockId === self::BLOCK_WOOD_BUTTON || $blockId === 77){
			if($this->orientation === 0){
				if($data === 3) return 4;
				if($data === 4) return 3;
			}elseif($this->orientation === 1){
				if($data === 3) return 1;
				if($data === 4) return 2;
				if($data === 2) return 3;
				if($data === 1) return 4;
			}elseif($this->orientation === 3){
				if($data === 3) return 2;
				if($data === 4) return 1;
				if($data === 2) return 3;
				if($data === 1) return 4;
			}
			return $data;
		}
		if($blockId === 54){ // chest
			$facing = [3, 4, 2, 5];
			$opposite = [2, 3, 0, 1];
			if($this->orientation === 2){
				return $facing[$data & 3];
			}
			if($this->orientation === 0){
				if(($data & 0xFD) === 0){
					return $facing[$opposite[$data]];
				}
				return $facing[$data];
			}
			if($this->orientation === 1){
				if($data === 2) return 4;
				if($data === 0) return 5;
				if($data === 1) return 2;
			}elseif($this->orientation === 3){
				if($data === 2) return 5;
				if($data === 0) return 4;
				if($data === 1) return 2;
			}
			return $data;
		}
		if($blockId === self::BLOCK_TORCH){
			return $this->getTorchData($data);
		}
		return $data;
	}

	/** 原版 randomSmallDoor */
	public function randomSmallDoor(\vftgen\util\Rng $rng){
		switch($rng->nextInt(5)){
			case 2:
				return self::DOOR_WOOD;
			case 3:
				return self::DOOR_GRATES;
			default:
				return self::DOOR_OPENING;
		}
	}

	/** 原版 generateSmallDoor */
	public function generateSmallDoor($view, \vftgen\util\Rng $rng, BoundingBox $box, $type, $x, $y, $z){
		switch($type){
			case self::DOOR_GRATES:
				$this->placeBlock($view, 0, 0, $x + 1, $y, $z, $box);
				$this->placeBlock($view, 0, 0, $x + 1, $y + 1, $z, $box);
				$this->placeBlock($view, self::BLOCK_IRON_BARS, 0, $x, $y, $z, $box);
				$this->placeBlock($view, self::BLOCK_IRON_BARS, 0, $x, $y + 1, $z, $box);
				$this->placeBlock($view, self::BLOCK_IRON_BARS, 0, $x, $y + 2, $z, $box);
				$this->placeBlock($view, self::BLOCK_IRON_BARS, 0, $x + 1, $y + 2, $z, $box);
				$this->placeBlock($view, self::BLOCK_IRON_BARS, 0, $x + 2, $y + 2, $z, $box);
				$this->placeBlock($view, self::BLOCK_IRON_BARS, 0, $x + 2, $y + 1, $z, $box);
				$this->placeBlock($view, self::BLOCK_IRON_BARS, 0, $x + 2, $y, $z, $box);
				return;
			case self::DOOR_IRON:
				$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, $x, $y, $z, $box);
				$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, $x, $y + 1, $z, $box);
				$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, $x, $y + 2, $z, $box);
				$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, $x + 1, $y + 2, $z, $box);
				$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, $x + 2, $y + 2, $z, $box);
				$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, $x + 2, $y + 1, $z, $box);
				$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, $x + 2, $y, $z, $box);
				$this->placeBlock($view, self::BLOCK_IRON_DOOR, 0, $x + 1, $y, $z, $box);
				$this->placeBlock($view, self::BLOCK_WOOD_BUTTON, $this->orientData(self::BLOCK_WOOD_BUTTON, 4),
					$x + 2, $y + 1, $z + 1, $box);
				$this->placeBlock($view, self::BLOCK_WOOD_BUTTON, $this->orientData(self::BLOCK_WOOD_BUTTON, 3),
					$x + 2, $y + 1, $z - 1, $box);
				return;
			case self::DOOR_WOOD:
				$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, $x, $y, $z, $box);
				$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, $x, $y + 1, $z, $box);
				$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, $x, $y + 2, $z, $box);
				$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, $x + 1, $y + 2, $z, $box);
				$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, $x + 2, $y + 2, $z, $box);
				$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, $x + 2, $y + 1, $z, $box);
				$this->placeBlock($view, self::BLOCK_STONE_BRICK, 0, $x + 2, $y, $z, $box);
				$this->placeBlock($view, self::BLOCK_WOODEN_DOOR, 0, $x + 1, $y, $z, $box);
				$this->placeBlock($view, self::BLOCK_WOODEN_DOOR, 8, $x + 1, $y + 1, $z, $box);
				return;
			default:
				$this->genBox($view, $box, $x, $y, $z, $x + 2, $y + 2, $z, 0, 0, 0, 0, false);
				return;
		}
	}

	/** 原版 findAndCreatePieceFactory */
	public function findAndCreatePieceFactory($name, array &$pieces, \vftgen\util\Rng $rng, $x, $y, $z, $direction, $depth){
		switch($name){
			case "Straight":
				return SHStraight::createPiece($pieces, $rng, $x, $y, $z, $direction, $depth);
			case "PrisonHall":
				return SHPrisonHall::createPiece($pieces, $rng, $x, $y, $z, $direction, $depth);
			case "LeftTurn":
				return SHLeftTurn::createPiece($pieces, $rng, $x, $y, $z, $direction, $depth);
			case "RightTurn":
				return SHRightTurn::createPiece($pieces, $rng, $x, $y, $z, $direction, $depth);
			case "RoomCrossing":
				return SHRoomCrossing::createPiece($pieces, $rng, $x, $y, $z, $direction, $depth);
			case "StraightStairsDown":
				return SHStraightStairsDown::createPiece($pieces, $rng, $x, $y, $z, $direction, $depth);
			case "StairsDown":
				return SHStairsDown::createPiece($pieces, $rng, $x, $y, $z, $direction, $depth);
			case "FiveCrossing":
				return SHFiveCrossing::createPiece($pieces, $rng, $x, $y, $z, $direction, $depth);
			case "ChestCorridor":
				return SHChestCorridor::createPiece($pieces, $rng, $x, $y, $z, $direction, $depth);
			case "Library":
				return SHLibrary::createPiece($pieces, $rng, $x, $y, $z, $direction, $depth);
			case "PortalRoom":
				return SHPortalRoom::createPiece($pieces, $rng, $x, $y, $z, $direction, $depth);
		}
		return null;
	}

	/**
	 * 反编译源码把 generatePieceFromSmallDoor 的 Random 参数写成了按值（Random random），
	 * 而同族的 VillagePiece / NetherBridgePiece 都是 Random&。按值会让同一父部件的所有
	 * 子部件从同一随机状态开始（部件类型全一样），要塞可能只剩两三个房间就断掉。
	 * 这里默认按引用语义（与原版游戏、同族结构一致）；改成 true 可复刻按值写法。
	 * @var bool
	 */
	public static $copyRngByValue = false;

	/**
	 * 原版 generatePieceFromSmallDoor。
	 */
	public function generatePieceFromSmallDoor(SHStartPiece $start, array &$pieces, \vftgen\util\Rng $rng,
		$x, $y, $z, $direction, $depth){
		if(self::$copyRngByValue){
			$rng = clone $rng;
		}
		if($start->nextPiece !== ""){
			$piece = $this->findAndCreatePieceFactory($start->nextPiece, $pieces, $rng, $x, $y, $z, $direction, $depth);
			$start->nextPiece = "";
			if($piece !== null){
				return $piece;
			}
		}
		$total = self::getTotalWeight($start->weights);
		if($total <= 0){
			return null;
		}
		$tries = 0;
		while($tries < 5){
			++$tries;
			$remainder = $rng->nextInt($total);
			$size = count($start->weights);
			for($i = 0; $i < $size; ++$i){
				$weight = $start->weights[$i];
				$remainder -= $weight->weight;
				if($remainder < 0){
					if(!self::weightDoPlace($weight, $depth)
						|| ($weight->name === $start->previousPiece && count($start->weights) > 1)){
						break;
					}
					$piece = $this->findAndCreatePieceFactory($weight->name, $pieces, $rng, $x, $y, $z, $direction, $depth);
					if($piece !== null){
						++$weight->generatedCount;
						$start->previousPiece = $weight->name;
						if(!self::weightIsValid($weight)){
							array_splice($start->weights, $i, 1);
						}
						return $piece;
					}
				}
			}
		}
		$box = SHFillerCorridor::findPieceBox($pieces, $rng, $x, $y, $z, $direction);
		if(self::boxValid($box) && $box->y0 > 1){
			return new SHFillerCorridor($depth, $rng, $box, $direction);
		}
		return null;
	}

	/** 原版 generateAndAddPiece */
	public function generateAndAddPiece(SHStartPiece $start, array &$pieces, \vftgen\util\Rng $rng,
		$x, $y, $z, $direction, $depth){
		if($depth > 50){
			return null;
		}
		$near = abs($x - $start->boundingBox->x0) <= 112 && abs($z - $start->boundingBox->z0) <= 112;
		if($near){
			$piece = $this->generatePieceFromSmallDoor($start, $pieces, $rng, $x, $y, $z, $direction, $depth + 1);
			if($piece !== null){
				$pieces[] = $piece;
				$start->pendingChildren[] = $piece;
				return $piece;
			}
		}
		return null;
	}

	/** 原版 generateSmallDoorChildForward */
	public function generateSmallDoorChildForward(SHStartPiece $start, array &$pieces, \vftgen\util\Rng $rng, $x, $y){
		$b = $this->boundingBox;
		switch($this->orientation){
			case 0:
				return $this->generateAndAddPiece($start, $pieces, $rng, $b->x0 + $x, $b->y0 + $y, $b->z1 + 1, 0, $this->pieceType);
			case 1:
				return $this->generateAndAddPiece($start, $pieces, $rng, $b->x0 - 1, $b->y0 + $y, $b->z0 + $x, 1, $this->pieceType);
			case 2:
				return $this->generateAndAddPiece($start, $pieces, $rng, $b->x0 + $x, $b->y0 + $y, $b->z0 - 1, 2, $this->pieceType);
			case 3:
				return $this->generateAndAddPiece($start, $pieces, $rng, $b->x1 + 1, $b->y0 + $y, $b->z0 + $x, 3, $this->pieceType);
		}
		return null;
	}

	/** 原版 generateSmallDoorChildLeft */
	public function generateSmallDoorChildLeft(SHStartPiece $start, array &$pieces, \vftgen\util\Rng $rng, $x, $y){
		$b = $this->boundingBox;
		switch($this->orientation){
			case 0:
			case 2:
				return $this->generateAndAddPiece($start, $pieces, $rng, $b->x0 - 1, $b->y0 + $x, $b->z0 + $y, 1, $this->pieceType);
			case 1:
			case 3:
				return $this->generateAndAddPiece($start, $pieces, $rng, $b->x0 + $y, $b->y0 + $x, $b->z0 - 1, 2, $this->pieceType);
		}
		return null;
	}

	/** 原版 generateSmallDoorChildRight */
	public function generateSmallDoorChildRight(SHStartPiece $start, array &$pieces, \vftgen\util\Rng $rng, $x, $y){
		$b = $this->boundingBox;
		switch($this->orientation){
			case 0:
			case 2:
				return $this->generateAndAddPiece($start, $pieces, $rng, $b->x1 + 1, $b->y0 + $x, $b->z0 + $y, 3, $this->pieceType);
			case 1:
			case 3:
				return $this->generateAndAddPiece($start, $pieces, $rng, $b->x0 + $y, $b->y0 + $x, $b->z1 + 1, 0, $this->pieceType);
		}
		return null;
	}
}
