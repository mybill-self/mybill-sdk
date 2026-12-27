# Domain registrar

Extend `App\Modules\Registrars\BaseRegistrar`. Example: [acmedomains](../examples/acmedomains).

List what you support in `capabilities()`: `availability`, `register`, `transfer`, `renew`, `sync`, `nameservers`, `lock`, `epp`, `privacy`, `dns`, `pricing`. Methods you leave out answer "not supported".

| Method | Return in `data` |
| --- | --- |
| `checkAvailability($sld, $tlds)` | `['results' => ['example.com' => true]]`. Use `true`, `false`, or `null` if unknown |
| `sync($domain)` | `['status' => 'active', 'expiry_date' => '2027-01-31']` |
| `getNameservers($domain)` | `['nameservers' => ['ns1.example.com', 'ns2.example.com']]` |
| `getDnsRecords($domain)` | `['records' => [['host' => '@', 'type' => 'A', 'value' => '192.0.2.1', 'ttl' => 3600, 'priority' => null]]]` |
| `testConnection()`, `register()`, `transfer()`, `renew()`, `saveNameservers()` | Nothing extra |

## Helpers

- `$this->config('api_key')` reads a setting, and `$this->testMode()` tells you if test mode is on.
- `$this->contact($domain)` gives the owner's details.
- `$this->log()` writes to the module log and hides common secrets.

Registering, transferring and renewing cost money. If the connection drops during one of them, return `ModuleResult::fail($message, [], uncertain: true)`.
