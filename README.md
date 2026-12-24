# libBossBar Virion

[![Build](https://github.com/newlandpe/libBossBar/actions/workflows/build.yml/badge.svg)](https://github.com/newlandpe/libBossBar/actions/workflows/build.yml)

`libBossBar` is a lightweight virion for creating and updating Bedrock boss bars in PocketMine-MP and Axolotl-PM plugins.

## Features

- **Independent Boss Bars**: Each instance gets a unique runtime ID, so one player can see several bars.
- **Player Visibility**: Show a bar to one player or a group, then hide it from one or all viewers.
- **Live Updates**: Change the title, progress, color, or overlay after showing the bar.
- **Protocol Integration**: Uses `BossEventPacket` and the `BossBarColor` and `BossBarOverlay` types.
- **Progress Validation**: Values must be finite and between `0.0` and `1.0`; invalid values throw `InvalidArgumentException`.
- **Weak Player Tracking**: A `WeakMap` tracks viewers without keeping disconnected players alive.

## Installation

Add `libBossBar` to the `libs` section of your plugin's `.poggit.yml`:

```yaml
projects:
  YourPlugin:
    path: ""
    type: plugin
    libs:
      - src: newlandpe/libBossBar/libBossBar
        version: ^0.1
```

## Usage

```php
<?php

use Newlandpe\BossBar\BossBar;
use pocketmine\network\mcpe\protocol\types\BossBarColor;
use pocketmine\network\mcpe\protocol\types\BossBarOverlay;
use pocketmine\player\Player;

function showWelcomeBar(Player $player) : void{
    $bar = new BossBar(
        "Welcome to NewLand",
        0.75,
        BossBarColor::BLUE,
        BossBarOverlay::PROGRESS
    );

    $bar->showTo($player);
    $bar->setTitle("Enjoy your stay!");
    $bar->setProgress(1.0);
    $bar->setColor(BossBarColor::GREEN);
    $bar->setOverlay(BossBarOverlay::NOTCHED_10);

    // Call this when the bar is no longer needed.
    $bar->hideFrom($player);
}
```

Progress values must be between `0.0` and `1.0`. Color and overlay values use the enums provided by the target PocketMine-MP or Axolotl-PM build.

## API

### `Newlandpe\BossBar\BossBar`

- `__construct(string $title = "", float $progress = 1.0, BossBarColor $color = BossBarColor::PURPLE, BossBarOverlay $overlay = BossBarOverlay::PROGRESS)`
- `showTo(Player $player) : self`
- `showToAll(array $players) : self`
- `hideFrom(Player $player) : self`
- `hideFromAll() : self`
- `setTitle(string $title) : self`
- `setProgress(float $progress) : self`
- `setColor(BossBarColor $color) : self`
- `setOverlay(BossBarOverlay $overlay) : self`
- `getTitle() : string`
- `getProgress() : float`
- `getColor() : BossBarColor`
- `getOverlay() : BossBarOverlay`
- `getPlayers() : array`

The bar sends updates only to players currently shown that bar. `hideFromAll()` clears its current audience; the same bar can be shown again later.

## License

This library is licensed under the CSSM Unlimited License v2.0 (CSSM-ULv2). Please note that this is a custom license. See the [LICENSE](LICENSE) file for details.
