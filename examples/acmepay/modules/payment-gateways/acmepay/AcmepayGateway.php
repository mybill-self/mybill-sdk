<?php

namespace Modules\PaymentGateways\Acmepay;

use App\Models\Invoice;
use App\Payments\BaseGateway;
use App\Payments\PaymentNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AcmepayGateway extends BaseGateway
{
    public function slug(): string
    {
        return 'acmepay';
    }

    public function name(): string
    {
        return 'Acme Pay';
    }

    public function type(): string
    {
        return 'redirect';
    }

    public function description(): string
    {
        return 'Take payments through Acme Pay.';
    }

    public function website(): string
    {
        return 'https://example.com';
    }

    public function docsUrl(): string
    {
        return 'https://example.com/docs';
    }

    public function currencies(): array
    {
        return ['USD', 'EUR'];
    }

    public function features(): array
    {
        return ['refunds' => false, 'webhooks' => true];
    }

    public function configFields(): array
    {
        return [
            ['key' => 'api_key', 'label' => 'API Key', 'type' => 'password', 'required' => true, 'help' => 'Acme Pay → Settings → API.'],
        ];
    }

    private function base(): string
    {
        return $this->testMode() ? 'https://sandbox.example.com/v1/' : 'https://api.example.com/v1/';
    }

    private function client()
    {
        return Http::timeout(30)->connectTimeout(10)->acceptJson()->asJson()->withToken((string) $this->cfg('api_key'));
    }

    public function initiate(Invoice $invoice, string $amount, string $returnUrl, string $cancelUrl, string $notifyUrl): array
    {
        $currency = $this->requireCurrency($invoice);
        $r = $this->client()->post($this->base().'payments', [
            'order_id' => $this->orderId($invoice),
            'amount' => $this->decimal($amount, $currency),
            'currency' => $currency,
            'email' => $this->customer($invoice)['email'],
            'return_url' => $returnUrl,
            'cancel_url' => $cancelUrl,
            'webhook_url' => $notifyUrl,
        ]);
        $url = (string) $r->json('checkout_url');
        if (! $r->successful() || ! str_starts_with($url, 'https://')) {
            throw new \RuntimeException('Acme Pay could not start the payment (HTTP '.$r->status().').');
        }

        return ['type' => 'redirect', 'url' => $url];
    }

    public function handleWebhook(Request $request): ?PaymentNotification
    {
        return $this->lookup((string) $request->input('payment_id'));
    }

    public function handleReturn(Request $request, Invoice $invoice): ?PaymentNotification
    {
        $payment = $this->lookup((string) $request->query('payment_id'));

        return $payment?->invoiceId === $invoice->id ? $payment : null;
    }

    private function lookup(string $id): ?PaymentNotification
    {
        if (! preg_match('/^[A-Za-z0-9_-]{4,60}$/', $id)) {
            return null;
        }
        $r = $this->client()->get($this->base().'payments/'.rawurlencode($id));
        $invoiceId = self::invoiceFromOrderId((string) $r->json('order_id'));
        if (! $r->successful() || $r->json('status') !== 'paid' || ! $invoiceId) {
            return null;
        }

        return new PaymentNotification(
            invoiceId: $invoiceId,
            amount: self::money($r->json('amount')),
            currency: strtoupper((string) $r->json('currency')),
            reference: $id,
            fees: self::money($r->json('fee')),
            eventId: 'acmepay:'.$id,
        );
    }

    public function testConnection(): array
    {
        $r = $this->client()->get($this->base().'account');

        return $r->successful()
            ? ['success' => true, 'message' => 'Connected to Acme Pay.']
            : ['success' => false, 'message' => 'Acme Pay did not accept the API key (HTTP '.$r->status().').'];
    }
}
