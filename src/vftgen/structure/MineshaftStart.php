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

class MineshaftStart extends StructureStart{
	public function __construct($biomeSource, \vftgen\util\Rng $rng, $chunkX, $chunkZ){
		parent::__construct($chunkX, $chunkZ);
		$biome = \vftgen\biome\Biomes::get($biomeSource->getBiomeId($chunkX * 16 + 8, $chunkZ * 16 + 8));
		$surface = $biome !== null && $biome->biomeType === 8;
		$data = new MineshaftData($surface);
		$room = new MineshaftRoom($data, 0, $rng, 16 * $chunkX + 2, 16 * $chunkZ + 2);
		$this->components[] = $room;
		$room->addChildren($room, $this->components, $rng);
		$this->calculateBoundingBox();
		if($surface){
			$this->moveToSurface();
		}else{
			$this->moveBelowSeaLevel($rng, 10);
		}
	}

	private function moveToSurface(){
		$offset = intdiv($this->boundingBox->y1 - $this->boundingBox->y0 + 1, 2) - $this->boundingBox->y1 + 68;
		$this->boundingBox->y0 += $offset;
		$this->boundingBox->y1 += $offset;
		foreach($this->components as $piece){
			$piece->boundingBox->y0 += $offset;
			$piece->boundingBox->y1 += $offset;
		}
	}
}
