<?php

namespace Modules\DomainProviders\Acmedomains;

use App\Models\Domain;
use App\Modules\ModuleResult;
use App\Modules\Registrars\BaseRegistrar;

class AcmedomainsRegistrar extends BaseRegistrar
{
    public function slug(): string
    {
        return 'acmedomains';
    }

    public function name(): string
    {
        return 'Acme Domains';
    }

    public function description(): string
    {
        return 'Register and manage domains through Acme Domains.';
    }

    public function website(): ?string
    {
        return 'https://example.com';
    }

    public function configFields(): array
    {
        return [
            ['key' => 'api_key', 'label' => 'API Key', 'type' => 'password', 'required' => true, 'help' => 'Acme Domains → Reseller → API.'],
        ];
    }

    public function capabilities(): array
    {
        return ['availability', 'register', 'transfer', 'renew', 'sync', 'nameservers'];
    }

    private function api(string $method, string $path, array $data = [], ?Domain $domain = null): ModuleResult
    {
        $base = $this->testMode() ? 'https://sandbox.example.com/v1/' : 'https://api.example.com/v1/';
        $client = new Client($base, (string) $this->config('api_key'));
        $result = $client->send($method, $path, $data);
        $this->log($method.' '.$path, $domain, $data, $client->lastBody, $result->success);

        return $result;
    }

    public function testConnection(): ModuleResult
    {
        $r = $this->api('GET', 'account');

        return $r->success ? ModuleResult::ok('Connected to Acme Domains.') : $r;
    }

    public function checkAvailability(string $sld, array $tlds): ModuleResult
    {
        $names = array_map(fn ($tld) => strtolower($sld.'.'.ltrim($tld, '.')), $tlds);
        $r = $this->api('POST', 'domains/check', ['domains' => array_values($names)]);
        if (! $r->success) {
            return $r;
        }
        $results = [];
        foreach ($names as $name) {
            $results[$name] = isset($r->data[$name]) ? (bool) $r->data[$name] : null;
        }

        return ModuleResult::ok('OK', ['results' => $results]);
    }

    public function register(Domain $domain): ModuleResult
    {
        return $this->api('POST', 'domains', [
            'domain' => $domain->domain,
            'years' => max(1, (int) $domain->registration_period),
            'contact' => $this->contact($domain),
            'nameservers' => array_values(array_filter($domain->nameservers ?? [])),
        ], $domain);
    }

    public function transfer(Domain $domain): ModuleResult
    {
        return $this->api('POST', 'transfers', [
            'domain' => $domain->domain,
            'auth_code' => (string) $domain->epp_code,
            'contact' => $this->contact($domain),
        ], $domain);
    }

    public function renew(Domain $domain, int $years): ModuleResult
    {
        return $this->api('POST', 'domains/'.rawurlencode($domain->domain).'/renew', ['years' => max(1, $years)], $domain);
    }

    public function sync(Domain $domain): ModuleResult
    {
        $r = $this->api('GET', 'domains/'.rawurlencode($domain->domain), [], $domain);
        if (! $r->success) {
            return $r;
        }

        return ModuleResult::ok('OK', array_filter([
            'status' => match ($r->data['status'] ?? '') {
                'active' => 'active',
                'expired' => 'expired',
                default => null,
            },
            'expiry_date' => ! empty($r->data['expires_at']) ? date('Y-m-d', strtotime((string) $r->data['expires_at'])) : null,
        ]));
    }

    public function getNameservers(Domain $domain): ModuleResult
    {
        $r = $this->api('GET', 'domains/'.rawurlencode($domain->domain), [], $domain);

        return $r->success ? ModuleResult::ok('OK', ['nameservers' => array_values((array) ($r->data['nameservers'] ?? []))]) : $r;
    }

    public function saveNameservers(Domain $domain, array $nameservers): ModuleResult
    {
        return $this->api('PUT', 'domains/'.rawurlencode($domain->domain).'/nameservers', ['nameservers' => array_values(array_filter($nameservers))], $domain);
    }
}
