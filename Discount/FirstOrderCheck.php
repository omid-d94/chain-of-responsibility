<?php

namespace DesignPattern\ChainOfResponsibility\Discount;

use App\Models\Finance\Order;

class FirstOrderCheck extends ValidateDiscountCode
{
    public function handle($parameter = null): array
    {
        if ($this->discountCode->first_order_specific) {
            if (is_null($this->user)) {
                $this->setMessage($this->discountCode->loginMessage)->setStatus()->setResult();
                return $this->getResult();
            }
            if (Order::query()->where('user_id', $this->user->id)->hasVerified()->exists()) {
                $this->setMessage($this->discountCode->firstOrderMessage)->setStatus()->setResult();
                return $this->getResult();
            }
        }
        return parent::handle($parameter);
    }
}
