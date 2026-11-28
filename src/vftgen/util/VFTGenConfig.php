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

namespace vftgen\util;

/**
 * VFTGen 配置：默认值 + config.yml 合并；主线程读取后通过 Generator::getSettings()
 * 序列化给异步工作线程。
 */
final class VFTGenConfig{
	public static $data = [];

	public static function defaults(){
		return [
			"exact-float" => false,
			"features" => [
				"caves" => true,
				"ores" => true,
				"vegetation" => true,
				"lakes" => true,
			],
			"structures" => [
				"villages" => true,
				"mineshafts" => true,
				"strongholds" => true,
				"temples" => true,
			],
		];
	}

	public static function merge(array $data, array $base = null){
		$base = $base === null ? self::defaults() : $base;
		foreach($data as $k => $v){
			if(is_array($v) && isset($base[$k]) && is_array($base[$k])){
				$base[$k] = self::merge($v, $base[$k]);
			}else{
				$base[$k] = $v;
			}
		}
		return $base;
	}

	public static function load($file){
		$data = [];
		if(is_file($file)){
			$parsed = @yaml_parse(file_get_contents($file));
			if(is_array($parsed)){
				$data = $parsed;
			}
		}
		self::$data = self::merge($data);
		return self::$data;
	}

	public static function get($path, $default = null){
		$node = self::$data;
		foreach(explode(".", $path) as $part){
			if(!is_array($node) || !array_key_exists($part, $node)){
				return $default;
			}
			$node = $node[$part];
		}
		return $node;
	}
}
