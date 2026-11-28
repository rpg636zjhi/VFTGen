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

namespace vftgen;

use pocketmine\event\level\ChunkPopulateEvent;
use pocketmine\event\Listener;
use pocketmine\nbt\NBT;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\IntTag;
use pocketmine\nbt\tag\ListTag;
use pocketmine\nbt\tag\StringTag;
use pocketmine\tile\Tile;

/**
 * 工作线程生成结构时把箱子内容写进队列文件，主线程在区块装饰完成后
 * 给箱子方块补上方块实体和战利品。
 */
class LootListener implements Listener{
	private $plugin;

	public function __construct(Main $plugin){
		$this->plugin = $plugin;
	}

	public function onChunkPopulate(ChunkPopulateEvent $event){
		$path = \vftgen\util\VFTGenConfig::$data["_lootQueue"] ?? null;
		if($path === null || !is_file($path) || filesize($path) === 0){
			return;
		}
		$chunk = $event->getChunk();
		$cx = $chunk->getX();
		$cz = $chunk->getZ();

		$handle = fopen($path, "c+");
		if($handle === false){
			return;
		}
		flock($handle, LOCK_EX);
		$content = stream_get_contents($handle);
		$lines = $content === "" ? [] : explode("\n", $content);
		$remaining = [];
		$filled = 0;
		foreach($lines as $line){
			$line = trim($line);
			if($line === ""){
				continue;
			}
			$data = json_decode($line, true);
			if(!is_array($data) || !isset($data["x"], $data["y"], $data["z"], $data["items"])){
				continue;
			}
			if(($data["x"] >> 4) !== $cx || ($data["z"] >> 4) !== $cz){
				$remaining[] = $line;
				continue;
			}
			if($this->placeChest($chunk, $data)){
				++$filled;
			}
		}
		ftruncate($handle, 0);
		rewind($handle);
		if(count($remaining) > 0){
			fwrite($handle, implode("\n", $remaining) . "\n");
		}
		flock($handle, LOCK_UN);
		fclose($handle);
		if($filled > 0){
			$this->plugin->getLogger()->info("为区块 ($cx, $cz) 补上 $filled 个箱子战利品");
		}
	}

	private function placeChest($chunk, array $data){
		$x = (int) $data["x"];
		$y = (int) $data["y"];
		$z = (int) $data["z"];
		if($chunk->getBlockId($x & 0x0f, $y, $z & 0x0f) !== 54){
			return false;
		}
		if($chunk->getTile($x & 0x0f, $y, $z & 0x0f) !== null){
			return false;
		}
		$itemTags = [];
		foreach($data["items"] as $item){
			if(!is_array($item) || count($item) < 3){
				continue;
			}
			$itemTags[] = new CompoundTag("", [
				"id" => new \pocketmine\nbt\tag\ShortTag("id", (int) $item[0]),
				"Count" => new \pocketmine\nbt\tag\ByteTag("Count", (int) $item[1]),
				"Damage" => new \pocketmine\nbt\tag\ShortTag("Damage", 0),
				"Slot" => new \pocketmine\nbt\tag\ByteTag("Slot", (int) $item[2]),
			]);
		}
		$itemsTag = new ListTag("Items", $itemTags);
		$itemsTag->setTagType(NBT::TAG_Compound);
		$nbt = new CompoundTag("", [
			"id" => new StringTag("id", "Chest"),
			"x" => new IntTag("x", $x),
			"y" => new IntTag("y", $y),
			"z" => new IntTag("z", $z),
			"Items" => $itemsTag,
		]);
		$tile = Tile::createTile("Chest", $chunk, $nbt);
		if($tile === null){
			return false;
		}
		$chunk->addTile($tile);
		return true;
	}
}
