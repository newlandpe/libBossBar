# <img src=".github/logo.png" align="right" width="128" alt="libBossBar logo">libBossBar Virion [![Build](https://github.com/newlandpe/libBossBar/actions/workflows/build.yml/badge.svg)](https://github.com/newlandpe/libBossBar/actions/workflows/build.yml)

`libBossBar` is a lightweight virion for creating and updating Bedrock boss bars in PocketMine-MP and Axolotl-PM plugins.

## Features

- **Player-Scoped Boss Bars**: Each viewer's actor ID is used for the packets sent to that player.
- **Player Visibility**: Show a bar to one player or a group, then hide it from one or all viewers.
- **Live Updates**: Change the title, progress, color, or overlay after showing the bar.
- **Protocol Integration**: Uses `BossEventPacket` and the color and overlay values provided by PocketMine-MP or Axolotl-PM.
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
        version: ^0.1.3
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

Progress values must be between `0.0` and `1.0`. Pass color and overlay constants from the target PocketMine-MP or Axolotl-PM build. Older builds expose these constants as integers; newer builds expose them as enum cases.

The Bedrock protocol identifies a boss bar by actor ID. Since this library uses each viewer's actor ID, show at most one bar to a player at a time; multiple bars sent to the same player share that protocol ID.

## API Reference

### `Newlandpe\BossBar\BossBar`

Represents a client-side Bedrock boss bar that can be shown to multiple players.

- `__construct(string $title = "", float $progress = 1.0, int|BossBarColor $color = BossBarColor::PURPLE, int|BossBarOverlay $overlay = BossBarOverlay::PROGRESS)`: Creates a boss bar with the given title, progress, color, and overlay.
- `getId(): int`: Returns the unique runtime ID assigned to this `BossBar` instance.
- `showTo(Player $player): self`: Shows this bar to a player.
- `showToAll(array $players): self`: Shows this bar to each player in the array.
- `hideFrom(Player $player): self`: Hides this bar from a player who is currently viewing it.
- `hideFromAll(): self`: Hides this bar from every current viewer.
- `setTitle(string $title): self`: Changes the title for all current viewers.
- `setProgress(float $progress): self`: Changes the progress for all current viewers. The value must be finite and between `0.0` and `1.0`.
- `setColor(int|BossBarColor $color): self`: Changes the bar color for all current viewers.
- `setOverlay(int|BossBarOverlay $overlay): self`: Changes the overlay style for all current viewers.
- `getTitle(): string`: Returns the current title.
- `getProgress(): float`: Returns the current progress value.
- `getColor(): int|BossBarColor`: Returns the current bar color.
- `getOverlay(): int|BossBarOverlay`: Returns the current overlay style.
- `getPlayers(): array`: Returns the players currently viewing this bar.

The bar sends updates only to connected players currently viewing it. `hideFromAll()` clears its audience, and the same instance can be shown again later.

## Contributing

Contributions are welcome and appreciated! Here's how you can contribute:

1. Fork the project
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

Please make sure to update tests as appropriate and adhere to the existing coding style.

## License

This library is licensed under the CSSM Unlimited License v2.0 (CSSM-ULv2). Please note that this is a custom license. See the [LICENSE](LICENSE) file for details.
