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
 * 原版 WeighedTreasureItem：带权重的战利品条目。
 * 0.14 的箱子是方块实体，这里的 \vftgen\generator\ChunkView 不管理方块实体，
 * createChest() 目前返回 false（不放战利品），本类保留原版的抽取逻辑以便后续接上。
 */
class WeighedTreasureItem{
	public $weight;
	public $itemId;
	public $minCount;
	public $maxCount;

	public function __construct($itemId, $weight, $minCount, $maxCount){
		$this->itemId = $itemId;
		$this->weight = $weight;
		$this->minCount = $minCount;
		$this->maxCount = $maxCount;
	}

	/** 原版 getRandomItem */
	private static function getRandomItem(\vftgen\util\Rng $rng, array $items){
		$total = 0;
		foreach($items as $entry){
			$total += $entry->weight;
		}
		$remainder = $rng->nextInt($total);
		foreach($items as $entry){
			$remainder -= $entry->weight;
			if($remainder < 0){
				return $entry;
			}
		}
		return null;
	}

	/**
	 * 原版 WeighedTreasureItem::addChestItems。
	 * $container 需要提供 getContainerSize()/setItem($slot, $item)（0.14 的 Container 接口）。
	 * 这里所有战利品物品的最大堆叠都是 64。
	 */
	public static function addChestItems(\vftgen\util\Rng $rng, array $items, $container, $count){
		for($i = 0; $i < $count; ++$i){
			if(empty($items)){
				continue;
			}
			$picked = self::getRandomItem($rng, $items);
			if($picked === null){
				continue;
			}
			$wanted = $picked->minCount + $rng->nextInt($picked->maxCount - $picked->minCount + 1);
			$maxStack = 64;
			if($wanted > $maxStack){
				$placed = 0;
				do{
					$part = $wanted - $placed;
					if($part >= $maxStack){
						$part = $maxStack;
					}
					$placed += $part;
					$container->setItem($rng->nextInt($container->getContainerSize()),
						['id' => $picked->itemId, 'count' => $part]);
				}while($wanted > $placed);
			}else{
				$container->setItem($rng->nextInt($container->getContainerSize()),
					['id' => $picked->itemId, 'count' => $wanted]);
			}
		}
	}
}
