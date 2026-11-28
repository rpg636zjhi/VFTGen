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

class MineshaftRoom extends MineshaftPiece{
	/** @var BoundingBox[] */
	public $entrances = [];

	public function __construct(MineshaftData $data, $type = 0, \vftgen\util\Rng $rng = null, $x = 0, $z = 0){
		parent::__construct($data, $type);
		$this->orientation = 255;
		if($rng !== null){
			$maxX = $x + 7 + $rng->nextInt(6);
			$maxY = 54 + $rng->nextInt(6);
			$maxZ = $z + 7 + $rng->nextInt(6);
			$this->boundingBox = new BoundingBox($x, 50, $z, $maxX, $maxY, $maxZ);
		}
	}

	public function postProcess($view, \vftgen\util\Rng $rng, BoundingBox $box){
		if($this->edgesLiquid($view, $box)){
			return false;
		}
		$b = $this->boundingBox;
		$this->generateBox($view, $box, $b->x0, $b->y0, $b->z0, $b->x1, $b->y0, $b->z1, \vftgen\util\B::DIRT, 0, 0, 0, true);
		$this->generateBox($view, $box, $b->x0, $b->y0 + 1, $b->z0, $b->x1, min($b->y0 + 3, $b->y1), $b->z1, 0, 0, 0, 0, false);
		foreach($this->entrances as $e){
			$this->generateBox($view, $box, $e->x0, $e->y1 - 2, $e->z0, $e->x1, $e->y1, $e->z1, 0, 0, 0, 0, false);
		}
		$this->generateUpperHalfSphere($view, $box, $b->x0, $b->y0 + 4, $b->z0, $b->x1, $b->y1, $b->z1, 0, false);
		return true;
	}

	public function addChildren($start, array &$pieces, \vftgen\util\Rng $rng){
		if($rng->nextFloat() > $this->data->probability){
			return;
		}
		$depth = $this->pieceType;
		$b = $this->boundingBox;
		$ySpan = $b->getYSpan() - 3 - 1;
		if($ySpan <= 0){
			$ySpan = 1;
		}
		for($cursor = 0; $cursor < $b->getXSpan(); $cursor += 4){
			$cursor += $rng->nextInt($b->getXSpan());
			if($cursor + 3 > $b->getXSpan()){
				break;
			}
			$piece = MineshaftPiece::generateAndAddPiece($start, $pieces, $rng, $b->x0 + $cursor,
				$b->y0 + $rng->nextInt($ySpan) + 1, $b->z0 - 1, 2, $depth);
			if($piece !== null){
				$this->entrances[] = new BoundingBox($piece->boundingBox->x0, $piece->boundingBox->y0, $b->z0,
					$piece->boundingBox->x1, $piece->boundingBox->y1, $b->z0 + 1);
			}
		}
		for($cursor = 0; $cursor < $b->getXSpan(); $cursor += 4){
			$cursor += $rng->nextInt($b->getXSpan());
			if($cursor + 3 > $b->getXSpan()){
				break;
			}
			$piece = MineshaftPiece::generateAndAddPiece($start, $pieces, $rng, $b->x0 + $cursor,
				$b->y0 + $rng->nextInt($ySpan) + 1, $b->z1 + 1, 0, $depth);
			if($piece !== null){
				$this->entrances[] = new BoundingBox($piece->boundingBox->x0, $piece->boundingBox->y0, $b->z1 - 1,
					$piece->boundingBox->x1, $piece->boundingBox->y1, $b->z1);
			}
		}
		for($cursor = 0; $cursor < $b->getZSpan(); $cursor += 4){
			$cursor += $rng->nextInt($b->getZSpan());
			if($cursor + 3 > $b->getZSpan()){
				break;
			}
			$piece = MineshaftPiece::generateAndAddPiece($start, $pieces, $rng, $b->x0 - 1,
				$b->y0 + $rng->nextInt($ySpan) + 1, $b->z0 + $cursor, 1, $depth);
			if($piece !== null){
				$this->entrances[] = new BoundingBox($b->x0, $piece->boundingBox->y0, $piece->boundingBox->z0,
					$b->x0 + 1, $piece->boundingBox->y1, $piece->boundingBox->z1);
			}
		}
		for($cursor = 0; $cursor < $b->getZSpan(); $cursor += 4){
			$cursor += $rng->nextInt($b->getZSpan());
			if($cursor + 3 > $b->getZSpan()){
				break;
			}
			$piece = MineshaftPiece::generateAndAddPiece($start, $pieces, $rng, $b->x1 + 1,
				$b->y0 + $rng->nextInt($ySpan) + 1, $b->z0 + $cursor, 3, $depth);
			if($piece !== null){
				$this->entrances[] = new BoundingBox($b->x1 - 1, $piece->boundingBox->y0, $piece->boundingBox->z0,
					$b->x1, $piece->boundingBox->y1, $piece->boundingBox->z1);
			}
		}
	}
}
