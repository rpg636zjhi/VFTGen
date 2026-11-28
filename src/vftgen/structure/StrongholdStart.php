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

/** 原版 StrongholdStart：要塞的起始结构。 */
class StrongholdStart extends StructureStart{
	public $valid = false;

	public function __construct($biomeSource, \vftgen\util\Rng $rng, $chunkX, $chunkZ){
		parent::__construct($chunkX, $chunkZ);
		$startPiece = new SHStartPiece(0, $rng, 16 * $chunkX + 2, 16 * $chunkZ + 2);
		$this->components[] = $startPiece;

		$startPiece->weights[] = new PieceWeight("Straight", 40, 0);
		$startPiece->weights[] = new PieceWeight("PrisonHall", 5, 5, 5);
		$startPiece->weights[] = new PieceWeight("LeftTurn", 20, 0);
		$startPiece->weights[] = new PieceWeight("RightTurn", 20, 0);
		$startPiece->weights[] = new PieceWeight("RoomCrossing", 10, 6);
		$startPiece->weights[] = new PieceWeight("StraightStairsDown", 5, 5, 5);
		$startPiece->weights[] = new PieceWeight("StairsDown", 5, 5, 5);
		$startPiece->weights[] = new PieceWeight("FiveCrossing", 5, 4);
		$startPiece->weights[] = new PieceWeight("ChestCorridor", 5, 4);
		$startPiece->weights[] = new PieceWeight("Library", 10, 2, 5);
		$startPiece->weights[] = new PieceWeight("PortalRoom", 10, 1, 6);

		$startPiece->addChildren($startPiece, $this->components, $rng);

		while(!empty($startPiece->pendingChildren)){
			$index = $rng->nextInt(count($startPiece->pendingChildren));
			$piece = $startPiece->pendingChildren[$index];
			array_splice($startPiece->pendingChildren, $index, 1);
			$piece->addChildren($startPiece, $this->components, $rng);
		}

		$this->calculateBoundingBox();
		$this->moveBelowSeaLevel($rng, 5);
		$this->valid = true;
	}

	/** 原版 isValid() const：返回 valid 字段 */
	public function isValid(){
		return $this->valid;
	}
}
