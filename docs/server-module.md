# Server module

Extend `App\Modules\Servers\BaseServerModule`. Example: [acmepanel](../examples/acmepanel).

List what you support in `capabilities()`: `create`, `suspend`, `unsuspend`, `terminate`, `change_package`, `change_password`, `usage`, `sso`.

| Method | What it does |
| --- | --- |
| `connectionFields()` | The labels on the server form (see below) |
| `productConfigFields()` | Settings on each product, such as the package. Read them from `$service->product->module_config` |
| `testConnection($server)` | Checks the saved server details |
| `create($service)` | Creates the account. MyBill has already set `$service->username` and `$service->password` |
| `suspend()`, `unsuspend()`, `terminate()` | Needed. Return a `ModuleResult` |
| `changePassword($service, $password)` | MyBill saves the new password when this succeeds |
| `ssoUrl($service)` | `ModuleResult::ok('OK', ['url' => 'https://...'])` |
| `interpret($response, $action)` | Turns an HTTP response into a `ModuleResult`. `$this->call()` uses it |

## The server form

```php
public function connectionFields(): array
{
    return [
        'username' => 'Admin Username',
        'secret' => 'API Token',
        'secret_field' => 'access_hash',
        'port' => 8443,
        'hint' => 'Panel > Settings > API Tokens.',
    ];
}
```

Set `username` to `null` to hide that box. `secret_field` is `access_hash` or `password`, and you read it with `$server->access_hash` or `$server->password`. Set `$defaultPort` to the same port.

## Helpers

- `$this->server($service)`, `$this->packageName($service)`, `$this->baseUrl($server)` and `$this->http($server)`.
- `$this->call()` sends the request, handles errors and writes the module log.
