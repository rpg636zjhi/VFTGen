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
 * 原版 StartPiece.cpp / StartPiece.h：村庄的起点（井 + 待扩展列表 + 权重）。
 */
class StartPiece extends Well{
	/** @var string 上一个生成的房屋类型名 */
	public $field48 = "";
	/** @var StructurePiece[] 待扩展的支路房屋 */
	public $pendingSide = [];
	/** @var StructurePiece[] 待扩展的街道 */
	public $pendingForward = [];
	/** @var int 村庄类型（0.14.1 恒为 0） */
	public $field76 = 0;
	/** @var PieceWeight[] */
	public $weights = [];
	/** @var \vftgen\biome\BiomeSource */
	public $biomeSource = null;

	public function __construct($biomeSource, $unused, \vftgen\util\Rng $rng, $x, $z, array $pieceWeights, $type = 0){
		parent::__construct(null, 0, $rng, (int) $x, (int) $z);
		$this->weights = $pieceWeights;
		$this->field76 = $type;
		$this->biomeSource = $biomeSource;
		$biomeId = $biomeSource->getBiomeId($x, $z);
		$this->desert = ($biomeId === \vftgen\biome\Biomes::DESERT || $biomeId === \vftgen\biome\Biomes::DESERT_HILLS);
	}

	public function addChildren($start, array &$pieces, \vftgen\util\Rng $rng){
		$bb = $this->boundingBox;
		$this->generateAndAddRoadPiece($start, $pieces, $rng, $bb->x0 - 1, $bb->y1 - 4, $bb->z0 + 1, 1, $this->pieceType);
		$this->generateAndAddRoadPiece($start, $pieces, $rng, $bb->x1 + 1, $bb->y1 - 4, $bb->z0 + 1, 3, $this->pieceType);
		$this->generateAndAddRoadPiece($start, $pieces, $rng, $bb->x0 + 1, $bb->y1 - 4, $bb->z0 - 1, 2, $this->pieceType);
		$this->generateAndAddRoadPiece($start, $pieces, $rng, $bb->x0 + 1, $bb->y1 - 4, $bb->z1 + 1, 0, $this->pieceType);
	}

	public function getBiomeSource(){
		return $this->biomeSource;
	}

	public function &getPieceWeights(){
		return $this->weights;
	}
}
