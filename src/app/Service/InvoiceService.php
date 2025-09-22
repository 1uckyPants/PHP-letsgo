<?php

declare(strict_types=1);

namespace App\Service;

class InvoiceService
{
    public function __construct(
        protected SalesTaxService $salesTaxService,
        protected PaddlePayment $paymentGetway,
        protected EmailService $emailService
    ) {
    }

    public function process(array $customer, float $amount): bool
    {
        // 1. calculate sales tax
        $tax = $this->salesTaxService->calculate($amount, $customer);

        // 2. process invoice
        if (!$this->paymentGetway->charge($customer, $amount, $tax)) {
            return false;
        }

        // 3. send receipt
        $this->emailService->send($customer, 'receipt');

        echo 'Invoice has been processed<br />';

        return true;
    }
}