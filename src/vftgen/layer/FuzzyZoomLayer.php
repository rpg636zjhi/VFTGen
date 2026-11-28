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
namespace vftgen\layer;

class FuzzyZoomLayer extends ZoomLayer{
	public function __construct($seed, $parent){
		parent::__construct($seed, $parent);
	}

	public function modeOrRandom($a, $b, $c, $d){
		return $this->randomOf([$a, $b, $c, $d]);
	}

	public static function zoomFuzzy($seed, $layer, $count){
		$result = $layer;
		for($i = 0; $i < $count; ++$i){
			$result = new FuzzyZoomLayer($seed + $i, $result);
		}
		return $result;
	}
}
