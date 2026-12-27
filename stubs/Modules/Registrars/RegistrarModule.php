<?php

namespace App\Modules\Registrars;

interface RegistrarModule
{

    public function slug(): string;

    public function name(): string;

    public function configFields(): array;

    public function capabilities(): array;

    public function description(): string;

    public function website(): ?string;

    public function setRegistrar(\App\Models\Registrar $registrar): static;

    public function testConnection(): \App\Modules\ModuleResult;

    public function checkAvailability(string $sld, array $tlds): \App\Modules\ModuleResult;

    public function register(\App\Models\Domain $domain): \App\Modules\ModuleResult;

    public function transfer(\App\Models\Domain $domain): \App\Modules\ModuleResult;

    public function renew(\App\Models\Domain $domain, int $years): \App\Modules\ModuleResult;

    public function sync(\App\Models\Domain $domain): \App\Modules\ModuleResult;

    public function getNameservers(\App\Models\Domain $domain): \App\Modules\ModuleResult;

    public function saveNameservers(\App\Models\Domain $domain, array $nameservers): \App\Modules\ModuleResult;

    public function setLock(\App\Models\Domain $domain, bool $locked): \App\Modules\ModuleResult;

    public function getEppCode(\App\Models\Domain $domain): \App\Modules\ModuleResult;

    public function setPrivacy(\App\Models\Domain $domain, bool $enabled): \App\Modules\ModuleResult;

    public function getDnsRecords(\App\Models\Domain $domain): \App\Modules\ModuleResult;

    public function saveDnsRecords(\App\Models\Domain $domain, array $records): \App\Modules\ModuleResult;

    public function tldPricing(): \App\Modules\ModuleResult;
}
