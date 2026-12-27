# Cloud provider

Extend `App\Modules\Infra\BaseInfraProvider`. Example: [acmecloud](../examples/acmecloud).

| Method | What it does |
| --- | --- |
| `serverTypes()` | One or more of `vps`, `dedicated`, `cloud` |
| `testConnection()` | Checks the API details |
| `listServers()` | `ModuleResult::ok('OK', ['servers' => [...]])`. Build each one with `self::server()` |
| `power($serverId, $action)` | `start`, `stop` or `reboot` |

These are optional: `serverDetails()`, `osTemplates()`, `reinstall()`, `consoleAccess()`, `networkInfo()`, `setReverseDns()` and `rescueMode()`. List the ones a server supports in `serverFeatures()`.

## Helpers

- `self::server($id, $name, $type, $status, $ip, $location, $plan)` makes a server row and works out if it is running.
- `$this->config('api_token')` reads a setting.
- `$this->log()` writes to the module log and hides common secrets.
