<?php

namespace DesignPattern\ChainOfResponsibility\Discount;

class MinOrderPriceCheck extends ValidateDiscountCode
{
    public function handle($parameter = null): array
    {
        if ($this->discountCode->min_order_price > 0) {
            if (is_null($this->cart)) {
                $this->setMessage($this->discountCode->emptyCartMessage)->setStatus()->setResult();
                return $this->getResult();
            }
            $cartItems = $this->cart->fetchCartItems();
            $prices = [
                'payment_price' => $cartItems['payment_price'],
                'tax' => $cartItems['tax'],
            ];
            removeNumberFormat($prices);
            tomanToRial($prices);
            $festivalPrice = $prices['payment_price'] - $prices['tax'];
            if ($this->discountCode->min_order_price > $festivalPrice) {
                $this->setMessage($this->discountCode->minOrderPriceMessage)->setStatus()->setResult();
                return $this->getResult();
            }
        }
        return parent::handle($parameter);
    }
}
