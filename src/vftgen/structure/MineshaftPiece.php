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

abstract class MineshaftPiece extends StructurePiece{
	/** @var MineshaftData */
	public $data;

	public function __construct(MineshaftData $data, $type = 0){
		parent::__construct($type);
		$this->data = $data;
	}

	protected function isSupportingBox($x0, $x1, $view, $y, $z){
		$a = [$this->getWorldX($x0, $z), $this->getWorldY($y + 1), $this->getWorldZ($x0, $z)];
		$b = [$this->getWorldX($x1, $z), $this->getWorldY($y + 1), $this->getWorldZ($x1, $z)];
		for($x = min($a[0], $b[0]); $x <= max($a[0], $b[0]); ++$x){
			for($zz = min($a[2], $b[2]); $zz <= max($a[2], $b[2]); ++$zz){
				if($view->getBlockId($x, $a[1], $zz) === 0){
					return false;
				}
			}
		}
		return true;
	}

	public static function createRandomShaftPiece(MineshaftData $data, array &$pieces, \vftgen\util\Rng $rng, $x, $y, $z, $dir, $depth){
		$roll = $rng->nextInt(100);
		if($roll > 79){
			$box = MineshaftCrossing::findCrossing($pieces, $rng, $x, $y, $z, $dir);
			if($box->isValid()){
				return new MineshaftCrossing($data, $depth, $rng, $box, $dir);
			}
		}elseif($roll > 69){
			$box = MineshaftStairs::findStairs($pieces, $rng, $x, $y, $z, $dir);
			if($box->isValid()){
				return new MineshaftStairs($data, $depth, $rng, $box, $dir);
			}
		}else{
			$box = MineshaftCorridor::findCorridorSize($pieces, $rng, $x, $y, $z, $dir);
			if($box->isValid()){
				return new MineshaftCorridor($data, $depth, $rng, $box, $dir);
			}
		}
		return null;
	}

	public static function generateAndAddPiece($start, array &$pieces, \vftgen\util\Rng $rng, $x, $y, $z, $dir, $depth){
		if($depth > 8){
			return null;
		}
		if(abs($x - $start->boundingBox->x0) > 80 || abs($z - $start->boundingBox->z0) > 80){
			return null;
		}
		$piece = self::createRandomShaftPiece($start->data, $pieces, $rng, $x, $y, $z, $dir, $depth + 1);
		if($piece !== null){
			$pieces[] = $piece;
			$piece->addChildren($start, $pieces, $rng);
		}
		return $piece;
	}
}
