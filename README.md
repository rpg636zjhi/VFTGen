# VFTGen — Vanilla Flavor Terrain Generator

<p align="center"><img src="assets/login.png" alt="VFTGen logo" width="320"></p>

<p align="center">
  <a href="#english">English</a> ·
  <a href="#简体中文">简体中文</a> ·
  <a href="#русский">Русский</a> ·
  <a href="#日本語">日本語</a> ·
  <a href="#português-brasil">Português (Brasil)</a>
</p>

![PHP](https://img.shields.io/badge/PHP-7.0%2B-777bb4?logo=php&logoColor=white)
![PocketMine](https://img.shields.io/badge/PocketMine%2FGenisys-API%202.0.0-00a3e0)
![MCPE](https://img.shields.io/badge/MCPE-0.14.1-62b47a)
![License](https://img.shields.io/badge/License-AGPL--3.0-blue)

---

## English

**VFTGen** is a terrain generator for PocketMine-MP / Genisys that aims to **feel like** the
classic **Minecraft: Pocket Edition 0.14.1** overworld. It uses MT19937 random, Perlin/Simplex
noise, a biome layer stack, terrain interpolation, caves, decoration and structures — all
inspired by that era's vanilla style. Same seed → same world within this generator.

### Disclaimer

- VFTGen is an **unofficial, fan-made project** intended for learning, research and personal use only.
- It is **not affiliated with, endorsed by, or sponsored by** Mojang Studios or Microsoft.
- "Minecraft" is a trademark of Mojang AB. All rights belong to their respective owners.
- This project **does not distribute** the game itself or any of its asset files.
- If you are a rights holder and believe this project infringes your rights, please contact the
  author; the relevant content will be **removed promptly**.
- The author assumes **no liability** for any use of this project.

### Features

- **Random & noise** — MT19937, ImprovedNoise, PerlinNoise, SimplexNoise, PerlinSimplexNoise.
- **Biomes** — a 1.7-style layer stack, 40 base biomes plus mutated variants.
- **Terrain** — `getHeights → prepareHeights → buildSurfaces`, mesa bands, podzol, snow, bedrock.
- **Caves** — large cave carving with water detection and lava below y=10.
- **Decoration** — ores, sand/clay/gravel discs, 9 tree species (incl. fancy oaks with branches),
  grass, flowers, double plants (sunflower/lilac/rose/peony/tall grass/fern), ground bushes,
  vines, huge mushrooms, sugar cane, cactus, dead bush, lily pads, pumpkins, springs, lakes.
- **Structures** — villages, mineshafts, strongholds, desert temples and swamp huts.
- **Surface details** — ice on cold water, snow layers, swamp lilies.

### Requirements

| Requirement | Version |
|---|---|
| PocketMine-MP / Genisys | API 2.0.0 (0.14.x) |
| PHP | 7.0+ (7.0–7.3 tested) |

### Installation

1. Copy the `VFTGen` folder into `PocketMine/plugins/`.
2. Set `level-type=vanilla` (or `vftgen`) in `server.properties`.
3. Create a new world: back up and remove/rename the old `world` and `nether` folders, then start the server.

> The generator only applies to **new worlds**. Existing worlds keep the generator stored in `level.dat`.

### Commands

| Command | Description |
|---|---|
| `/vftgen info` | World seed, active generator, registered generators |
| `/vftgen map [radius] [chunkX] [chunkZ]` | Print a surface height map |
| `/vftgen gen [chunkX] [chunkZ]` | Force-generate a chunk |
| `/vftgen pop [chunkX] [chunkZ]` | Force-populate (decoration + structures) a chunk |
| `/vftgen biome [chunkX] [chunkZ]` | Print biome ids/colors of a chunk |
| `/vftgen holes [chunkX] [chunkZ]` | Count enclosed single-block air pockets |
| `/vftgen create <name> [seed]` | Create a new VFTGen world |
| `/vftgen findbiome <name\|id> [radius]` | Locate the nearest matching biome |
| `/vftgen findstructure <village\|mineshaft\|stronghold\|temple> [radius]` | Locate the nearest structure |

### Configuration

```yaml
exact-float: false   # true = strict float32 (closer to the retro feel, ~10-15% slower)

features:
  caves: true
  ores: true
  vegetation: true
  lakes: true

structures:
  villages: true
  mineshafts: true
  strongholds: true
  temples: true
```

### License / Author

GNU Affero General Public License v3.0 — see [LICENSE](LICENSE).
Author: **rpg636zjhi** — <https://github.com/rpg636zjhi/VFTGen>

---

## 简体中文

**VFTGen**（Vanilla Flavor Terrain Generator）是一个面向 PocketMine-MP / Genisys 的地形生成器，
目标是**还原当年 Minecraft: Pocket Edition 0.14.1 原版风味**的地表体验。
使用 MT19937 随机数、Perlin/Simplex 噪声、群系层、地形插值、洞穴、植被和结构，
风格仿照那个年代的原版地形。

### 免责声明

- VFTGen 是**非官方同人项目**，仅供学习研究和个人使用。
- 与 Mojang Studios / Microsoft **无任何关联**，未获其授权或赞助。
- "Minecraft" 是 Mojang AB 的商标，相关权利归其各自所有者。
- 本项目**不包含、不分发**游戏本体或任何游戏资源文件。
- 若权利人认为本项目侵犯其权益，请联系作者，相关内容将**立即删除**。
- 作者不对本项目的任何使用方式**承担责任**。

### 特性

- **随机数与噪声**：MT19937、ImprovedNoise、PerlinNoise、SimplexNoise、PerlinSimplexNoise。
- **群系**：1.7 风格的群系层链条，40 个主群系 + 变异群系。
- **地形**：`getHeights → prepareHeights → buildSurfaces`，含 Mesa 黏土带、灰化土、雪线、基岩。
- **洞穴**：大型洞穴雕刻，含水体检测，y<10 生成岩浆。
- **植被矿物**：矿石、沙/黏土/沙砾团、9 种树（含带枝杈的大橡树）、草、花、双层植物
  （向日葵/丁香/玫瑰/牡丹/高草/蕨）、丛林灌木、藤蔓、巨型蘑菇、甘蔗、仙人掌、枯木、荷叶、南瓜、泉水、湖泊。
- **结构**：村庄、废弃矿井、要塞、沙漠神殿、沼泽小屋。
- **地表细节**：低温水面结冰、积雪、沼泽荷叶。

### 环境要求

| 项目 | 版本 |
|---|---|
| PocketMine-MP / Genisys | API 2.0.0（0.14.x） |
| PHP | 7.0+（实测 7.0–7.3） |

### 安装

1. 把 `VFTGen` 文件夹放进 `PocketMine/plugins/`。
2. `server.properties` 里把 `level-type` 改成 `vanilla`（或 `vftgen`）。
3. 新建世界：备份并删除/改名旧的 `world`、`nether`，然后开服。

> 生成器只对**新世界**生效；旧世界仍使用 `level.dat` 里记录的生成器。

### 命令

| 命令 | 说明 |
|---|---|
| `/vftgen info` | 查看种子、当前生成器、已注册生成器 |
| `/vftgen map [半径] [区块X] [区块Z]` | 打印地表高度图 |
| `/vftgen gen [区块X] [区块Z]` | 主动生成区块 |
| `/vftgen pop [区块X] [区块Z]` | 主动装饰区块（植被 + 结构） |
| `/vftgen biome [区块X] [区块Z]` | 查看区块群系 id / 颜色 |
| `/vftgen holes [区块X] [区块Z]` | 统计封闭的单格空气 |
| `/vftgen create <名字> [种子]` | 新建一个 VFTGen 世界 |
| `/vftgen findbiome <名称或id> [半径]` | 找最近的群系 |
| `/vftgen findstructure <village\|mineshaft\|stronghold\|temple> [半径]` | 找最近的结构 |

### 配置

```yaml
exact-float: false   # true = 严格 float32（更贴近复古手感，慢约 10-15%）

features:
  caves: true        # 洞穴
  ores: true         # 矿石与沙/黏土/沙砾团
  vegetation: true   # 树木、花草、蘑菇、甘蔗等
  lakes: true        # 水湖 / 岩浆湖

structures:
  villages: true     # 村庄
  mineshafts: true   # 废弃矿井
  strongholds: true  # 要塞
  temples: true      # 沙漠神殿 / 沼泽小屋
```

> 关掉某项会改变随机序列，地形风格仍保留，但不会和默认配置逐块一致；
> 想保持稳定复现请保留默认全开。

### 许可证 / 作者

GNU Affero General Public License v3.0 — 见 [LICENSE](LICENSE)。
作者：**rpg636zjhi** — <https://github.com/rpg636zjhi/VFTGen>

---

## Русский

**VFTGen** — генератор ландшафта для PocketMine-MP / Genisys, который старается
**передать дух** классического оверворлда **Minecraft: Pocket Edition 0.14.1**.
Используются MT19937, шум Перлина/Симплекса, слои биомов, интерполяция рельефа,
пещеры, декорации и структуры — всё в стиле той эпохи.

### Отказ от ответственности

- VFTGen — **неофициальный фанатский проект**, предназначенный только для обучения,
  исследований и личного использования.
- Проект **не связан** с Mojang Studios или Microsoft, не одобрен и не спонсируется ими.
- «Minecraft» — торговая марка Mojang AB. Все права принадлежат их владельцам.
- Проект **не распространяет** игру или её ресурсы.
- Если вы правообладатель и считаете, что проект нарушает ваши права, свяжитесь с автором —
  соответствующий контент будет **незамедлительно удалён**.
- Автор **не несёт ответственности** за любое использование проекта.

### Возможности

- **Случайность и шум** — MT19937, ImprovedNoise, PerlinNoise, SimplexNoise, PerlinSimplexNoise.
- **Биомы** — стек слоёв в стиле 1.7, 40 базовых биомов и их мутировавшие варианты.
- **Рельеф** — `getHeights → prepareHeights → buildSurfaces`, полосы глины в месе, подзол, снег, бедрок.
- **Пещеры** — крупные пещеры с проверкой воды и лавой ниже y=10.
- **Декорации** — руды, песок/глина/гравий, 9 видов деревьев, трава, цветы, грибы, сахарный тростник,
  кактусы, сухие кусты, кувшинки, тыквы, источники, озёра.
- **Структуры** — деревни, заброшенные шахты, крепости, пустынные храмы и хижины ведьм.
- **Детали поверхности** — лёд на холодной воде, снежный покров, кувшинки в болотах.

### Требования

| Компонент | Версия |
|---|---|
| PocketMine-MP / Genisys | API 2.0.0 (0.14.x) |
| PHP | 7.0+ (проверено 7.0–7.3) |

### Установка

1. Скопируйте папку `VFTGen` в `PocketMine/plugins/`.
2. Укажите `level-type=vanilla` (или `vftgen`) в `server.properties`.
3. Создайте новый мир: сделайте резервную копию и удалите/переименуйте старые папки `world` и `nether`, затем запустите сервер.

> Генератор применяется только к **новым мирам**. Существующие миры используют генератор из `level.dat`.

### Команды

| Команда | Описание |
|---|---|
| `/vftgen info` | Сид мира, активный и зарегистрированные генераторы |
| `/vftgen map [радиус] [чанкX] [чанкZ]` | Карта высот поверхности |
| `/vftgen gen [чанкX] [чанкZ]` | Принудительно сгенерировать чанк |
| `/vftgen pop [чанкX] [чанкZ]` | Принудительно декорировать чанк (растительность + структуры) |
| `/vftgen biome [чанкX] [чанкZ]` | ID и цвета биомов чанка |
| `/vftgen holes [чанкX] [чанкZ]` | Подсчёт замкнутых одиночных воздушных блоков |
| `/vftgen create <имя> [сид]` | Создать новый мир VFTGen |

### Конфигурация

```yaml
exact-float: false   # true = строгий float32 (ближе к ретро-ощущению, медленнее на 10–15%)

features:
  caves: true        # пещеры
  ores: true         # руды, песок/глина/гравий
  vegetation: true   # деревья, трава, цветы, грибы, тростник
  lakes: true        # водные и лавовые озёра

structures:
  villages: true     # деревни
  mineshafts: true   # заброшенные шахты
  strongholds: true  # крепости
  temples: true      # пустынные храмы / хижины ведьм
```

> Отключение функций меняет последовательность случайных чисел — стиль сохраняется,
> но мир перестанет совпадать с конфигурацией по умолчанию.

### Лицензия / Автор

GNU Affero General Public License v3.0 — см. [LICENSE](LICENSE).
Автор: **rpg636zjhi** — <https://github.com/rpg636zjhi/VFTGen>

---

## 日本語

**VFTGen** は **Minecraft: Pocket Edition 0.14.1** のオーバーワールドの**雰囲気を再現する**
ことを目指した、PocketMine-MP / Genisys 向けの地形生成器です。
MT19937 乱数、Perlin/Simplex ノイズ、バイオームレイヤー、地形補間、洞窟、装飾、構造物を使い、
当時のバニラ風の地形を目指しています。

### 免責事項

- VFTGen は**非公式のファンプロジェクト**であり、学習・研究・個人利用のみを目的としています。
- Mojang Studios および Microsoft とは**一切関係がなく**、承認・後援も受けていません。
- 「Minecraft」は Mojang AB の商標です。権利は各所有者に帰属します。
- 本プロジェクトはゲーム本体およびアセットファイルを**配布しません**。
- 権利者の方が本プロジェクトを権利侵害と判断された場合は、作者までご連絡ください。
  該当コンテンツは**速やかに削除**いたします。
- 作者は本プロジェクトのいかなる利用についても**責任を負いません**。

### 特徴

- **乱数とノイズ** — MT19937、ImprovedNoise、PerlinNoise、SimplexNoise、PerlinSimplexNoise。
- **バイオーム** — 1.7 形式のレイヤー構成、40 の基本バイオームと変異版。
- **地形** — `getHeights → prepareHeights → buildSurfaces`、メサの粘土層、ポドゾル、雪、岩盤。
- **洞窟** — 大規模洞窟の掘削（水判定、y<10 で溶岩）。
- **装飾** — 鉱石、砂/粘土/砂利、9 種類の木、草、花、キノコ、サトウキビ、サボテン、
  枯れ木、睡蓮、カボチャ、泉、湖。
- **構造物** — 村、廃坑、要塞、砂漠の神殿、魔女の小屋。
- **地表の細部** — 寒冷地の水面の氷、積雪、沼の睡蓮。

### 動作環境

| 項目 | バージョン |
|---|---|
| PocketMine-MP / Genisys | API 2.0.0（0.14.x） |
| PHP | 7.0 以上（7.0–7.3 で動作確認） |

### インストール

1. `VFTGen` フォルダを `PocketMine/plugins/` にコピーします。
2. `server.properties` の `level-type` を `vanilla`（または `vftgen`）にします。
3. 新しいワールドを作成します。旧 `world` と `nether` をバックアップして削除/改名し、サーバーを起動します。

> 生成器は**新しいワールド**にのみ適用されます。既存のワールドは `level.dat` の生成器を使い続けます。

### コマンド

| コマンド | 説明 |
|---|---|
| `/vftgen info` | シード、現在の生成器、登録済み生成器 |
| `/vftgen map [半径] [チャンクX] [チャンクZ]` | 地表の高さマップを表示 |
| `/vftgen gen [チャンクX] [チャンクZ]` | チャンクを強制生成 |
| `/vftgen pop [チャンクX] [チャンクZ]` | チャンクを強制装飾（植生 + 構造物） |
| `/vftgen biome [チャンクX] [チャンクZ]` | チャンクのバイオーム ID / 色 |
| `/vftgen holes [チャンクX] [チャンクZ]` | 閉じた 1 ブロックの空気を数える |
| `/vftgen create <名前> [シード]` | 新しい VFTGen ワールドを作成 |

### 設定

```yaml
exact-float: false   # true = 厳密な float32（レトロ感に近づく、10〜15% 遅い）

features:
  caves: true        # 洞窟
  ores: true         # 鉱石、砂/粘土/砂利
  vegetation: true   # 木、草、花、キノコ、サトウキビ
  lakes: true        # 水/溶岩の湖

structures:
  villages: true     # 村
  mineshafts: true   # 廃坑
  strongholds: true  # 要塞
  temples: true      # 砂漠の神殿 / 魔女の小屋
```

> 機能を無効にすると乱数列が変わり、雰囲気は残りますが既定の設定とは一致しなくなります。

### ライセンス / 作者

GNU Affero General Public License v3.0 — [LICENSE](LICENSE) を参照。
作者: **rpg636zjhi** — <https://github.com/rpg636zjhi/VFTGen>

---

## Português (Brasil)

**VFTGen** é um gerador de terreno para PocketMine-MP / Genisys que procura **recriar o clima**
do overworld clássico de **Minecraft: Pocket Edition 0.14.1**. Usa MT19937, ruído Perlin/Simplex,
camadas de biomas, interpolação do terreno, cavernas, decoração e estruturas — tudo no estilo vanilla
daquela época.

### Aviso legal

- VFTGen é um **projeto de fãs, não oficial**, destinado apenas a fins de estudo e uso pessoal.
- **Não é afiliado, endossado ou patrocinado** pela Mojang Studios ou Microsoft.
- "Minecraft" é uma marca registrada da Mojang AB. Todos os direitos pertencem aos seus respectivos donos.
- Este projeto **não distribui** o jogo nem arquivos de recursos.
- Se você é detentor de direitos e acredita que este projeto infringe seus direitos, entre em contato
  com o autor — o conteúdo relevante será **removido imediatamente**.
- O autor **não se responsabiliza** por qualquer uso deste projeto.

### Recursos

- **Aleatoriedade e ruído** — MT19937, ImprovedNoise, PerlinNoise, SimplexNoise, PerlinSimplexNoise.
- **Biomas** — pilha de camadas no estilo 1.7, 40 biomas base e variantes mutadas.
- **Terreno** — `getHeights → prepareHeights → buildSurfaces`, faixas de argila no mesa, podzol, neve, bedrock.
- **Cavernas** — escavação de cavernas grandes com detecção de água e lava abaixo de y=10.
- **Decoração** — minérios, areia/argila/cascalho, 9 espécies de árvores, grama, flores, cogumelos,
  cana-de-açúcar, cactos, arbustos secos, vitórias-régias, abóboras, fontes e lagos.
- **Estruturas** — vilas, minas abandonadas, fortalezas, templos do deserto e cabanas de bruxa.
- **Detalhes da superfície** — gelo em água fria, camadas de neve, vitórias-régias no pântano.

### Requisitos

| Requisito | Versão |
|---|---|
| PocketMine-MP / Genisys | API 2.0.0 (0.14.x) |
| PHP | 7.0+ (testado em 7.0–7.3) |

### Instalação

1. Copie a pasta `VFTGen` para `PocketMine/plugins/`.
2. Defina `level-type=vanilla` (ou `vftgen`) em `server.properties`.
3. Crie um mundo novo: faça backup e remova/renomeie as pastas antigas `world` e `nether`, depois inicie o servidor.

> O gerador só se aplica a **mundos novos**. Mundos existentes continuam usando o gerador salvo em `level.dat`.

### Comandos

| Comando | Descrição |
|---|---|
| `/vftgen info` | Seed do mundo, gerador ativo e geradores registrados |
| `/vftgen map [raio] [chunkX] [chunkZ]` | Mapa de altura da superfície |
| `/vftgen gen [chunkX] [chunkZ]` | Forçar a geração de um chunk |
| `/vftgen pop [chunkX] [chunkZ]` | Forçar a decoração (vegetação + estruturas) |
| `/vftgen biome [chunkX] [chunkZ]` | IDs e cores dos biomas do chunk |
| `/vftgen holes [chunkX] [chunkZ]` | Contar blocos de ar isolados |
| `/vftgen create <nome> [seed]` | Criar um novo mundo VFTGen |

### Configuração

```yaml
exact-float: false   # true = float32 estrito (mais próximo do clima retrô, 10–15% mais lento)

features:
  caves: true        # cavernas
  ores: true         # minérios, areia/argila/cascalho
  vegetation: true   # árvores, grama, flores, cogumelos, cana
  lakes: true        # lagos de água / lava

structures:
  villages: true     # vilas
  mineshafts: true   # minas abandonadas
  strongholds: true  # fortalezas
  temples: true      # templos do deserto / cabanas de bruxa
```

> Desativar recursos muda a sequência aleatória; o estilo continua, mas o mundo deixa de coincidir
> com a configuração padrão.

### Licença / Autor

GNU Affero General Public License v3.0 — veja [LICENSE](LICENSE).
Autor: **rpg636zjhi** — <https://github.com/rpg636zjhi/VFTGen>

---

<p align="center">Vanilla Flavor Terrain Generator · MCPE 0.14.1 · AGPL-3.0</p>