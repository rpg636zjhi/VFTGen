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
 * 原版 SHStartPiece：要塞的起始部件，额外保存待扩展部件和权重表。
 */
class SHStartPiece extends SHStairsDown{
	/** @var StructurePiece[] */
	public $pendingChildren = [];
	/** @var StructurePiece|null */
	public $portalRoom = null;
	public $nextPiece = "";
	public $previousPiece = "";
	/** @var PieceWeight[] */
	public $weights = [];

	public function __construct($pieceType = 0, \vftgen\util\Rng $rng = null, $x = 0, $z = 0){
		parent::__construct($pieceType);
		if($rng === null){
			return;
		}
		$this->initSourceLayout($rng, $x, $z);
	}
}
