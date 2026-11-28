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

use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\level\generator\Generator;
use pocketmine\plugin\PluginBase;

class Main extends PluginBase{
	public function onLoad(){
		// 配置必须在世界/工作线程创建生成器之前读取
		$cfgFile = dirname($this->getFile()) . "/config.yml";
		\vftgen\util\VFTGenConfig::load($cfgFile);
		@mkdir($this->getDataFolder(), 0777, true);
		\vftgen\util\VFTGenConfig::$data["_lootQueue"] = $this->getDataFolder() . "loot.queue";
		\vftgen\util\M::$exactFloat = (bool) \vftgen\util\VFTGenConfig::get("exact-float", false);

		// 必须在世界加载前注册；onEnable 在默认世界创建之后才调用
		if(!Generator::addGenerator(\vftgen\generator\VanillaGenerator::class, "vanilla")){
			$this->getLogger()->warning("生成器 vanilla 已注册（可能重复加载）");
		}
		Generator::addGenerator(\vftgen\generator\VanillaGenerator::class, "vftgen");
	}

	public function onEnable(){
		$this->getServer()->getPluginManager()->registerEvents(new \vftgen\LootListener($this), $this);
		$this->getLogger()->info("VFTGen 已启用：world 的 level-type=vanilla（或 vftgen）时使用 0.14.1 原版地形生成器");
	}

	public function onCommand(CommandSender $sender, Command $command, $label, array $args){
		if($command->getName() !== "vftgen" && $command->getName() !== "vanillagen"){
			return false;
		}
		if(!$sender->hasPermission("vftgen.use")){
			$sender->sendMessage("§c你没有权限");
			return true;
		}
		$sub = isset($args[0]) ? strtolower($args[0]) : "help";
		$level = $this->getServer()->getDefaultLevel();

		if($sub === "info"){
			$sender->sendMessage("§aVFTGen §7— Vanilla Flavor Terrain Generator（MCPE 0.14.1 原版生成器移植）");
			$sender->sendMessage("§7世界种子：§f" . $level->getSeed());
			$sender->sendMessage("§7当前生成器：§f" . $level->getProvider()->getGenerator());
			$sender->sendMessage("§7已注册：§f" . implode(", ", Generator::getGeneratorList()));
			return true;
		}

		if($sub === "gen"){
			$cx = isset($args[1]) ? (int) $args[1] : 0;
			$cz = isset($args[2]) ? (int) $args[2] : 0;
			$level->generateChunk($cx, $cz, true);
			$sender->sendMessage("§a已请求生成区块 ($cx,$cz)，几秒后再用 /vftgen map 查看");
			return true;
		}

		if($sub === "pop"){
			$cx = isset($args[1]) ? (int) $args[1] : 0;
			$cz = isset($args[2]) ? (int) $args[2] : 0;
			$level->populateChunk($cx, $cz, true);
			$sender->sendMessage("§a已请求装饰区块 ($cx,$cz)");
			return true;
		}

		if($sub === "findbiome"){
			return $this->findBiome($sender, $args);
		}
		if($sub === "findstructure" || $sub === "findstruct"){
			return $this->findStructure($sender, $args);
		}

		if($sub === "create"){
			$name = isset($args[1]) ? trim($args[1]) : "";
			if($name === "" || !preg_match('/^[A-Za-z0-9_\-]{1,32}$/', $name)){
				$sender->sendMessage("§c用法：/vftgen create <世界名> [种子]（名字只能字母数字下划线横线）");
				return true;
			}
			$seed = isset($args[2]) ? (int) $args[2] : null;
			$sender->sendMessage("§7正在创建世界 §f{$name}§7（会先生成出生点区块，可能需要几秒）…");
			$ok = $this->getServer()->generateLevel($name, $seed, \vftgen\generator\VanillaGenerator::class,
				\vftgen\util\VFTGenConfig::$data);
			if(!$ok){
				$sender->sendMessage("§c创建失败（世界已存在或生成出错），看控制台日志");
				return true;
			}
			$level = $this->getServer()->getLevelByName($name);
			if($level === null){
				$sender->sendMessage("§e世界 {$name} 已生成到磁盘，但没有保持加载；重启后可用");
				return true;
			}
			$level->setAutoSave(true);
			$sender->sendMessage("§a世界 §f" . $level->getName() . " §a已创建，种子 §f" . $level->getSeed());
			$sender->sendMessage("§7要作为默认世界：把 server.properties 的 level-name 改成 " . $level->getName() . " 后重启");
			return true;
		}

		if($sub === "holes"){
			$cx = isset($args[1]) ? (int) $args[1] : 0;
			$cz = isset($args[2]) ? (int) $args[2] : 0;
			$chunk = $level->getChunk($cx, $cz);
			if($chunk === null){
				$sender->sendMessage("§c区块 ($cx,$cz) 未生成");
				return true;
			}
			$count = 0;
			$list = [];
			for($x = 1; $x < 15; ++$x){
				for($z = 1; $z < 15; ++$z){
					for($y = 1; $y < 127; ++$y){
						if($chunk->getBlockId($x, $y, $z) !== 0){
							continue;
						}
						if($chunk->getBlockId($x + 1, $y, $z) !== 0 && $chunk->getBlockId($x - 1, $y, $z) !== 0
							&& $chunk->getBlockId($x, $y + 1, $z) !== 0 && $chunk->getBlockId($x, $y - 1, $z) !== 0
							&& $chunk->getBlockId($x, $y, $z + 1) !== 0 && $chunk->getBlockId($x, $y, $z - 1) !== 0){
							++$count;
							if(count($list) < 8){
								$list[] = "($x,$y,$z)";
							}
						}
					}
				}
			}
			$sender->sendMessage("§a区块 ($cx,$cz) 内完全封闭的单格空气：§f" . $count . (count($list) ? " " . implode(" ", $list) : ""));
			return true;
		}

		if($sub === "biome"){
			$cx = isset($args[1]) ? (int) $args[1] : 0;
			$cz = isset($args[2]) ? (int) $args[2] : 0;
			$chunk = $level->getChunk($cx, $cz);
			if($chunk === null){
				$sender->sendMessage("§c区块 ($cx,$cz) 未生成");
				return true;
			}
			for($z = 0; $z < 16; $z += 5){
				$line = "";
				for($x = 0; $x < 16; $x += 5){
					$line .= sprintf("%d/%s ", $chunk->getBiomeId($x, $z), implode(",", $chunk->getBiomeColor($x, $z)));
				}
				$sender->sendMessage($line);
			}
			return true;
		}

		if($sub === "map"){
			$r = isset($args[1]) ? max(1, min(8, (int) $args[1])) : 2;
			$cx = isset($args[2]) ? (int) $args[2] : 0;
			$cz = isset($args[3]) ? (int) $args[3] : 0;
			$sender->sendMessage("§a地形图：区块 ($cx,$cz) 周围 $r 格（数字为地表高度）");
			for($z = $cz - $r; $z <= $cz + $r; ++$z){
				$line = "";
				for($x = $cx - $r; $x <= $cx + $r; ++$x){
					$chunk = $level->getChunk($x, $z);
					if($chunk === null){
						$line .= " ?  ";
						continue;
					}
					$h = 0;
					for($y = 127; $y > 0; --$y){
						if($chunk->getBlockId(8, $y, 8) !== 0){
							$h = $y;
							break;
						}
					}
					$line .= sprintf("%3d ", $h);
				}
				$sender->sendMessage($line);
			}
			return true;
		}

		$sender->sendMessage("§aVFTGen");
		$sender->sendMessage("§a/vftgen info §7— 当前世界种子与生成器");
		$sender->sendMessage("§a/vftgen map [半径] [区块X] [区块Z] §7— 打印地表高度图");
		$sender->sendMessage("§a/vftgen gen [区块X] [区块Z] §7— 主动生成一个区块");
		$sender->sendMessage("§a/vftgen pop [区块X] [区块Z] §7— 主动装饰一个区块");
		$sender->sendMessage("§a/vftgen biome [区块X] [区块Z] §7— 查看区块群系 id/颜色");
		$sender->sendMessage("§a/vftgen holes [区块X] [区块Z] §7— 统计封闭空气格");
		$sender->sendMessage("§a/vftgen create <世界名> [种子] §7— 新建一个 VFTGen 世界");
		$sender->sendMessage("§a/vftgen findbiome <名称|id> [半径] §7— 找最近的群系");
		$sender->sendMessage("§a/vftgen findstructure <village|mineshaft|stronghold|temple> [半径] §7— 找最近的结构");
		return true;
	}

	private function senderPos($sender){
		if($sender instanceof \pocketmine\Player){
			return [$sender->getX(), $sender->getZ()];
		}
		$spawn = $this->getServer()->getDefaultLevel()->getSafeSpawn();
		return [$spawn->getX(), $spawn->getZ()];
	}

	private function findBiome($sender, array $args){
		$needle = strtolower(isset($args[1]) ? $args[1] : "");
		if($needle === ""){
			$sender->sendMessage("§c用法：/vftgen findbiome <名称或id> [半径]");
			return true;
		}
		$id = null;
		if(preg_match("/^[0-9]+$/", $needle)){
			$id = (int) $needle;
		}else{
			for($i = 0; $i < 168; ++$i){
				$b = \vftgen\biome\Biomes::get($i);
				if($b !== null && (strpos(strtolower($b->name), $needle) !== false || strpos(strtolower($b->kind), $needle) !== false)){
					$id = $i;
					break;
				}
			}
		}
		if($id === null || \vftgen\biome\Biomes::get($id) === null){
			$sender->sendMessage("§c找不到群系：{$needle}");
			return true;
		}
		$radius = min(4096, max(64, (int) (isset($args[2]) ? $args[2] : 512)));
		$level = $this->getServer()->getDefaultLevel();
		list($px, $pz) = $this->senderPos($sender);
		list($layer, $zoom) = \vftgen\layer\LayerFactory::getDefaultLayers($level->getSeed(), 1);
		$tile = 32; // 32x32 个 1:4 单元 = 128 格
		$steps = (int) ceil($radius / ($tile * 4));
		$best = null;
		$bestDist = PHP_INT_MAX;
		$centerCellX = (int) floor($px / 4);
		$centerCellZ = (int) floor($pz / 4);
		for($tx = -$steps; $tx <= $steps; ++$tx){
			for($tz = -$steps; $tz <= $steps; ++$tz){
				$startCellX = ($centerCellX + $tx * $tile) - intdiv($tile, 2);
				$startCellZ = ($centerCellZ + $tz * $tile) - intdiv($tile, 2);
				$data = new \vftgen\layer\LayerData($tile * $tile);
				$layer->fillArea($data, $startCellX, $startCellZ, $tile, $tile);
				for($i = 0; $i < $tile * $tile; ++$i){
					if($data->a[$i] !== $id){
						continue;
					}
					$cx = $startCellX + ($i % $tile);
					$cz = $startCellZ + intdiv($i, $tile);
					$bx = $cx * 4 + 2;
					$bz = $cz * 4 + 2;
					$d = ($bx - $px) * ($bx - $px) + ($bz - $pz) * ($bz - $pz);
					if($d < $bestDist){
						$bestDist = $d;
						$best = [$bx, $bz];
					}
				}
			}
		}
		if($best === null){
			$sender->sendMessage("§e半径 {$radius} 格内没找到群系 " . \vftgen\biome\Biomes::get($id)->name . "（id $id）");
			return true;
		}
		$b = \vftgen\biome\Biomes::get($id);
		$sender->sendMessage("§a最近群系：§f" . $b->name . " §7(id $id)");
		$sender->sendMessage("§7坐标：§f{$best[0]}, {$best[1]} §7距离 §f" . (int) sqrt($bestDist) . " 格");
		return true;
	}

	private function findStructure($sender, array $args){
		$target = strtolower(isset($args[1]) ? $args[1] : "village");
		$defaultRadius = (isset($args[1]) && in_array(strtolower($args[1]), ["stronghold", "fortress"], true)) ? 128 : 32;
		$radius = min(256, max(8, (int) (isset($args[2]) ? $args[2] : $defaultRadius)));
		$level = $this->getServer()->getDefaultLevel();
		$seed = $level->getSeed();
		$bs = new \vftgen\biome\BiomeSource($seed, 1);
		$rng = new \vftgen\util\Rng($seed);
		$village = new \vftgen\structure\VillageFeature();
		switch($target){
			case "village":
			case "village_small":
				$feature = $village;
				$label = "村庄";
				break;
			case "mineshaft":
			case "mine":
				$feature = new \vftgen\structure\MineshaftFeature();
				$label = "废弃矿井";
				break;
			case "stronghold":
			case "fortress":
				$feature = new \vftgen\structure\StrongholdFeature($village);
				$label = "要塞";
				break;
			case "temple":
			case "pyramid":
			case "hut":
				$feature = new \vftgen\structure\ScatteredFeature();
				$label = "神殿/小屋";
				break;
			default:
				$sender->sendMessage("§c未知结构：{$target}（village / mineshaft / stronghold / temple）");
				return true;
		}
		$sender->sendMessage("§7搜索 {$label}（半径 {$radius} 区块）…");
		list($px, $pz) = $this->senderPos($sender);
		$best = null;
		$bestDist = PHP_INT_MAX;
		if($target === "stronghold" || $target === "fortress"){
			for($cx = -$radius; $cx <= $radius; ++$cx){
				for($cz = -$radius; $cz <= $radius; ++$cz){
					$bx = $cx << 4;
					$bz = $cz << 4;
					if($feature->isFeatureChunk($bs, $rng, $cx, $cz)){
						$d = ($bx - $px) * ($bx - $px) + ($bz - $pz) * ($bz - $pz);
						if($d < $bestDist){
							$bestDist = $d;
							$best = [$bx, $bz];
						}
					}
				}
			}
		}else{
			for($cx = -$radius; $cx <= $radius; $cx += 8){
				for($cz = -$radius; $cz <= $radius; $cz += 8){
					$feature->apply($bs, $rng, $cx, $cz);
				}
			}
			foreach($feature->cache as $start){
				if(!$start->isValid()){
					continue;
				}
				$bb = $start->boundingBox;
				$bx = intdiv($bb->x0 + $bb->x1, 2);
				$bz = intdiv($bb->z0 + $bb->z1, 2);
				$d = ($bx - $px) * ($bx - $px) + ($bz - $pz) * ($bz - $pz);
				if($d < $bestDist){
					$bestDist = $d;
					$best = [$bx, $bz];
				}
			}
		}
		if($best === null){
			$sender->sendMessage("§e半径 {$radius} 区块内没找到{$label}");
			return true;
		}
		$sender->sendMessage("§a最近{$label}：§f{$best[0]}, {$best[1]} §7距离 §f" . (int) sqrt($bestDist) . " 格");
		return true;
	}
}
