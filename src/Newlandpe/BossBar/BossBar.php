<?php

declare(strict_types=1);

namespace Newlandpe\BossBar;

use InvalidArgumentException;
use pocketmine\entity\Entity;
use pocketmine\network\mcpe\protocol\BossEventPacket;
use pocketmine\network\mcpe\protocol\types\BossBarColor;
use pocketmine\network\mcpe\protocol\types\BossBarOverlay;
use pocketmine\player\Player;
use WeakMap;

/**
 * Represents one client-side Bedrock boss bar.
 *
 * Each instance uses its own runtime ID, so a player may see multiple bars
 * created by this virion at the same time.
 */
final class BossBar{
	private int $id;
	private string $title;
	private float $progress;
	private int|BossBarColor $color;
	private int|BossBarOverlay $overlay;

	/** @var WeakMap<Player, true> */
	private WeakMap $players;

	public function __construct(
		string $title = "",
		float $progress = 1.0,
		int|BossBarColor $color = BossBarColor::PURPLE,
		int|BossBarOverlay $overlay = BossBarOverlay::PROGRESS,
		private bool $usePlayerActorId = false
	){
		$this->setProgressValue($progress);
		$this->id = Entity::nextRuntimeId();
		$this->title = $title;
		$this->progress = $progress;
		$this->color = $color;
		$this->overlay = $overlay;
		$this->players = new WeakMap();
	}

	public function getId() : int{
		return $this->id;
	}

	public function getTitle() : string{
		return $this->title;
	}

	public function getProgress() : float{
		return $this->progress;
	}

	public function getColor() : int|BossBarColor{
		return $this->color;
	}

	public function getOverlay() : int|BossBarOverlay{
		return $this->overlay;
	}

	/** @return list<Player> */
	public function getPlayers() : array{
		$players = [];
		foreach($this->players as $player => $_){
			$players[] = $player;
		}
		return $players;
	}

	public function showTo(Player $player) : self{
		if(!$player->isConnected()){
			return $this;
		}

		$this->players[$player] = true;
		// PMMP 5.44 uses integer constants; newer releases use enum cases.
		$this->send($player, BossEventPacket::show($this->getActorId($player), $this->title, $this->progress, $this->color, $this->overlay));
		return $this;
	}

	/** @param list<Player> $players */
	public function showToAll(array $players) : self{
		foreach($players as $player){
			$this->showTo($player);
		}
		return $this;
	}

	public function hideFrom(Player $player) : self{
		if(isset($this->players[$player])){
			if($player->isConnected()){
				$this->send($player, BossEventPacket::hide($this->getActorId($player)));
			}
			unset($this->players[$player]);
		}
		return $this;
	}

	public function hideFromAll() : self{
		foreach($this->getPlayers() as $player){
			$this->hideFrom($player);
		}
		return $this;
	}

	public function setTitle(string $title) : self{
		$this->title = $title;
		foreach($this->connectedPlayers() as $player){
			$this->send($player, BossEventPacket::title($this->getActorId($player), $title));
		}
		return $this;
	}

	public function setProgress(float $progress) : self{
		$this->setProgressValue($progress);
		$this->progress = $progress;
		foreach($this->connectedPlayers() as $player){
			$this->send($player, BossEventPacket::healthPercent($this->getActorId($player), $progress));
		}
		return $this;
	}

	public function setColor(int|BossBarColor $color) : self{
		$this->color = $color;
		$this->sendProperties();
		return $this;
	}

	public function setOverlay(int|BossBarOverlay $overlay) : self{
		$this->overlay = $overlay;
		$this->sendProperties();
		return $this;
	}

	/** @return list<Player> */
	private function connectedPlayers() : array{
		$connected = [];
		foreach($this->getPlayers() as $player){
			if($player->isConnected()){
				$connected[] = $player;
			}else{
				unset($this->players[$player]);
			}
		}
		return $connected;
	}

	private function sendProperties() : void{
		foreach($this->connectedPlayers() as $player){
			$this->send($player, BossEventPacket::properties($this->getActorId($player), $this->color, $this->overlay));
		}
	}

	private function getActorId(Player $player) : int{
		return $this->usePlayerActorId ? $player->getId() : $this->id;
	}

	private function send(Player $player, BossEventPacket $packet) : void{
		$player->getNetworkSession()->sendDataPacket($packet);
	}

	private function setProgressValue(float $progress) : void{
		if(!is_finite($progress) || $progress < 0.0 || $progress > 1.0){
			throw new InvalidArgumentException("Boss bar progress must be between 0.0 and 1.0");
		}
	}
}
