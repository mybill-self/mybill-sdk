<?php

namespace App\Payments;

interface GatewayDriver
{

    public function slug(): string;

    public function name(): string;

    public function type(): string;

    public function description(): string;

    public function website(): string;

    public function docsUrl(): string;

    public function currencies(): array;

    public function features(): array;

    public function configFields(): array;

    public function setGateway(\App\Models\PaymentGateway $gateway): static;

    public function initiate(\App\Models\Invoice $invoice, string $amount, string $returnUrl, string $cancelUrl, string $notifyUrl): array;

    public function handleWebhook(\Illuminate\Http\Request $request): ?\App\Payments\PaymentNotification;

    public function handleReturn(\Illuminate\Http\Request $request, \App\Models\Invoice $invoice): ?\App\Payments\PaymentNotification;

    public function refund(\App\Models\Transaction $transaction, string $amount): array;

    public function testConnection(): array;
}
