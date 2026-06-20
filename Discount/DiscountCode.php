<?php

namespace DesignPattern\ChainOfResponsibility\Discount;

class DiscountCode
{
    public string $expired_at;
    public bool $first_order_specific, $is_user_specific, $is_financial_specific;
    public int $min_order_price, $usage, $usable_qty;
    public string $validCodeMessage = 'کد تخفیف معتبر است',
        $invalidCodeMessage = 'کد تخفیف نامعتبر است',
        $expiredCodeMessage = 'اعتبار کد تخفیف به پایان رسیده است',
        $usageCodeMessage = 'کد تخفیف قبلا استفاده شده است',
        $userSpecificMessage = 'کد تخفیف متعلق به شما نمی باشد',
        $loginMessage = 'ابتدا وارد حساب کاربری شوید',
        $firstOrderMessage = 'کد تخفیف مخصوص اولین سفارش می باشد',
        $emptyCartMessage = 'سبد خرید شما خالی است',
        $minOrderPriceMessage = 'سبد خرید شما برای استفاده از این کد تخفیف کافی نیست',
        $productSpecificMessage = 'کد تخفیف مربوط به محصول دیگری می باشد';

    public function validate($cart): self
    {
        if ($this->is_financial_specific) {
            $this->setAttribute('validation', [
                'status' => false,
                'message' => $this->invalidCodeMessage
            ]);
            return $this;
        }
        $expiration = new ExpirationCheck($this);
        $usageCheck = new UsageCheck($this);
        $firstOrderCheck = new FirstOrderCheck($this, user: $cart->getUser());
        $userSpecification = new UserSpecificationCheck($this, user: $cart->getUser());
        $productSpecification = new ProductSpecificationCheck($this, cart: $cart);
        $minOrderPriceCheck = new MinOrderPriceCheck($this, cart: $cart);
        $expiration->setNext($usageCheck)
            ->setNext($firstOrderCheck)
            ->setNext($userSpecification)
            ->setNext($productSpecification)
            ->setNext($minOrderPriceCheck);
        $this->setAttribute('validation', $expiration->handle());
        return $this;
    }

    public function calculateDiscount($cart): array
    {
        $discountedCartItems = [];
        foreach ($cart->items as $key => $item)
            $discountedCartItems[$key] = $item;
        return $discountedCartItems;
    }

    public function setAttribute(string $key, mixed $value): static
    {
        $this->$key = $value;
        return $this;
    }

    public function getAttribute(string $key): mixed
    {
        return $this->$key;
    }

}