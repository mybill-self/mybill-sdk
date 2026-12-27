<?php

namespace Modules\Servers\Acmepanel;

use App\Models\Server;
use App\Models\Service;
use App\Modules\ModuleResult;
use App\Modules\Servers\BaseServerModule;
use Illuminate\Http\Client\Response;

class AcmepanelModule extends BaseServerModule
{
    protected int $defaultPort = 8443;

    public function slug(): string
    {
        return 'acmepanel';
    }

    public function name(): string
    {
        return 'Acme Panel';
    }

    public function connectionFields(): array
    {
        return [
            'username' => 'Admin Username',
            'secret' => 'API Token',
            'secret_field' => 'access_hash',
            'port' => 8443,
            'hint' => 'Acme Panel → Settings → API Tokens.',
        ];
    }

    public function capabilities(): array
    {
        return ['create', 'suspend', 'unsuspend', 'terminate', 'change_package', 'change_password'];
    }

    public function productConfigFields(): array
    {
        return [
            ['key' => 'package', 'label' => 'Package', 'type' => 'text', 'required' => true, 'help' => 'The package name on the panel.'],
        ];
    }

    private function api(Server $server, string $method, string $path, array $data = [], ?Service $service = null): ModuleResult
    {
        $request = $this->http($server)->withToken((string) $server->access_hash);

        return $this->call(
            fn () => $request->send($method, $this->baseUrl($server).'/api/'.$path, $method === 'GET' ? ['query' => $data] : ['json' => $data]),
            $server, strtolower($method).' '.explode('/', $path)[0], $service, $data,
        );
    }

    protected function interpret(Response $response, string $action): ModuleResult
    {
        $json = (array) $response->json();

        return $response->successful() ? ModuleResult::ok('OK', $json) : ModuleResult::fail((string) ($json['message'] ?? 'Acme Panel returned HTTP '.$response->status().'.'));
    }

    private function account(Service $service, string $method, string $path = '', array $data = []): ModuleResult
    {
        return $this->api($this->server($service), $method, 'accounts/'.rawurlencode((string) $service->username).$path, $data, $service);
    }

    public function testConnection(Server $server): ModuleResult
    {
        $r = $this->api($server, 'GET', 'version');

        return $r->success ? ModuleResult::ok('Connected to Acme Panel.') : $r;
    }

    public function create(Service $service): ModuleResult
    {
        $r = $this->api($this->server($service), 'POST', 'accounts', [
            'username' => $service->username, 'password' => $service->password, 'domain' => $service->domain,
            'email' => $service->client?->email, 'package' => $this->packageName($service),
        ], $service);

        return $r->success ? ModuleResult::ok('Account created.') : $r;
    }

    public function suspend(Service $service, string $reason): ModuleResult
    {
        return $this->account($service, 'POST', '/suspend', ['reason' => $reason]);
    }

    public function unsuspend(Service $service): ModuleResult
    {
        return $this->account($service, 'POST', '/unsuspend');
    }

    public function terminate(Service $service): ModuleResult
    {
        return $this->account($service, 'DELETE');
    }

    public function changePackage(Service $service): ModuleResult
    {
        return $this->account($service, 'PUT', '/package', ['package' => $this->packageName($service)]);
    }

    public function changePassword(Service $service, string $password): ModuleResult
    {
        return $this->account($service, 'PUT', '/password', ['password' => $password]);
    }
}
