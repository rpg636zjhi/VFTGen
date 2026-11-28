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

final class LayerFactory{
	/**
	 * @return array [biomeLayer, blockLayer]
	 */
	public static function getDefaultLayers($seed, $type = 1){
		$layer = new IslandLayer(1);
		$layer = new FuzzyZoomLayer(2000, $layer);
		$layer = new AddIslandLayer(1, $layer);
		$layer = new ZoomLayer(2001, $layer);
		$layer = new AddIslandLayer(2, $layer);
		$layer = new AddIslandLayer(50, $layer);
		$layer = new AddIslandLayer(70, $layer);
		$layer = new RemoveTooMuchOceanLayer(2, $layer);
		$layer = new AddSnowLayer(2, $layer);
		$layer = new AddIslandLayer(3, $layer);
		$layer = new AddEdgeLayer(2, $layer, AddEdgeLayer::MODE_COOL_WARM);
		$layer = new AddEdgeLayer(2, $layer, AddEdgeLayer::MODE_HEAT_ICE);
		$layer = new AddEdgeLayer(3, $layer, AddEdgeLayer::MODE_INTRODUCE_SPECIAL);
		$layer = new ZoomLayer(2002, $layer);
		$layer = new ZoomLayer(2003, $layer);
		$layer = new AddIslandLayer(4, $layer);
		$layer = new AddMushroomIslandLayer(5, $layer);
		$layer = new AddDeepOceanLayer(4, $layer);
		$layer = ZoomLayer::zoom(1000, $layer, 0);

		$zoomCount = 4;
		if($type === 0){
			$zoomCount = 2;
		}

		$river = $layer;
		$river = ZoomLayer::zoom(1000, $river, 0);
		$river = new RiverInitLayer(100, $river);
		$biomeLayer = $layer;
		$biomeLayer = new BiomeInitLayer(200, $biomeLayer, $type);
		$biomeLayer = ZoomLayer::zoom(1000, $biomeLayer, 2);
		$biomeLayer = new BiomeEdgeLayer(1000, $biomeLayer, $type === 1);

		$hillsRiver = $river;
		$hillsRiver = ZoomLayer::zoom(1000, $hillsRiver, 2);
		$biomeLayer = new RegionHillsLayer(1000, $biomeLayer, $hillsRiver);

		$river = ZoomLayer::zoom(1000, $river, 2);
		$river = ZoomLayer::zoom(1000, $river, $zoomCount);
		$river = new RiverLayer(1, $river);
		$river = new SmoothLayer(1000, $river);

		$biomeLayer = new RareBiomeSpotLayer(1001, $biomeLayer);
		for($i = 0; $i < $zoomCount; ++$i){
			$biomeLayer = new ZoomLayer(1000 + $i, $biomeLayer);
			if($i === 0){
				$biomeLayer = new AddIslandLayer(3, $biomeLayer);
			}
			if($i === 1){
				$biomeLayer = new ShoreLayer(1000, $biomeLayer);
			}
		}
		$biomeLayer = new SmoothLayer(1000, $biomeLayer);
		$biomeLayer = new RiverMixerLayer(100, $biomeLayer, $river);
		$blockLayer = new VoronoiZoom(10, $biomeLayer);

		$biomeLayer->init($seed);
		$blockLayer->init($seed);

		return [$biomeLayer, $blockLayer];
	}
}
