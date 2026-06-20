<?php

namespace DesignPattern\ChainOfResponsibility\Discount;

use Closure;
use Illuminate\Support\Facades\Log;

class ExpirationCheck extends ValidateDiscountCode
{
    public function handle($parameter = null): array
    {
        $codeIsExpired = now()->setTimestamp(strtotime($this->discountCode->expired_at))->isBefore(now());
        if ($codeIsExpired) {
            $this->setMessage($this->discountCode->expiredCodeMessage)->setStatus()->setResult();
            return $this->getResult();
        }
        return parent::handle($parameter);
    }
}
