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

/** 原版 StructureStart */
class StructureStart{
	/** @var StructurePiece[] */
	public $components = [];
	/** @var BoundingBox */
	public $boundingBox;
	public $chunkX;
	public $chunkZ;
	/** @var int[] */
	public $processedChunks = [];

	public function __construct($x, $z){
		$this->chunkX = $x;
		$this->chunkZ = $z;
		$this->boundingBox = BoundingBox::emptyBox();
	}

	public function isValid(){
		return !empty($this->components) && $this->boundingBox->isValid();
	}

	public function calculateBoundingBox(){
		$this->boundingBox = BoundingBox::emptyBox();
		foreach($this->components as $piece){
			$b = $piece->boundingBox;
			$this->boundingBox->x0 = min($this->boundingBox->x0, $b->x0);
			$this->boundingBox->y0 = min($this->boundingBox->y0, $b->y0);
			$this->boundingBox->z0 = min($this->boundingBox->z0, $b->z0);
			$this->boundingBox->x1 = max($this->boundingBox->x1, $b->x1);
			$this->boundingBox->y1 = max($this->boundingBox->y1, $b->y1);
			$this->boundingBox->z1 = max($this->boundingBox->z1, $b->z1);
		}
	}

	public function moveBelowSeaLevel(\vftgen\util\Rng $rng, $low){
		$limit = 63 - $low;
		$top = $this->boundingBox->getYSpan() + 1;
		if($top < $limit){
			$top += $rng->nextInt($limit - $top);
		}
		$shift = $top - $this->boundingBox->y1;
		$this->boundingBox->y0 += $shift;
		$this->boundingBox->y1 += $shift;
		foreach($this->components as $piece){
			$piece->boundingBox->y0 += $shift;
			$piece->boundingBox->y1 += $shift;
		}
	}

	public function postProcess($view, \vftgen\util\Rng $rng, BoundingBox $box){
		foreach($this->components as $i => $piece){
			if($piece->boundingBox->intersects($box)){
				if(!$piece->postProcess($view, $rng, $box)){
					unset($this->components[$i]);
				}
			}
		}
		$this->components = array_values($this->components);
	}
}
