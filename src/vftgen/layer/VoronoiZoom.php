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
namespace vftgen\layer;

class VoronoiZoom extends Layer{
	public function __construct($seed, $parent){
		parent::__construct($seed, $parent);
	}

	public function fillArea($data, $x, $z, $width, $height){
		$x -= 2;
		$z -= 2;
		$parentX = $x >> 2;
		$parentZ = $z >> 2;
		$parentWidth = ($width >> 2) + 2;
		$parentHeight = ($height >> 2) + 2;
		$this->parent->fillArea($data, $parentX, $parentZ, $parentWidth, $parentHeight);
		$this->render($data, $x, $z, $width, $height, $data->a, $parentX, $parentZ, $parentWidth, $parentHeight);
	}

	/**
	 * 用已经算好的 1:4 群系网格直接做 VoronoiZoom。
	 * @param int[] $grid 网格数据（行优先，宽度 $gridW）
	 */
	public function fillAreaRaw($data, $x, $z, $width, $height, array $grid, $gridX, $gridZ, $gridW){
		$x -= 2;
		$z -= 2;
		$parentX = $x >> 2;
		$parentZ = $z >> 2;
		$parentWidth = ($width >> 2) + 2;
		$parentHeight = ($height >> 2) + 2;
		if($parentX < $gridX || $parentZ < $gridZ || $parentX + $parentWidth > $gridX + $gridW){
			// 网格不够大时退回正常路径
			$this->parent->fillArea($data, $parentX, $parentZ, $parentWidth, $parentHeight);
			$g = $data->a;
		}else{
			$g = [];
			for($zz = 0; $zz < $parentHeight; ++$zz){
				$row = ($parentZ - $gridZ + $zz) * $gridW + ($parentX - $gridX);
				for($xx = 0; $xx < $parentWidth; ++$xx){
					$g[$xx + $zz * $parentWidth] = $grid[$row + $xx];
				}
			}
		}
		$this->render($data, $x, $z, $width, $height, $g, $parentX, $parentZ, $parentWidth, $parentHeight);
	}

	private function render($data, $x, $z, $width, $height, array $a, $parentX, $parentZ, $parentWidth, $parentHeight){

		$tempWidth = ($parentWidth - 1) << 2;
		$temp = array_fill(0, max(1, $tempWidth * max(1, ($parentHeight - 1) << 2)), 0);
		$lastRow = $parentHeight - 1;
		if($lastRow !== 0){
			for($row = 0; $row < $lastRow; ++$row){
				$topLeft = $a[$row * $parentWidth];
				$bottomLeft = $a[($row + 1) * $parentWidth];
				for($col = 0; $col < $parentWidth - 1; ++$col){
					$qx = ($col + $parentX) << 2;
					$qz = ($row + $parentZ) << 2;
					$this->initRandom($qx, $qz);
					$topLeftX = ($this->nextRandom(1024) / 1024.0 - 0.5) * 3.6;
					$topLeftZ = ($this->nextRandom(1024) / 1024.0 - 0.5) * 3.6;
					$this->initRandom($qx + 4, $qz);
					$topRightX = ($this->nextRandom(1024) / 1024.0 - 0.5) * 3.6 + 4.0;
					$topRightZ = ($this->nextRandom(1024) / 1024.0 - 0.5) * 3.6;
					$this->initRandom($qx, $qz + 4);
					$bottomLeftX = ($this->nextRandom(1024) / 1024.0 - 0.5) * 3.6;
					$bottomLeftZ = ($this->nextRandom(1024) / 1024.0 - 0.5) * 3.6 + 4.0;
					$this->initRandom($qx + 4, $qz + 4);
					$bottomRightX = ($this->nextRandom(1024) / 1024.0 - 0.5) * 3.6 + 4.0;
					$bottomRightZ = ($this->nextRandom(1024) / 1024.0 - 0.5) * 3.6 + 4.0;

					$topRight = $a[$col + 1 + $row * $parentWidth] & 255;
					$bottomRight = $a[$col + 1 + ($row + 1) * $parentWidth] & 255;
					for($dz = 0; $dz < 4; ++$dz){
						$index = (($row << 2) + $dz) * $tempWidth + ($col << 2);
						$fz = (float) $dz;
						for($dx = 0; $dx < 4; ++$dx){
							$fx = (float) $dx;
							$toTopLeft = ($fz - $topLeftZ) * ($fz - $topLeftZ) + ($fx - $topLeftX) * ($fx - $topLeftX);
							$toTopRight = ($fz - $topRightZ) * ($fz - $topRightZ) + ($fx - $topRightX) * ($fx - $topRightX);
							$toBottomLeft = ($fz - $bottomLeftZ) * ($fz - $bottomLeftZ) + ($fx - $bottomLeftX) * ($fx - $bottomLeftX);
							$toBottomRight = ($fz - $bottomRightZ) * ($fz - $bottomRightZ) + ($fx - $bottomRightX) * ($fx - $bottomRightX);
							if($toTopLeft < $toTopRight && $toTopLeft < $toBottomLeft && $toTopLeft < $toBottomRight){
								$temp[$index++] = $topLeft;
							}elseif($toTopRight < $toTopLeft && $toTopRight < $toBottomLeft && $toTopRight < $toBottomRight){
								$temp[$index++] = $topRight;
							}elseif($toBottomLeft < $toTopLeft && $toBottomLeft < $toTopRight && $toBottomLeft < $toBottomRight){
								$temp[$index++] = $bottomLeft;
							}else{
								$temp[$index++] = $bottomRight;
							}
						}
					}
					$topLeft = $topRight;
					$bottomLeft = $bottomRight;
				}
			}
		}
		for($row = 0; $row < $height; ++$row){
			$src = ($row + ($z & 3)) * $tempWidth + ($x & 3);
			for($col = 0; $col < $width; ++$col){
				$data->b[$row * $width + $col] = $temp[$src + $col];
			}
		}
		$data->swap();
	}
}

/**
 * 层的组装顺序，原版 Layer::getDefaultLayers。
 */
