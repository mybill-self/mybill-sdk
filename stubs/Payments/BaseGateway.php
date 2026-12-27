<?php

namespace App\Payments;

abstract class BaseGateway implements \App\Payments\GatewayDriver
{
    protected const ZERO_DECIMAL = ['BIF', 'CLP', 'DJF', 'GNF', 'JPY', 'KMF', 'KRW', 'MGA', 'PYG', 'RWF', 'UGX', 'VND', 'VUV', 'XAF', 'XOF', 'XPF'];
    protected const MILLI_CURRENCIES = ['BHD', 'IQD', 'JOD', 'KWD', 'LYD', 'OMR', 'TND'];
    protected ?\App\Models\PaymentGateway $gateway = null;
    protected ?string $splitOption = null;

    public function setGateway(\App\Models\PaymentGateway $gateway): static
    {
        return $this;
    }

    public function splitMethods(): array
    {
        return [];
    }

    public function setSplitOption(?string $key): static
    {
        return $this;
    }

    protected function postRedirect(string $action, array $fields): array
    {
        return [];
    }

    public function description(): string
    {
        return '';
    }

    public function website(): string
    {
        return '';
    }

    public function docsUrl(): string
    {
        return '';
    }

    public function currencies(): array
    {
        return [];
    }

    public function features(): array
    {
        return [];
    }

    protected function cfg(string $key, mixed $default = null): mixed
    {
        return null;
    }

    protected function testMode(): bool
    {
        return false;
    }

    public function handleWebhook(\Illuminate\Http\Request $request): ?\App\Payments\PaymentNotification
    {
        return null;
    }

    public function handleReturn(\Illuminate\Http\Request $request, \App\Models\Invoice $invoice): ?\App\Payments\PaymentNotification
    {
        return null;
    }

    public function refund(\App\Models\Transaction $transaction, string $amount): array
    {
        return [];
    }

    public function testConnection(): array
    {
        return [];
    }

    protected function requireCurrency(\App\Models\Invoice $invoice): string
    {
        return '';
    }

    protected function orderId(\App\Models\Invoice $invoice, string $prefix = 'INV'): string
    {
        return '';
    }

    protected static function invoiceFromOrderId(string $orderId, string $prefix = 'INV'): int
    {
        return 0;
    }

    protected static function boundInvoice(int $claimed, string $reference): int
    {
        return 0;
    }

    protected static function issue(string $reference, int $invoiceId): void
    {
    }

    protected static function issued(string $reference, int $invoiceId, ?int $createdAt): bool
    {
        return false;
    }

    protected function decimal(string $amount, string $currency): string
    {
        return '';
    }

    protected static function money(mixed $value): string
    {
        return '';
    }

    protected function toMinor(string $amount, string $currency): int
    {
        return 0;
    }

    protected function fromMinor(string|int $minor, string $currency): string
    {
        return '';
    }

    protected function customer(\App\Models\Invoice $invoice): array
    {
        return [];
    }
}
