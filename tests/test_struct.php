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
spl_autoload_register(function($c){ if(strpos($c,'vftgen\\')===0){ $f=dirname(__DIR__).'/src/'.str_replace('\\','/',$c).'.php'; if(file_exists($f)) require $f; }});
require __DIR__.'/testsupport.php';
use vftgen\biome\Biomes;
use vftgen\biome\BiomeSource;
use vftgen\structure\MineshaftFeature;
use vftgen\util\Rng;
use vftgen\generator\ChunkView;
use vftgen\structure\BoundingBox;

Biomes::init();
$seed = 12345;
$bs = new BiomeSource($seed, 1);
$f = new MineshaftFeature();
$rng = new Rng($seed);
$cx = 100; $cz = 100;
$found = false;
for($i = 0; $i < 200000; ++$i){
    $rng->setSeed(($i * 2654435761) & 0xFFFFFFFF);
    if($f->isFeatureChunk($bs, $rng, $cx, $cz)){
        $found = true;
        break;
    }
}
echo "found=$found i=$i\n";
if(!$found) exit(1);
$start = $f->createStructureStart($bs, $rng, $cx, $cz);
var_dump($start->isValid(), count($start->components), $start->boundingBox->x0, $start->boundingBox->y0, $start->boundingBox->z0, $start->boundingBox->x1, $start->boundingBox->y1, $start->boundingBox->z1);
$bb = $start->boundingBox;
$level = new FakeLevel($seed);
$level->setChunk($cx, $cz, new \FakeChunk());
$level->setChunk($cx + 1, $cz, new \FakeChunk());
$level->setChunk($cx, $cz + 1, new \FakeChunk());
$level->setChunk($cx + 1, $cz + 1, new \FakeChunk());
$view = new ChunkView($level, $cx, $cz);
$box = new BoundingBox($cx << 4, 1, $cz << 4, ($cx << 4) + 15, 512, ($cz << 4) + 15);
$t0 = microtime(true);
$start->postProcess($view, $rng, $box);
echo "postProcess ", round((microtime(true)-$t0)*1000), "ms\n";
$counts = [];
foreach($view->blocks as $i => $v){ if($v !== 0) $counts[$v] = isset($counts[$v]) ? $counts[$v]+1 : 1; }
print_r($counts);
