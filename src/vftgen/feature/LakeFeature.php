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
namespace vftgen\feature;

/**
 * 原版 LakeFeature：16x16x8 的椭球组合，y<4 填液体，y>=4 挖空。
 */
class LakeFeature extends Feature{
	private $block;

	public function __construct($block){
		$this->block = $block;
	}

	private function isEdge($x, $y, $z, array $lake){
		$at = function($xx, $yy, $zz) use ($lake){
			return $lake[($xx * 16 + $zz) * 8 + $yy];
		};
		return !$at($x, $y, $z) && (
			($x < 15 && $at($x + 1, $y, $z)) ||
			($x > 0 && $at($x - 1, $y, $z)) ||
			($z < 15 && $at($x, $y, $z + 1)) ||
			($z > 0 && $at($x, $y, $z - 1)) ||
			($y < 7 && $at($x, $y + 1, $z)) ||
			($y > 0 && $at($x, $y - 1, $z))
		);
	}

	public function place($view, \vftgen\util\Rng $rng, $x, $y, $z){
		$originX = $x - 8;
		$originY = $y;
		$originZ = $z - 8;
		while($originY > 0 && $view->getBlockId($originX, $originY, $originZ) === 0){
			--$originY;
		}
		$originY -= 4;

		$lake = array_fill(0, 16 * 16 * 8, false);
		$ellipsoids = $rng->nextInt(4) + 4;
		for($i = 0; $i < $ellipsoids; ++$i){
			$sizeX = $rng->nextFloat() * 6.0 + 3.0;
			$sizeY = $rng->nextFloat() * 4.0 + 2.0;
			$sizeZ = $rng->nextFloat() * 6.0 + 3.0;
			$halfX = $sizeX / 2.0;
			$halfY = $sizeY / 2.0;
			$halfZ = $sizeZ / 2.0;
			$centerX = $rng->nextFloat() * (16.0 - $sizeX - 2.0 + 1.0 + $halfX);
			$centerY = $rng->nextFloat() * (8.0 - $sizeY - 4.0 + 2.0 + $halfY);
			$centerZ = $rng->nextFloat() * (16.0 - $sizeZ - 2.0 + 1.0 + $halfZ);
			for($lx = 1; $lx < 15; ++$lx){
				for($lz = 1; $lz < 15; ++$lz){
					for($ly = 1; $ly < 7; ++$ly){
						$dx = ($lx - $centerX) / $halfX;
						$dy = ($ly - $centerY) / $halfY;
						$dz = ($lz - $centerZ) / $halfZ;
						if($dx * $dx + $dy * $dy + $dz * $dz < 1.0){
							$lake[($lx * 16 + $lz) * 8 + $ly] = true;
						}
					}
				}
			}
		}

		for($lx = 0; $lx < 16; ++$lx){
			for($lz = 0; $lz < 16; ++$lz){
				for($ly = 0; $ly < 8; ++$ly){
					if(!$this->isEdge($lx, $ly, $lz, $lake)){
						continue;
					}
					$id = $view->getBlockId($originX + $lx, $originY + $ly, $originZ + $lz);
					if($ly >= 4){
						if($id === \vftgen\util\B::STILL_WATER || $id === \vftgen\util\B::FLOWING_WATER || $id === \vftgen\util\B::FLOWING_LAVA){
							return false;
						}
					}else{
						$solid = $id !== 0 && $id !== \vftgen\util\B::STILL_WATER && $id !== \vftgen\util\B::FLOWING_WATER
							&& $id !== \vftgen\util\B::LEAVES && $id !== \vftgen\util\B::LEAVES2 && $id !== \vftgen\util\B::LOG
							&& $id !== \vftgen\util\B::LOG2 && $id !== \vftgen\util\B::TALL_GRASS && $id !== \vftgen\util\B::VINE
							&& $id !== \vftgen\util\B::DANDELION && $id !== \vftgen\util\B::POPPY && $id !== \vftgen\util\B::DEAD_BUSH
							&& $id !== \vftgen\util\B::SUGARCANE && $id !== \vftgen\util\B::CACTUS;
						if(!$solid && $id !== $this->block){
							return false;
						}
					}
				}
			}
		}

		for($lx = 0; $lx < 16; ++$lx){
			for($lz = 0; $lz < 16; ++$lz){
				for($ly = 0; $ly < 8; ++$ly){
					if($lake[($lx * 16 + $lz) * 8 + $ly]){
						$view->setBlock($originX + $lx, $originY + $ly, $originZ + $lz, $ly >= 4 ? 0 : $this->block, 0);
					}
				}
			}
		}
		return true;
	}
}
