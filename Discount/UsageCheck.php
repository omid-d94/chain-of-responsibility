<?php

namespace DesignPattern\ChainOfResponsibility\Discount;

use Illuminate\Support\Facades\Log;

class UsageCheck extends ValidateDiscountCode
{
    public function handle($parameter = null): array
    {
        if (($this->discountCode->usage >= $this->discountCode->usable_qty)) {
            $this->setMessage($this->discountCode->usageCodeMessage)->setStatus()->setResult();
            return $this->getResult();
        }
        return parent::handle($parameter);
    }
}
