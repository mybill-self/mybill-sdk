<?php

namespace App\Modules\Servers;

abstract class BaseServerModule implements \App\Modules\Servers\ServerModule
{
    protected int $defaultPort = 443;

    public function capabilities(): array
    {
        return [];
    }

    public function productConfigFields(): array
    {
        return [];
    }

    public function changePackage(\App\Models\Service $service): \App\Modules\ModuleResult
    {
        return \App\Modules\ModuleResult::unsupported('changePackage');
    }

    public function changePassword(\App\Models\Service $service, string $password): \App\Modules\ModuleResult
    {
        return \App\Modules\ModuleResult::unsupported('changePassword');
    }

    public function usage(\App\Models\Service $service): \App\Modules\ModuleResult
    {
        return \App\Modules\ModuleResult::unsupported('usage');
    }

    public function changeDomain(\App\Models\Service $service, string $domain, bool $keepOld = true): \App\Modules\ModuleResult
    {
        return \App\Modules\ModuleResult::unsupported('changeDomain');
    }

    public function setShell(\App\Models\Service $service, bool $enabled): \App\Modules\ModuleResult
    {
        return \App\Modules\ModuleResult::unsupported('setShell');
    }

    public function shellStatus(\App\Models\Service $service): \App\Modules\ModuleResult
    {
        return \App\Modules\ModuleResult::unsupported('shellStatus');
    }

    public function ssoUrl(\App\Models\Service $service): \App\Modules\ModuleResult
    {
        return \App\Modules\ModuleResult::unsupported('ssoUrl');
    }

    public function serverInfo(\App\Models\Server $server): \App\Modules\ModuleResult
    {
        return \App\Modules\ModuleResult::unsupported('serverInfo');
    }

    public function listAccounts(\App\Models\Server $server): \App\Modules\ModuleResult
    {
        return \App\Modules\ModuleResult::unsupported('listAccounts');
    }

    public function adminUrl(\App\Models\Server $server): ?string
    {
        return null;
    }

    public function adminLogin(\App\Models\Server $server): \App\Modules\ModuleResult
    {
        return \App\Modules\ModuleResult::unsupported('adminLogin');
    }

    public function websites(\App\Models\Service $service): \App\Modules\ModuleResult
    {
        return \App\Modules\ModuleResult::unsupported('websites');
    }

    public function osField(): ?string
    {
        return null;
    }

    public function fieldOptions(\App\Models\Server $server, string $field, array $config = []): \App\Modules\ModuleResult
    {
        return \App\Modules\ModuleResult::unsupported('fieldOptions');
    }

    public function adminLabel(): string
    {
        return '';
    }

    protected function baseUrl(\App\Models\Server $server): string
    {
        return '';
    }

    protected function http(\App\Models\Server $server): \Illuminate\Http\Client\PendingRequest
    {
        throw new \LogicException('This works only inside MyBill.');
    }

    protected function server(\App\Models\Service $service): \App\Models\Server
    {
        throw new \LogicException('This works only inside MyBill.');
    }

    protected function packageName(\App\Models\Service $service): string
    {
        return '';
    }

    public static function generateUsername(?string $domain): string
    {
        return '';
    }

    public static function generatePassword(): string
    {
        return '';
    }

    protected function call(callable $fn, \App\Models\Server $server, string $action, ?\App\Models\Service $service, array $requestLog): \App\Modules\ModuleResult
    {
        return \App\Modules\ModuleResult::unsupported('call');
    }

    abstract protected function interpret(\Illuminate\Http\Client\Response $response, string $action): \App\Modules\ModuleResult;

    protected function logCall(?\App\Models\Server $server, string $action, ?\App\Models\Service $service, array $request, ?string $response, bool $success): void
    {
    }
}
