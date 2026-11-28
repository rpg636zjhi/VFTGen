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

/** 原版 BoundingBox */
class BoundingBox{
	public $x0 = 0;
	public $y0 = 0;
	public $z0 = 0;
	public $x1 = 0;
	public $y1 = 0;
	public $z1 = 0;

	public function __construct($x0 = 0, $y0 = 0, $z0 = 0, $x1 = 0, $y1 = 0, $z1 = 0){
		$this->x0 = $x0; $this->y0 = $y0; $this->z0 = $z0;
		$this->x1 = $x1; $this->y1 = $y1; $this->z1 = $z1;
	}

	public static function emptyBox(){
		return new BoundingBox(0x7FFFFFFF, 0x7FFFFFFF, 0x7FFFFFFF, -0x7FFFFFFF, -0x7FFFFFFF, -0x7FFFFFFF);
	}

	public function isValid(){
		return $this->x1 >= $this->x0 && $this->y1 >= $this->y0 && $this->z1 >= $this->z0;
	}

	public function getXSpan(){ return $this->x1 - $this->x0 + 1; }
	public function getYSpan(){ return $this->y1 - $this->y0 + 1; }
	public function getZSpan(){ return $this->z1 - $this->z0 + 1; }

	public function isInside($x, $y, $z){
		return $x >= $this->x0 && $x <= $this->x1 && $y >= $this->y0 && $y <= $this->y1
			&& $z >= $this->z0 && $z <= $this->z1;
	}

	public function intersects($o){
		return $this->x1 >= $o->x0 && $this->x0 <= $o->x1 && $this->z1 >= $o->z0 && $this->z0 <= $o->z1
			&& $this->y1 >= $o->y0 && $this->y0 <= $o->y1;
	}

	public static function orientBox($x, $y, $z, $offX, $offY, $offZ, $width, $height, $depth, $orientation){
		switch($orientation){
			case 2:
				return new BoundingBox($x + $offX, $y + $offY, $z - $depth + 1 + $offZ, $x + $width - 1 + $offX,
					$y + $height - 1 + $offY, $z + $offZ);
			case 1:
				return new BoundingBox($x - $depth + 1 + $offZ, $y + $offY, $z + $offX, $x + $offZ,
					$y + $height - 1 + $offY, $z + $width - 1 + $offX);
			case 3:
				return new BoundingBox($x + $offZ, $y + $offY, $z + $offX, $x + $depth - 1 + $offZ,
					$y + $height - 1 + $offY, $z + $width - 1 + $offX);
			case 0:
			default:
				return new BoundingBox($x + $offX, $y + $offY, $z + $offZ, $x + $width - 1 + $offX,
					$y + $height - 1 + $offY, $z + $depth - 1 + $offZ);
		}
	}
}
