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

class MineshaftCorridor extends MineshaftPiece{
	public $hasRails = false;
	public $hasSpiders = false;
	public $spiderSpawnerPlaced = false;
	public $corridorLength = 0;

	public function __construct(MineshaftData $data, $type = 0, \vftgen\util\Rng $rng = null, BoundingBox $box = null, $orientation = 0){
		parent::__construct($data, $type);
		if($rng === null || $box === null){
			return;
		}
		$this->orientation = $orientation;
		$this->boundingBox = $box;
		$this->hasRails = $rng->nextInt(3) === 0;
		$this->hasSpiders = !$this->hasRails && $rng->nextInt(23) === 0 && $box->y1 <= 49;
		if(($orientation & ~2) === 0){
			$this->corridorLength = intdiv($box->z1 - $box->z0 + 1, 5);
		}else{
			$this->corridorLength = intdiv($box->x1 - $box->x0 + 1, 5);
		}
	}

	public static function findCorridorSize(array $pieces, \vftgen\util\Rng $rng, $x, $y, $z, $orientation){
		$box = new BoundingBox($x, $y, $z, $x, $y + 2, $z);
		$count = $rng->nextInt(3) + 2;
		for(; $count > 0; --$count){
			$length = $count * 5;
			switch($orientation){
				case 2:
					$box->x1 = $x + 2;
					$box->z0 = $z - ($length - 1);
					break;
				case 0:
					$box->x1 = $x + 2;
					$box->z1 = $z + ($length - 1);
					break;
				case 1:
					$box->x0 = $x - ($length - 1);
					$box->z1 = $z + 2;
					break;
				case 3:
					$box->x1 = $x + ($length - 1);
					$box->z1 = $z + 2;
					break;
			}
			if(StructurePiece::findCollisionPiece($pieces, $box) === null){
				break;
			}
		}
		return $count > 0 ? $box : BoundingBox::emptyBox();
	}

	private function placeCobWeb($view, BoundingBox $box, \vftgen\util\Rng $rng, $chance, $x, $y, $z){
		if($this->getBrightness($x, $y, $z, $view) <= 7){
			$this->generateMaybeBlock($view, $box, $rng, $chance, $x, $y, $z - 1, 30, 0);
		}
	}

	private function generateMaybeBlock($view, BoundingBox $box, \vftgen\util\Rng $rng, $chance, $x, $y, $z, $id, $data){
		if($rng->nextFloat() < $chance){
			$this->placeBlock($view, $id, $data, $x, $y, $z, $box);
		}
	}

	private function placeSupport($view, BoundingBox $box, $x0, $y0, $z0, $y1, $x1, \vftgen\util\Rng $rng){
		if(!$this->isSupportingBox($x0, $x1, $view, $y1, $z0)){
			return;
		}
		$this->generateBox($view, $box, $x0, $y0, $z0, $x0, $y1 - 1, $z0, 85, $this->data->fenceData, 0, 0, false);
		$this->generateBox($view, $box, $x1, $y0, $z0, $x1, $y1 - 1, $z0, 85, $this->data->fenceData, 0, 0, false);
		if($rng->nextInt(4) === 0){
			$this->generateBox($view, $box, $x0, $y1, $z0, $x0, $y1, $z0, 5, $this->data->plankData, 0, 0, false);
			$this->generateBox($view, $box, $x1, $y1, $z0, $x1, $y1, $z0, 5, $this->data->plankData, 0, 0, false);
		}else{
			$this->generateBox($view, $box, $x0, $y1, $z0, $x1, $y1, $z0, 5, $this->data->plankData, 0, 0, false);
			$tx = $x0 + 1;
			$this->generateMaybeBlock($view, $box, $rng, 0.05, $tx, $y1, $z0 - 1, 50, $this->getTorchData(2));
			$this->generateMaybeBlock($view, $box, $rng, 0.05, $tx, $y1, $z0 + 1, 50, $this->getTorchData(0));
		}
	}

	public function postProcess($view, \vftgen\util\Rng $rng, BoundingBox $box){
		if($this->edgesLiquid($view, $box)){
			return false;
		}
		$zMax = 5 * $this->corridorLength - 1;
		$this->generateBox($view, $box, 0, 0, 0, 2, 1, $zMax, 0, 0, 0, 0, false);
		$this->generateMaybeBox($view, $box, $rng, 0.8, 0, 2, 0, 2, 2, $zMax, 0, 0, false, 0);
		if($this->hasSpiders){
			$this->generateMaybeBox($view, $box, $rng, 0.6, 0, 0, 0, 2, 1, $zMax, 30, 0, false, 8);
		}
		if($this->corridorLength > 0){
			$index = 0;
			$z = 2;
			while($index < $this->corridorLength){
				$this->placeSupport($view, $box, 0, 0, $z, 2, 2, $rng);
				$this->placeCobWeb($view, $box, $rng, 0.1, 0, 2, $z);
				$this->placeCobWeb($view, $box, $rng, 0.1, 2, 2, $z - 1);
				$this->placeCobWeb($view, $box, $rng, 0.1, 0, 2, $z + 1);
				$this->placeCobWeb($view, $box, $rng, 0.1, 2, 2, $z + 1);
				$this->placeCobWeb($view, $box, $rng, 0.05, 0, 2, 5 * $index);
				$this->placeCobWeb($view, $box, $rng, 0.05, 2, 2, 5 * $index);
				$this->placeCobWeb($view, $box, $rng, 0.05, 0, 2, $z + 2);
				$this->placeCobWeb($view, $box, $rng, 0.05, 2, 2, $z + 2);
				if($this->hasSpiders && !$this->spiderSpawnerPlaced){
					$worldY = $this->getWorldY(0);
					$sz = $rng->nextInt(3) + $z - 1;
					$worldX = $this->getWorldX(1, $sz);
					$worldZ = $this->getWorldZ(1, $sz);
					if($worldX >= $box->x0 && $worldX <= $box->x1 && $worldZ >= $box->z0 && $worldZ <= $box->z1
						&& $worldY >= $box->y0 && $worldY <= $box->y1){
						$this->spiderSpawnerPlaced = true;
						$view->setBlock($worldX, $worldY, $worldZ, 52, 0);
					}
				}
				++$index;
				$z += 5;
			}
		}
		for($x = 0; $x !== 3; ++$x){
			for($z = 0; $z <= $zMax; ++$z){
				$id = $this->getBlock($view, $x, -1, $z, $box);
				if($id === 0){
					$this->placeBlock($view, 5, $this->data->plankData, $x, -1, $z, $box);
				}
			}
		}
		if($this->hasRails){
			for($z = 0; $z <= $zMax; ++$z){
				$id = $this->getBlock($view, 1, -1, $z, $box);
				if($id !== 0){
					$chance = 0.7;
					$railData = $this->getOrientationData(66, 0);
					$this->generateMaybeBlock($view, $box, $rng, $chance, 1, 0, $z, 66, $railData);
				}
			}
		}
		return true;
	}

	public function addChildren($start, array &$pieces, \vftgen\util\Rng $rng){
		$depth = $this->pieceType;
		$r = $rng->nextInt(4);
		$b = $this->boundingBox;
		switch($this->orientation){
			case 2:
				if($r <= 1){
					MineshaftPiece::generateAndAddPiece($start, $pieces, $rng, $b->x0, $b->y0 - 1 + $rng->nextInt(3), $b->z0 - 1, 2, $depth);
				}elseif($r === 2){
					MineshaftPiece::generateAndAddPiece($start, $pieces, $rng, $b->x0 - 1, $b->y0 - 1 + $rng->nextInt(3), $b->z0, 1, $depth);
				}else{
					MineshaftPiece::generateAndAddPiece($start, $pieces, $rng, $b->x1 + 1, $b->y0 - 1 + $rng->nextInt(3), $b->z0, 3, $depth);
				}
				break;
			case 0:
				if($r <= 1){
					MineshaftPiece::generateAndAddPiece($start, $pieces, $rng, $b->x0, $b->y0 - 1 + $rng->nextInt(3), $b->z1 + 1, 0, $depth);
				}elseif($r === 2){
					MineshaftPiece::generateAndAddPiece($start, $pieces, $rng, $b->x0 - 1, $b->y0 - 1 + $rng->nextInt(3), $b->z1 - 3, 1, $depth);
				}else{
					MineshaftPiece::generateAndAddPiece($start, $pieces, $rng, $b->x1 + 1, $b->y0 - 1 + $rng->nextInt(3), $b->z1 - 3, 3, $depth);
				}
				break;
			case 1:
				if($r <= 1){
					MineshaftPiece::generateAndAddPiece($start, $pieces, $rng, $b->x0 - 1, $b->y0 - 1 + $rng->nextInt(3), $b->z0, 1, $depth);
				}elseif($r === 2){
					MineshaftPiece::generateAndAddPiece($start, $pieces, $rng, $b->x0, $b->y0 - 1 + $rng->nextInt(3), $b->z0 - 1, 2, $depth);
				}else{
					MineshaftPiece::generateAndAddPiece($start, $pieces, $rng, $b->x0, $b->y0 - 1 + $rng->nextInt(3), $b->z1 + 1, 0, $depth);
				}
				break;
			case 3:
				if($r <= 1){
					MineshaftPiece::generateAndAddPiece($start, $pieces, $rng, $b->x1 + 1, $b->y0 - 1 + $rng->nextInt(3), $b->z0, 3, $depth);
				}elseif($r === 2){
					MineshaftPiece::generateAndAddPiece($start, $pieces, $rng, $b->x1 - 3, $b->y0 - 1 + $rng->nextInt(3), $b->z0 - 1, 2, $depth);
				}else{
					MineshaftPiece::generateAndAddPiece($start, $pieces, $rng, $b->x1 - 3, $b->y0 - 1 + $rng->nextInt(3), $b->z1 + 1, 0, $depth);
				}
				break;
		}
		if($depth <= 7){
			if($this->orientation === 0 || $this->orientation === 2){
				for($z = $b->z0 + 3; $z + 3 <= $b->z1; $z += 5){
					$rr = $rng->nextInt(5);
					if($rr === 0){
						MineshaftPiece::generateAndAddPiece($start, $pieces, $rng, $b->x0 - 1, $b->y0, $z, 1, $depth + 1);
					}elseif($rr === 1){
						MineshaftPiece::generateAndAddPiece($start, $pieces, $rng, $b->x1 + 1, $b->y0, $z, 3, $depth + 1);
					}
				}
			}else{
				for($x = $b->x0 + 3; $x + 3 <= $b->x1; $x += 5){
					$rr = $rng->nextInt(5);
					if($rr === 0){
						MineshaftPiece::generateAndAddPiece($start, $pieces, $rng, $x, $b->y0, $b->z0 - 1, 2, $depth + 1);
					}elseif($rr === 1){
						MineshaftPiece::generateAndAddPiece($start, $pieces, $rng, $x, $b->y0, $b->z1 + 1, 0, $depth + 1);
					}
				}
			}
		}
	}
}
