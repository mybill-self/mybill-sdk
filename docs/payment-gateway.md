# Payment gateway

Extend `App\Payments\BaseGateway`. Example: [acmepay](../examples/acmepay).

| Method | What it does |
| --- | --- |
| `currencies()` | Currency codes you accept. An empty list means all |
| `features()` | `['refunds' => bool, 'webhooks' => bool]` |
| `initiate()` | Starts a payment and returns `['type' => 'redirect', 'url' => 'https://...']`. Throw an exception if it fails |
| `handleReturn()` | Runs when the client comes back. Return a `PaymentNotification`, or `null` if it is not paid |
| `handleWebhook()` | The same, for the payment company's own message |
| `refund()` | Returns `['success' => bool, 'message' => '...']`. Only needed if you support refunds |
| `testConnection()` | Returns `['success' => bool, 'message' => '...']` |

## Helpers

- `$this->cfg('api_key')` reads a setting, and `$this->testMode()` tells you if test mode is on.
- `$this->orderId($invoice)` makes an order ID that MyBill remembers, and `self::invoiceFromOrderId($id)` turns it back into an invoice ID. It returns 0 for an ID MyBill did not make.
- `$this->requireCurrency($invoice)`, `$this->decimal()`, `$this->toMinor()` and `$this->fromMinor()` handle currencies and amounts.
- `$this->customer($invoice)` gives the client's name, email, phone and address.

## Confirming a payment

Look the payment up through the API before you return a `PaymentNotification`. Give the amount and currency that were really paid, not the invoice amount. Set `eventId` to something unique for the payment, so a repeated webhook is not counted twice.
