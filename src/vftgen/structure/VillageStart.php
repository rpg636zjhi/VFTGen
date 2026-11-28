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
 * 原版 VillageStart.cpp / VillageStart.h。
 */
class VillageStart extends StructureStart{
	/** @var bool */
	public $valid = false;

	public function __construct($biomeSource, \vftgen\util\Rng $rng, $x, $z, $type = 0){
		parent::__construct($x, $z);
		$t = $type;

		// 与原版 VillageStart 的初始化列表顺序一致（随机数消耗顺序敏感）
		$weights = [
			new PieceWeight("SimpleHouse", 4, MathUtil::nextInt($rng, $t + 2, 2 * $t + 4)),
			new PieceWeight("SmallTemple", 20, MathUtil::nextInt($rng, $t, $t + 1)),
			new PieceWeight("BookHouse", 20, MathUtil::nextInt($rng, $t, $t + 2)),
			new PieceWeight("SmallHut", 3, MathUtil::nextInt($rng, $t + 2, 3 * $t + 5)),
			new PieceWeight("PigHouse", 15, MathUtil::nextInt($rng, $t, $t + 2)),
			new PieceWeight("DoubleFarmland", 3, MathUtil::nextInt($rng, $t + 1, $t + 4)),
			new PieceWeight("Farmland", 3, MathUtil::nextInt($rng, $t + 2, 2 * $t + 4)),
			new PieceWeight("Smithy", 15, MathUtil::nextInt($rng, 0, $t + 1)),
			new PieceWeight("TwoRoomHouse", 8, MathUtil::nextInt($rng, $t, 2 * $t + 3)),
		];
		$filtered = [];
		foreach($weights as $weight){
			if($weight->maxCount !== 0){
				$filtered[] = $weight;
			}
		}
		$weights = $filtered;

		$startPiece = new StartPiece($biomeSource, 0, $rng, 16 * $x + 2, 16 * $z + 2, $weights, $type);
		$this->components[] = $startPiece;

		$startPiece->addChildren($startPiece, $this->components, $rng);

		while(!empty($startPiece->pendingForward) || !empty($startPiece->pendingSide)){
			if(empty($startPiece->pendingForward)){
				$index = $rng->nextInt(count($startPiece->pendingSide));
				$piece = $startPiece->pendingSide[$index];
				array_splice($startPiece->pendingSide, $index, 1);
				$piece->addChildren($startPiece, $this->components, $rng);
			}else{
				$index = $rng->nextInt(count($startPiece->pendingForward));
				$piece = $startPiece->pendingForward[$index];
				array_splice($startPiece->pendingForward, $index, 1);
				$piece->addChildren($startPiece, $this->components, $rng);
			}
		}

		$this->calculateBoundingBox();
		$this->valid = true;
	}

	public function isValid(){
		return $this->valid;
	}
}
