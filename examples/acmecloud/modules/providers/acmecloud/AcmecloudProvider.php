<?php

namespace Modules\Providers\Acmecloud;

use App\Modules\Infra\BaseInfraProvider;
use App\Modules\ModuleResult;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class AcmecloudProvider extends BaseInfraProvider
{
    public function slug(): string
    {
        return 'acmecloud';
    }

    public function name(): string
    {
        return 'Acme Cloud';
    }

    public function description(): string
    {
        return 'List and control Acme Cloud servers.';
    }

    public function website(): ?string
    {
        return 'https://example.com';
    }

    public function configFields(): array
    {
        return [
            ['key' => 'api_token', 'label' => 'API Token', 'type' => 'password', 'required' => true, 'help' => 'Acme Cloud → Account → API Tokens.'],
        ];
    }

    public function serverTypes(): array
    {
        return ['vps'];
    }

    private function api(string $method, string $path, array $data = []): ModuleResult
    {
        try {
            $response = Http::timeout(45)->connectTimeout(10)->acceptJson()->withToken((string) $this->config('api_token'))
                ->send($method, 'https://api.example.com/v1/'.$path, $method === 'GET' ? ['query' => $data] : ['json' => $data]);
        } catch (ConnectionException) {
            return ModuleResult::fail('Could not reach Acme Cloud.', [], uncertain: $method !== 'GET');
        }
        $this->log($method.' '.$path, $data, $response->body(), $response->successful());

        return $response->successful() ? ModuleResult::ok('OK', (array) $response->json()) : ModuleResult::fail('Acme Cloud returned HTTP '.$response->status().'.');
    }

    public function testConnection(): ModuleResult
    {
        $r = $this->api('GET', 'account');

        return $r->success ? ModuleResult::ok('Connected to Acme Cloud.') : $r;
    }

    public function listServers(): ModuleResult
    {
        $r = $this->api('GET', 'servers');
        if (! $r->success) {
            return $r;
        }

        return ModuleResult::ok('OK', ['servers' => array_map(fn ($s) => self::server(
            (string) $s['id'], (string) $s['name'], 'vps', (string) $s['status'], $s['ip'] ?? null, $s['location'] ?? null, $s['plan'] ?? null,
        ), $r->data['servers'] ?? [])]);
    }

    public function power(string $serverId, string $action): ModuleResult
    {
        return in_array($action, ['start', 'stop', 'reboot'], true)
            ? $this->api('POST', 'servers/'.rawurlencode($serverId).'/'.$action)
            : self::unknownAction($action);
    }
}
