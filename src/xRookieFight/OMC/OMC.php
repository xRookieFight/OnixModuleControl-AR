<?php

namespace xRookieFight\OMC;

use aquarelay\event\Listener;
use aquarelay\plugin\Plugin;
use aquarelay\utils\InstanceTrait;

class OMC extends Plugin implements Listener
{

	use InstanceTrait;

	/** @var array<string, mixed> */
	public array $moduleConfig = [];

	/** @var string */
	public string $onixHeader;

	public function onEnable(): void
	{
		self::setInstance($this);
		$this->saveDefaultConfig();
		$this->buildModuleConfig();

		$this->registerEvent(new PlayerListener());
	}

	private function buildModuleConfig() : void{
		$config = $this->getConfig();

		$this->onixHeader = $config->get("onix_header", "onix_client_event:restrict_features");

		$this->moduleConfig = [
			"client_modules" => [],
			"server_name" => $config->get("server_name", "AquaRelay Server")
		];

		if (($msg = $config->get("notification_message", "")) !== "") {
			$this->moduleConfig["notification_message"] = $msg;
		}

		$this->applyModuleList(
			$config->get("blocked_modules", []),
			fn(array &$module, array $data) => $this->applyBlock($module, $data)
		);

		$this->applyModuleList(
			$config->get("forced_modules", []),
			fn(array &$module, array $data) => $this->applyForce($module, $data)
		);

		$this->applyModuleList(
			$config->get("module_settings", []),
			fn(array &$module, array $data) => $this->applySettings($module, $data)
		);
	}

	/**
	 * @param array<string, array> $modules
	 */
	private function applyModuleList(array $modules, \Closure $handler) : void{
		foreach ($modules as $name => $data) {
			$module = &$this->moduleConfig["onix_client_modules"][$name];
			$module ??= [];

			$handler($module, $data);
		}
	}

	private function applyBlock(array &$module, array $data) : void{
		$module["block"] = true;
		$this->applyReason($module, $data);
	}

	private function applyForce(array &$module, array $data) : void{
		$module["force_enable"] = true;
		$this->applyReason($module, $data);
		$this->applySettings($module, $data);
	}

	private function applySettings(array &$module, array $data) : void{
		if (!isset($data["settings"]) || !is_array($data["settings"])) {
			return;
		}

		$module["settings"] ??= [];
		foreach ($data["settings"] as $setting => $values) {
			$module["settings"][$setting] = $values;
		}
	}

	private function applyReason(array &$module, array $data) : void{
		if (isset($data["restriction_reason"])) {
			$module["restriction_reason"] = $data["restriction_reason"];
		}
	}
}