<?php

namespace App\Modules\Infra;

abstract class BaseInfraProvider implements \App\Modules\Infra\InfraProviderModule
{
    public const ACTIONS = ['start', 'stop', 'reboot'];
    protected ?\App\Models\InfraProvider $provider = null;

    public function setProvider(\App\Models\InfraProvider $provider): static
    {
        return $this;
    }

    public function description(): string
    {
        return '';
    }

    public function website(): ?string
    {
        return null;
    }

    public function setupGuide(): ?array
    {
        return null;
    }

    public function serverDetails(string $serverId): \App\Modules\ModuleResult
    {
        return \App\Modules\ModuleResult::unsupported('serverDetails');
    }

    public function serverFeatures(string $serverId): array
    {
        return [];
    }

    public function osTemplates(string $serverId): \App\Modules\ModuleResult
    {
        return \App\Modules\ModuleResult::unsupported('osTemplates');
    }

    public function reinstall(string $serverId, string $template, ?string $hostname): \App\Modules\ModuleResult
    {
        return \App\Modules\ModuleResult::unsupported('reinstall');
    }

    public function consoleAccess(string $serverId): \App\Modules\ModuleResult
    {
        return \App\Modules\ModuleResult::unsupported('consoleAccess');
    }

    public function requestConsole(string $serverId, ?string $clientIp): \App\Modules\ModuleResult
    {
        return \App\Modules\ModuleResult::unsupported('requestConsole');
    }

    public function networkInfo(string $serverId): \App\Modules\ModuleResult
    {
        return \App\Modules\ModuleResult::unsupported('networkInfo');
    }

    public function setReverseDns(string $serverId, string $ip, ?string $ptr): \App\Modules\ModuleResult
    {
        return \App\Modules\ModuleResult::unsupported('setReverseDns');
    }

    public function rescueMode(string $serverId, bool $enable): \App\Modules\ModuleResult
    {
        return \App\Modules\ModuleResult::unsupported('rescueMode');
    }

    protected function config(string $key, mixed $default = null): mixed
    {
        return null;
    }

    protected static function server(string $id, string $name, string $type, string $status, ?string $ip = null, ?string $location = null, ?string $plan = null, array $actions = self::ACTIONS): array
    {
        return [];
    }

    protected static function unknownAction(string $action): \App\Modules\ModuleResult
    {
        return \App\Modules\ModuleResult::unsupported('unknownAction');
    }

    protected function log(string $action, array $request, ?string $response, bool $success): void
    {
    }
}
