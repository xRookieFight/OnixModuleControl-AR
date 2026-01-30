<?php

namespace xRookieFight\OMC;

use aquarelay\event\default\player\PlayerJoinEvent;
use aquarelay\event\Listener;
use pocketmine\network\mcpe\protocol\ScriptMessagePacket;

class PlayerListener implements Listener
{
	public function onJoin(PlayerJoinEvent $event) : void{
		$event->getPlayer()->getNetworkSession()->sendDataPacket(
			ScriptMessagePacket::create(
				OMC::getInstance()->onixHeader,
				json_encode(OMC::getInstance()->moduleConfig, JSON_UNESCAPED_UNICODE)
			)
		);
	}
}