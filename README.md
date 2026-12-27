# MyBill Module SDK

Build your own modules for [MyBill](https://mybill.com.bd) and install them from **App Store > Modules > Upload Module**. MyBill itself does not need to be changed or updated.

> **Needs MyBill 1.0.64, which is coming soon.** You can build and check modules now, and upload them once your site has that version.

You can build four kinds of module:

| Type | `kind` in package.json | Where it shows up in MyBill | Guide |
| --- | --- | --- | --- |
| Payment gateway | `payment-gateways` | Settings > Payment Gateways, and at checkout | [Guide](docs/payment-gateway.md) |
| Domain registrar | `domain_providers` | Settings > Domain Registrars, and domain search | [Guide](docs/domain-registrar.md) |
| Server module | `servers` | Settings > Servers, and product module settings | [Guide](docs/server-module.md) |
| Cloud provider | `providers` | App Store > Providers | [Guide](docs/cloud-provider.md) |

## Quick start

You need PHP 8.3 or newer with the zip extension.

```sh
php bin/mybill-module new gateway superpay "Super Pay"
php bin/mybill-module check superpay
php bin/mybill-module pack superpay
```

`new` copies a working example. `check` finds common mistakes. `pack` checks again and makes `dist/superpay-1.0.0.zip`, which you upload to MyBill.

Use `gateway`, `registrar`, `server` or `provider` as the type.

## What a module looks like

```
superpay/
  package.json
  modules/payment-gateways/superpay/SuperpayGateway.php
  public/images/gateways/superpay.svg
```

- The main file name ends in `Gateway`, `Registrar`, `Module` or `Provider`, and there is only one.
- The namespace is `Modules\PaymentGateways\Superpay`, `Modules\DomainProviders\Superpay`, `Modules\Servers\Superpay` or `Modules\Providers\Superpay`.
- You can add more classes to the same folder. `Client.php` holds `Client` in the same namespace and loads by itself.
- The logo is optional: SVG or PNG, up to 512 KB. An SVG must not contain scripts.
- Files that start with a dot, and PHP files outside the module folder, are refused.

## package.json

| Key | Needed | Meaning |
| --- | --- | --- |
| `slug` | Yes | 2 to 30 small letters, numbers or underscores. It must match `slug()` and must not change later |
| `kind` | Yes | One of the four kinds above |
| `name` | Yes | The name staff see |
| `version` | Yes | Like `1.0.0`. Raise it for every update |
| `description`, `author`, `website` | No | Shown before the module is installed |
| `contract` | No | The module API version. It is `1` now |
| `min_mybill` | No | The oldest MyBill version it works with. Module uploads need 1.0.64 |
| `requires_php`, `requires_ext` | No | For example `"8.3"` and `["soap"]` |

Choose a slug that nobody else uses, for example one that starts with your company name. A slug that MyBill already includes is refused.

## Settings fields

MyBill builds the settings form from `configFields()`:

```php
['key' => 'api_key', 'label' => 'API Key', 'type' => 'password', 'required' => true, 'help' => 'Where to find it.']
```

Types: `text`, `password`, `number`, `checkbox` and `select`. A `select` also needs `options`, a list of `['value' => 'a', 'label' => 'A']`. Every value is saved as text, and a `checkbox` is `'1'` or `'0'`. Use `password` for every secret so it is not shown again after it is saved.

## Results

Registrar, server and cloud modules return a `ModuleResult`:

```php
return ModuleResult::ok('Account created.');
return ModuleResult::fail('The package does not exist.');
return ModuleResult::fail('The connection timed out.', [], uncertain: true);
```

Use `uncertain: true` when an order may have gone through but you did not get an answer. MyBill then avoids placing it twice.

## Installing and updating

1. In MyBill, open **App Store > Modules** and choose **Upload Module**. Only a Super Admin can do this.
2. MyBill shows the name, version and maker, then loads the module in a separate test before it is used.
3. To update, raise `version` and upload the new ZIP. **Go Back** restores the version before it.

A module that fails the test is not installed, and the one you had keeps working.

## Safety

A module runs with full access to the MyBill site. Install only modules from makers you trust, and when you write one:

- Never trust payment details from the browser or a webhook. Ask the payment company's API, as the example does.
- Use `$this->log()` or `$this->call()`, which hide common secrets, and never put keys in messages.
- Always use HTTPS and set timeouts.

## Licence

[MIT](LICENSE). You can use, change, share and sell what you build with it.

Ready-made modules: [mybill-modules](https://github.com/mybill-self/mybill-modules).
