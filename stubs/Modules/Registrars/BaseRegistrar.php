<?php

namespace App\Modules\Registrars;

abstract class BaseRegistrar implements \App\Modules\Registrars\RegistrarModule
{
    protected ?\App\Models\Registrar $registrar = null;

    public function setRegistrar(\App\Models\Registrar $registrar): static
    {
        return $this;
    }

    protected function config(string $key, mixed $default = null): mixed
    {
        return null;
    }

    protected function testMode(): bool
    {
        return false;
    }

    public function capabilities(): array
    {
        return [];
    }

    public function description(): string
    {
        return '';
    }

    public function website(): ?string
    {
        return null;
    }

    public function checkAvailability(string $sld, array $tlds): \App\Modules\ModuleResult
    {
        return \App\Modules\ModuleResult::unsupported('checkAvailability');
    }

    public function transfer(\App\Models\Domain $domain): \App\Modules\ModuleResult
    {
        return \App\Modules\ModuleResult::unsupported('transfer');
    }

    public function getNameservers(\App\Models\Domain $domain): \App\Modules\ModuleResult
    {
        return \App\Modules\ModuleResult::unsupported('getNameservers');
    }

    public function saveNameservers(\App\Models\Domain $domain, array $nameservers): \App\Modules\ModuleResult
    {
        return \App\Modules\ModuleResult::unsupported('saveNameservers');
    }

    public function setLock(\App\Models\Domain $domain, bool $locked): \App\Modules\ModuleResult
    {
        return \App\Modules\ModuleResult::unsupported('setLock');
    }

    public function getEppCode(\App\Models\Domain $domain): \App\Modules\ModuleResult
    {
        return \App\Modules\ModuleResult::unsupported('getEppCode');
    }

    public function setPrivacy(\App\Models\Domain $domain, bool $enabled): \App\Modules\ModuleResult
    {
        return \App\Modules\ModuleResult::unsupported('setPrivacy');
    }

    public function getDnsRecords(\App\Models\Domain $domain): \App\Modules\ModuleResult
    {
        return \App\Modules\ModuleResult::unsupported('getDnsRecords');
    }

    public function saveDnsRecords(\App\Models\Domain $domain, array $records): \App\Modules\ModuleResult
    {
        return \App\Modules\ModuleResult::unsupported('saveDnsRecords');
    }

    public function tldPricing(): \App\Modules\ModuleResult
    {
        return \App\Modules\ModuleResult::unsupported('tldPricing');
    }

    protected static function pricingResult(?string $currency, array $rows): \App\Modules\ModuleResult
    {
        return \App\Modules\ModuleResult::unsupported('pricingResult');
    }

    protected static function priceRow(array $item): array
    {
        return [];
    }

    protected function contact(\App\Models\Domain $domain): array
    {
        return [];
    }

    protected function log(string $action, ?\App\Models\Domain $domain, array $request, ?string $response, bool $success): void
    {
    }

    protected function dialParts(array $contact): array
    {
        return [];
    }

    protected function storedHandle(\App\Models\Domain $domain, string $key): ?string
    {
        return null;
    }

    protected function rememberHandle(\App\Models\Domain $domain, string $key, string $handle): void
    {
    }

    protected static function splitDomain(string $domain): array
    {
        return [];
    }
}
