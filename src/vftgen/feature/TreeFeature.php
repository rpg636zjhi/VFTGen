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
 * 原版树：TreeFeature 基类 + 各树种变体。
 * 原版对照：world/level/levelgen/feature/{TreeFeature,OakFeature,BirchFeature,SpruceFeature,
 *           PineFeature,JungleTreeFeature,SavannaTreeFeature,RoofTreeFeature,SwampTreeFeature}.cpp
 */
class TreeFeature extends Feature{
	/** @var string */
	private $kind;

	public function __construct($kind){
		$this->kind = $kind;
	}

	/* ------------------------------------------------------------ 公共 */

	protected static function isFreeId($view, $x, $y, $z){
		$id = $view->getBlockId($x, $y, $z);
		return $id === 0 || $id === \vftgen\util\B::LEAVES || $id === \vftgen\util\B::LEAVES2 || $id === \vftgen\util\B::LOG || $id === \vftgen\util\B::LOG2
			|| $id === \vftgen\util\B::GRASS || $id === \vftgen\util\B::DIRT;
	}

	protected static function isSoil($view, $x, $y, $z){
		$id = $view->getBlockId($x, $y, $z);
		return $id === \vftgen\util\B::GRASS || $id === \vftgen\util\B::DIRT || $id === \vftgen\util\B::PODZOL || $id === \vftgen\util\B::MYCELIUM;
	}

	private static function leafId($trunkType){
		return $trunkType === 3 ? [\vftgen\util\B::LEAVES, 3] : ($trunkType === 2 ? [\vftgen\util\B::LEAVES, 2] : ($trunkType === 1 ? [\vftgen\util\B::LEAVES, 1] : [\vftgen\util\B::LEAVES, 0]));
	}

	/** 原版 TreeFeature::_prepareSpawn */
	protected function prepareSpawn($view, $x, $y, $z, $height){
		if($y <= 0 || $y + $height > 127){
			return false;
		}
		if(!self::isSoil($view, $x, $y - 1, $z)){
			return false;
		}
		$maxY = $y + $height + 1;
		for($yy = $y; $yy <= $maxY; ++$yy){
			$r = ($height + $y - 1 > $yy) ? ($yy !== $y ? 1 : 0) : 2;
			for($bx = $x - $r; $bx <= $x + $r; ++$bx){
				for($bz = $z - $r; $bz <= $z + $r; ++$bz){
					if($yy < 0 || $yy >= 128 || !self::isFreeId($view, $bx, $yy, $bz)){
						return false;
					}
				}
			}
		}
		$view->setBlock($x, $y - 1, $z, \vftgen\util\B::DIRT, 0);
		return true;
	}

	/** 原版 _placeBlock：只往空气/树叶里写 */
	protected static function put($view, $x, $y, $z, $id, $data = 0){
		if($y < 0 || $y > 127){
			return;
		}
		$cur = $view->getBlockId($x, $y, $z);
		if($cur === 0 || $cur === \vftgen\util\B::LEAVES || $cur === \vftgen\util\B::LEAVES2 || $cur === \vftgen\util\B::LOG || $cur === \vftgen\util\B::LOG2
			|| $cur === \vftgen\util\B::TALL_GRASS || $cur === \vftgen\util\B::SNOW_LAYER){
			$view->setBlock($x, $y, $z, $id, $data);
		}
	}

	protected static function placeLeaf($view, $x, $y, $z, $trunkType){
		list($id, $data) = self::leafId($trunkType);
		self::put($view, $x, $y, $z, $id, $data);
	}

	/** 原版 _addVine：向下延伸最多 5 格 */
	protected static function addVine($view, $x, $y, $z, $data, \vftgen\util\Rng $rng = null){
		self::put($view, $x, $y, $z, \vftgen\util\B::VINE, $data);
		$yy = $y - 1;
		$count = 5;
		while($view->getBlockId($x, $yy, $z) === 0 && --$count !== 0){
			self::put($view, $x, $yy, $z, \vftgen\util\B::VINE, $data);
			--$yy;
		}
	}

	/** 原版 _placeTrunk（不含倒木的少见分支） */
	protected function placeTrunk($view, \vftgen\util\Rng $rng, $x, $y, $z, $height, $trunkType){
		$logId = \vftgen\util\B::LOG;
		$logData = $trunkType;
		$jungle = ($trunkType === 3);
		$vineChance = $jungle ? 0.33333334 : ($rng->nextInt(12) === 0 ? 1.0 : 0.0);
		for($i = 0; $i < $height; ++$i){
			$cur = $view->getBlockId($x, $y + $i, $z);
			if($cur === 0 || $cur === \vftgen\util\B::LEAVES){
				$view->setBlock($x, $y + $i, $z, $logId, $logData);
				if($vineChance != 0.0){
					foreach([[-1, 0, 2], [1, 0, 8], [0, -1, 1], [0, 1, 4]] as $v){
						if($rng->nextFloat() < $vineChance && $view->getBlockId($x + $v[0], $y + $i, $z + $v[1]) === 0){
							$view->setBlock($x + $v[0], $y + $i, $z + $v[1], \vftgen\util\B::VINE, $v[2]);
						}
					}
				}
			}
		}
	}

	/** 原版 TreeFeature::place(source,pos,random,height) */
	protected function placeBasic($view, \vftgen\util\Rng $rng, $x, $y, $z, $height, $trunkType, $jungleFeatures = false){
		if(!$this->prepareSpawn($view, $x, $y, $z, $height)){
			return false;
		}
		$this->placeTrunk($view, $rng, $x, $y, $z, $height, $trunkType);

		for($yy = $y - 3 + $height; $yy <= $y + $height; ++$yy){
			$level = $yy - ($y + $height);
			$r = 1 - intdiv($level, 2);
			for($bx = $x - $r; $bx <= $x + $r; ++$bx){
				$dx = $bx - $x;
				for($bz = $z - $r; $bz <= $z + $r; ++$bz){
					$dz = $bz - $z;
					if(abs($dx) === $r && abs($dz) === $r && ($rng->nextInt(2) === 0 || $level === 0)){
						continue;
					}
					self::placeLeaf($view, $bx, $yy, $bz, $trunkType);
				}
			}
		}

		if($jungleFeatures){
			for($yy = $y - 3 + $height; $yy <= $y + $height; ++$yy){
				$level = $yy - ($y + $height);
				$r = 2 - intdiv($level, 2);
				for($bx = $x - $r; $bx <= $x + $r; ++$bx){
					for($bz = $z - $r; $bz <= $z + $r; ++$bz){
						if($view->getBlockId($bx, $yy, $bz) !== \vftgen\util\B::LEAVES){
							continue;
						}
						foreach([[-1, 0, 2], [1, 0, 8], [0, -1, 1], [0, 1, 4]] as $v){
							if($rng->nextInt(4) === 0 && $view->getBlockId($bx + $v[0], $yy, $bz + $v[1]) === 0){
								self::addVine($view, $bx + $v[0], $yy, $bz + $v[1], $v[2]);
							}
						}
					}
				}
			}
			if($rng->nextInt(5) === 0 && $height > 5){
				$this->cocoa($view, $rng, $x, $y, $z, $height, $trunkType);
			}
		}

		$view->setBlock($x, $y - 1, $z, \vftgen\util\B::DIRT, 0);
		return true;
	}

	private function cocoa($view, \vftgen\util\Rng $rng, $x, $y, $z, $height, $trunkType){
		$opposite = [2, 3, 0, 1];
		$dx = [0, 0, -1, 1];
		$dz = [-1, 1, 0, 0];
		for($i = 4; $i !== 2; --$i){
			for($j = 0; $j < 4; ++$j){
				if($rng->nextInt($i) === 0){
					$age = $rng->nextInt(3);
					$dir = $opposite[$j];
					$view->setBlock($x + $dx[$dir], $y + ($height - 1 - $i), $z + $dz[$dir], 127, ($age << 2) | $j);
				}
			}
		}
	}

	/* ------------------------------------------------------------ 分派 */

	public function place($view, \vftgen\util\Rng $rng, $x, $y, $z){
		switch($this->kind){
			case 'oak':
				return $this->placeBasic($view, $rng, $x, $y, $z, $rng->nextInt(3) + 5, 0);
			case 'birch':
				return $this->placeBasic($view, $rng, $x, $y, $z, $rng->nextInt(3) + 5, 2);
			case 'tallBirch':
				return $this->placeBasic($view, $rng, $x, $y, $z, $rng->nextInt(3) + 5 + $rng->nextInt(7), 2);
			case 'jungle':
				return $this->placeBasic($view, $rng, $x, $y, $z, $rng->nextInt(7) + 4, 3, true);
			case 'megaJungle':
				return $this->placeBasic($view, $rng, $x, $y, $z, 10 + $rng->nextInt(12), 3, true);
			case 'big':
				return $this->placeBasic($view, $rng, $x, $y, $z, 7 + $rng->nextInt(4), 0);
			case 'spruce':
				return $this->placeSpruce($view, $rng, $x, $y, $z);
			case 'pine':
				return $this->placeSpruce($view, $rng, $x, $y, $z);
			case 'megaPine':
			case 'megaSpruce':
				return $this->placeSpruce($view, $rng, $x, $y, $z, 2);
			case 'savanna':
				return $this->placeSavanna($view, $rng, $x, $y, $z);
			case 'roof':
				return $this->placeRoof($view, $rng, $x, $y, $z);
			case 'swamp':
				return $this->placeSwamp($view, $rng, $x, $y, $z);
		}
		return $this->placeBasic($view, $rng, $x, $y, $z, $rng->nextInt(3) + 5, 0);
	}

	/* ------------------------------------------------------------ 云杉 */

	private function placeSpruce($view, \vftgen\util\Rng $rng, $x, $y, $z, $extra = 0){
		$height = $rng->nextInt(4) + 6 + $extra;
		if(!$this->prepareSpawn($view, $x, $y, $z, $height)){
			return false;
		}
		$crown = $rng->nextInt(2) + 1;
		$cap = $rng->nextInt(2) + 2;
		$this->placeTrunk($view, $rng, $x, $y, $z, $height - $rng->nextInt(3), 1);
		$radius = $rng->nextInt(2);
		$state = 1;
		$reset = 0;
		$lastLayer = $height - $crown;
		for($layer = 0; $layer <= $lastLayer; ++$layer){
			$yy = $y + $height - $layer;
			for($bx = $x - $radius; $bx <= $x + $radius; ++$bx){
				$dx = $bx - $x;
				for($bz = $z - $radius; $bz <= $z + $radius; ++$bz){
					$dz = $bz - $z;
					if(abs($dx) === $radius && abs($dz) === $radius && $radius > 0){
						continue;
					}
					self::placeLeaf($view, $bx, $yy, $bz, 1);
				}
			}
			if($radius >= $state){
				$radius = $reset;
				$reset = 1;
				++$state;
				if($state > $cap){
					$state = $cap;
				}
			}else{
				++$radius;
			}
		}
		return true;
	}

	/* ------------------------------------------------------------ 金合欢 */

	private function placeSavanna($view, \vftgen\util\Rng $rng, $x, $y, $z){
		$height = $rng->nextInt(3) + $rng->nextInt(3) + 5;
		if(!$this->prepareSpawn($view, $x, $y, $z, $height) || $y >= 128 - $height - 1){
			return false;
		}
		$view->setBlock($x, $y - 1, $z, \vftgen\util\B::DIRT, 0);
		$dirs = [[0, -1], [0, 1], [-1, 0], [1, 0]];
		$dir = $rng->nextInt(4);
		$bendStart = $height - $rng->nextInt(4) - 1;
		$bendCount = 3 - $rng->nextInt(3);
		$tx = $x; $tz = $z; $top = 0;
		for($i = 0; $i < $height; ++$i){
			if($i >= $bendStart && $bendCount > 0){
				$tx += $dirs[$dir][0];
				$tz += $dirs[$dir][1];
				--$bendCount;
			}
			$yy = $y + $i;
			$cur = $view->getBlockId($tx, $yy, $tz);
			if($cur === 0 || $cur === \vftgen\util\B::LEAVES || $cur === \vftgen\util\B::LEAVES2){
				$top = $yy;
				$view->setBlock($tx, $yy, $tz, \vftgen\util\B::LOG2, 0);
			}
		}
		$leaf = [\vftgen\util\B::LEAVES2, 0];
		$put = function($bx, $by, $bz) use ($view, $leaf){
			$id = $view->getBlockId($bx, $by, $bz);
			if($id === 0 || $id === \vftgen\util\B::LEAVES || $id === \vftgen\util\B::LEAVES2){
				$view->setBlock($bx, $by, $bz, $leaf[0], $leaf[1]);
			}
		};
		for($dx = -1; $dx <= 1; ++$dx){
			for($dz = -1; $dz <= 1; ++$dz){
				$put($tx + $dx, $top + 1, $tz + $dz);
			}
		}
		$put($tx + 2, $top + 1, $tz);
		$put($tx - 2, $top + 1, $tz);
		$put($tx, $top + 1, $tz + 2);
		$put($tx, $top + 1, $tz - 2);
		for($dx = -3; $dx <= 3; ++$dx){
			for($dz = -3; $dz <= 3; ++$dz){
				if(abs($dx) === 3 && abs($dz) === 3){
					continue;
				}
				$put($tx + $dx, $top, $tz + $dz);
			}
		}
		return true;
	}

	/* ------------------------------------------------------------ 深色橡木 */

	private function placeRoof($view, \vftgen\util\Rng $rng, $x, $y, $z){
		$height = $rng->nextInt(3) + 6;
		if(!$this->prepareSpawn($view, $x, $y, $z, $height + 2)){
			return false;
		}
		// 2x2 树干
		for($dx = 0; $dx <= 1; ++$dx){
			for($dz = 0; $dz <= 1; ++$dz){
				$view->setBlock($x + $dx, $y - 1, $z + $dz, \vftgen\util\B::DIRT, 0);
				for($yy = 0; $yy < $height; ++$yy){
					$view->setBlock($x + $dx, $y + $yy, $z + $dz, \vftgen\util\B::LOG2, 1);
				}
			}
		}
		$top = [$x, $y + $height, $z];
		for($dy = -2; $dy <= 1; ++$dy){
			$r = $dy <= -1 ? 2 : 1;
			for($dx = -$r; $dx <= $r; ++$dx){
				for($dz = -$r; $dz <= $r; ++$dz){
					self::put($view, $x + $dx, $top[1] + $dy, $z + $dz, \vftgen\util\B::LEAVES2, 1);
					self::put($view, $x + 1 + $dx, $top[1] + $dy, $z + $dz, \vftgen\util\B::LEAVES2, 1);
					self::put($view, $x + $dx, $top[1] + $dy, $z + 1 + $dz, \vftgen\util\B::LEAVES2, 1);
					self::put($view, $x + 1 + $dx, $top[1] + $dy, $z + 1 + $dz, \vftgen\util\B::LEAVES2, 1);
				}
			}
		}
		// 上层树冠
		for($dx = -3; $dx <= 4; ++$dx){
			for($dz = -3; $dz <= 4; ++$dz){
				if(abs($dx) >= 3 && abs($dz) >= 3){
					continue;
				}
				self::put($view, $x + $dx, $top[1], $z + $dz, \vftgen\util\B::LEAVES2, 1);
			}
		}
		// 藤蔓
		for($i = 0; $i < 40; ++$i){
			$bx = $x + $rng->nextInt(8) - 4;
			$bz = $z + $rng->nextInt(8) - 4;
			$by = $top[1] - $rng->nextInt(4);
			if($view->getBlockId($bx, $by, $bz) === 0){
				self::addVine($view, $bx, $by, $bz, [1, 4, 2, 8][$rng->nextInt(4)]);
			}
		}
		return true;
	}

	/* ------------------------------------------------------------ 沼泽 */

	private function placeSwamp($view, \vftgen\util\Rng $rng, $x, $y, $z){
		$height = $rng->nextInt(4) + 5;
		$wy = $y;
		while($view->getBlockId($x, $wy - 1, $z) === \vftgen\util\B::STILL_WATER || $view->getBlockId($x, $wy - 1, $z) === \vftgen\util\B::FLOWING_WATER){
			--$wy;
		}
		if($wy <= 0 || $wy + $height > 127){
			return false;
		}
		if(!self::isSoil($view, $x, $wy - 1, $z)){
			return false;
		}
		$view->setBlock($x, $wy - 1, $z, \vftgen\util\B::DIRT, 0);
		for($i = 0; $i < $height; ++$i){
			$view->setBlock($x, $wy + $i, $z, \vftgen\util\B::LOG, 0);
		}
		$top = $wy + $height;
		for($dy = -3; $dy <= 0; ++$dy){
			$r = $dy <= -2 ? 2 : 1;
			for($dx = -$r; $dx <= $r; ++$dx){
				for($dz = -$r; $dz <= $r; ++$dz){
					if($view->getBlockId($x + $dx, $top + $dy, $z + $dz) === 0){
						$view->setBlock($x + $dx, $top + $dy, $z + $dz, \vftgen\util\B::LEAVES, 0);
					}
				}
			}
		}
		for($i = 0; $i < 6; ++$i){
			$vx = $x + $rng->nextInt(6) - 3;
			$vz = $z + $rng->nextInt(6) - 3;
			$vy = $wy + 1 + $rng->nextInt($height);
			if($view->getBlockId($vx, $vy, $vz) === 0){
				self::addVine($view, $vx, $vy, $vz, [1, 4, 2, 8][$rng->nextInt(4)]);
			}
		}
		return true;
	}
}
