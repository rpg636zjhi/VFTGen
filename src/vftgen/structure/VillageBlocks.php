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
 * 原版 VillagePieceBlocks.h 里引用的方块 id（0.14.1 的数值）。
 * 只放 \vftgen\util\B.php 里没有的 / 村庄专用的方块。
 */
final class VillageBlocks{
	const AIR = 0;
	const STONE = 1;
	const GRASS = 2;
	const DIRT = 3;
	const COBBLESTONE = 4;
	const PLANKS = 5;
	const FLOWING_WATER = 8;
	const STILL_WATER = 9;
	const FLOWING_LAVA = 11;
	const SAND = 12;
	const LOG = 17;
	const SANDSTONE = 24;
	const WOOL = 35;
	const DOUBLE_STONE_SLAB = 43;
	const STONE_SLAB = 44;
	const BOOKSHELF = 47;
	const TORCH = 50;
	const OAK_STAIRS = 53;
	const CHEST = 54;
	const WORKBENCH = 58;
	const WHEAT = 59;
	const FARMLAND = 60;
	const FURNACE = 61;
	const WOODEN_DOOR = 64;
	const LADDER = 65;
	const STONE_STAIRS = 67;
	const FENCE = 85;
	const IRON_FENCE = 101;
	const GLASS_PANE = 102;
	const SANDSTONE_STAIRS = 128;
	const CARROT = 141;
	const POTATO = 142;
	const LOG2 = 162;
	const WOOL_CARPET = 171;
	const GRASS_PATH = 198;
	const BEETROOT = 244;
}
