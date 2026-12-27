<?php

namespace Modules\DomainProviders\Acmedomains;

use App\Modules\ModuleResult;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class Client
{
    public ?string $lastBody = null;

    public function __construct(private string $base, private string $key) {}

    public function send(string $method, string $path, array $data): ModuleResult
    {
        try {
            $response = Http::timeout(45)->connectTimeout(10)->acceptJson()->withToken($this->key)
                ->send($method, $this->base.$path, $method === 'GET' ? ['query' => $data] : ['json' => $data]);
        } catch (ConnectionException) {
            return ModuleResult::fail('Could not reach Acme Domains.', [], uncertain: $method !== 'GET');
        }
        $this->lastBody = $response->body();
        $json = (array) $response->json();
        if ($response->successful()) {
            return ModuleResult::ok('OK', $json);
        }

        return ModuleResult::fail((string) ($json['message'] ?? 'Acme Domains returned HTTP '.$response->status().'.'), [], uncertain: $response->serverError() && $method !== 'GET');
    }
}
