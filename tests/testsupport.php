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
spl_autoload_register(function($c){ if(strpos($c, 'vftgen\\') === 0){ $f = dirname(__DIR__) . '/src/' . str_replace('\\', '/', $c) . '.php'; if(file_exists($f)) require $f; } });
// PM 的接口只用于类型检查，这里给个最小桩
if(!interface_exists('pocketmine\level\ChunkManager')){
	eval('namespace pocketmine\level; interface ChunkManager{
		public function getBlockIdAt(int $x, int $y, int $z) : int;
		public function setBlockIdAt(int $x, int $y, int $z, int $id);
		public function getBlockDataAt(int $x, int $y, int $z) : int;
		public function setBlockDataAt(int $x, int $y, int $z, int $data);
		public function getBlockLightAt($x, $y, $z);
		public function updateBlockLight($x, $y, $z);
		public function setBlockLightAt($x, $y, $z, $level);
		public function getChunk(int $chunkX, int $chunkZ);
		public function setChunk(int $chunkX, int $chunkZ, $chunk = null);
		public function getSeed();
	}');
}
if(!class_exists('pocketmine\level\generator\Generator')){
	eval('namespace pocketmine\level\generator; abstract class Generator{
		public static function addGenerator($o,$n){}
		abstract public function generateChunk($x,$z);
		abstract public function populateChunk($x,$z);
		abstract public function getSpawn();
		abstract public function getName() : string;
		abstract public function getSettings();
	}');
}
if(!class_exists('pocketmine\utils\Random')){
	eval('namespace pocketmine\utils; class Random{ function __construct($s=0){} function setSeed($s){} }');
}
if(!class_exists('pocketmine\math\Vector3')){
	eval('namespace pocketmine\math; class Vector3{ public $x,$y,$z; function __construct($x=0,$y=0,$z=0){$this->x=$x;$this->y=$y;$this->z=$z;} }');
}



use vftgen\biome\Biomes;
use vftgen\generator\VanillaGenerator;

class FakeChunk{
	public $ids; public $meta; public $biomes;
	public $colors = []; public $generated = false;
	function isGenerated(){ return $this->generated; }
	function __construct(){ $this->ids = array_fill(0, 32768, 0); $this->meta = array_fill(0, 16384, 0); $this->biomes = array_fill(0, 256, 1); }
	function getBlockIdArray(){ $out=''; for($i=0;$i<32768;$i++){ $out .= chr($this->ids[$i]); } return $out; }
	function getBlockDataArray(){ return ''; }
	function setBlockId($x,$y,$z,$id){ $this->ids[($x<<11)|($z<<7)|$y] = $id; }
	function setBlockData($x,$y,$z,$d){ $i=($x<<11)|($z<<7)|$y; $s=$i>>1; if($i&1){$this->meta[$s]=($this->meta[$s]&0x0f)|(($d&0xf)<<4);}else{$this->meta[$s]=($this->meta[$s]&0xf0)|($d&0xf);} }
	function getBiomeId($x,$z){ return $this->biomes[$x|($z<<4)]; }
	function setBiomeId($x,$z,$id){ $this->biomes[$x|($z<<4)] = $id; }
	function setBiomeColor($x,$z,$r,$g,$b){ $this->colors[$x|($z<<4)] = [$r,$g,$b]; }
	function getBiomeColor($x,$z){ return isset($this->colors[$x|($z<<4)]) ? $this->colors[$x|($z<<4)] : [0,0,0]; }
	function id($x,$y,$z){ return $this->ids[($x<<11)|($z<<7)|$y]; }
}
class FakeLevel implements pocketmine\level\ChunkManager{
	public $seed; public $chunks = [];
	function __construct($seed){ $this->seed = $seed; }
	function getSeed(){ return $this->seed; }
	function getChunk(int $x, int $z){ return isset($this->chunks[$x . ':' . $z]) ? $this->chunks[$x . ':' . $z] : null; }
	function setChunk(int $x, int $z, $chunk = null){ $this->chunks[$x . ':' . $z] = $chunk; }
	function getBlockIdAt(int $x, int $y, int $z) : int { $c = $this->getChunk($x >> 4, $z >> 4); return $c === null ? 0 : $c->id($x & 15, $y, $z & 15); }
	function setBlockIdAt(int $x, int $y, int $z, int $id){ $c = $this->getChunk($x >> 4, $z >> 4); if($c) $c->setBlockId($x & 15, $y, $z & 15, $id); }
	function getBlockDataAt(int $x, int $y, int $z) : int { return 0; }
	function setBlockDataAt(int $x, int $y, int $z, int $data){}
	function getBlockLightAt($x, $y, $z){ return 0; }
	function updateBlockLight($x, $y, $z){}
	function setBlockLightAt($x, $y, $z, $level){}
}

