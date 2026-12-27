<?php

namespace App\Modules\Infra;

interface InfraProviderModule
{

    public function slug(): string;

    public function name(): string;

    public function description(): string;

    public function website(): ?string;

    public function configFields(): array;

    public function serverTypes(): array;

    public function setProvider(\App\Models\InfraProvider $provider): static;

    public function testConnection(): \App\Modules\ModuleResult;

    public function listServers(): \App\Modules\ModuleResult;

    public function power(string $serverId, string $action): \App\Modules\ModuleResult;

    public function serverDetails(string $serverId): \App\Modules\ModuleResult;

    public function serverFeatures(string $serverId): array;

    public function osTemplates(string $serverId): \App\Modules\ModuleResult;

    public function reinstall(string $serverId, string $template, ?string $hostname): \App\Modules\ModuleResult;

    public function consoleAccess(string $serverId): \App\Modules\ModuleResult;

    public function requestConsole(string $serverId, ?string $clientIp): \App\Modules\ModuleResult;

    public function networkInfo(string $serverId): \App\Modules\ModuleResult;

    public function setReverseDns(string $serverId, string $ip, ?string $ptr): \App\Modules\ModuleResult;

    public function rescueMode(string $serverId, bool $enable): \App\Modules\ModuleResult;
}
