<?php

namespace App\Modules\Servers;

interface ServerModule
{

    public function slug(): string;

    public function name(): string;

    public function productConfigFields(): array;

    public function capabilities(): array;

    public function testConnection(\App\Models\Server $server): \App\Modules\ModuleResult;

    public function create(\App\Models\Service $service): \App\Modules\ModuleResult;

    public function suspend(\App\Models\Service $service, string $reason): \App\Modules\ModuleResult;

    public function unsuspend(\App\Models\Service $service): \App\Modules\ModuleResult;

    public function terminate(\App\Models\Service $service): \App\Modules\ModuleResult;

    public function changePackage(\App\Models\Service $service): \App\Modules\ModuleResult;

    public function changePassword(\App\Models\Service $service, string $password): \App\Modules\ModuleResult;

    public function usage(\App\Models\Service $service): \App\Modules\ModuleResult;

    public function ssoUrl(\App\Models\Service $service): \App\Modules\ModuleResult;

    public function serverInfo(\App\Models\Server $server): \App\Modules\ModuleResult;

    public function listAccounts(\App\Models\Server $server): \App\Modules\ModuleResult;

    public function adminUrl(\App\Models\Server $server): ?string;

    public function adminLogin(\App\Models\Server $server): \App\Modules\ModuleResult;

    public function adminLabel(): string;

    public function fieldOptions(\App\Models\Server $server, string $field, array $config = []): \App\Modules\ModuleResult;
}
