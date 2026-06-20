<?php

namespace DesignPattern\ChainOfResponsibility\Discount;

use App\Models\UrlSlug;

class ProductSpecificationCheck extends ValidateDiscountCode
{
    public function handle($parameter = null): array
    {
        if ($this->discountCode->is_product_specific) {
            if (is_null($this->cart)) {
                $this->setMessage($this->discountCode->emptyCartMessage)->setStatus()->setResult();
                return $this->getResult();
            }

            $items = $this->cart->fetchCartItems()['items'];
            if (empty($items)) {
                $this->setMessage($this->discountCode->emptyCartMessage)->setStatus()->setResult();
                return $this->getResult();
            }
            $cartHasItem = false;
            foreach ($items as $cartItem) {
                $urlSlug = UrlSlug::query()->with('model')->withSlug($cartItem['slug'])->first();
                if (is_null($urlSlug))
                    continue;

                if (
                    $this->discountCode->products()->wherePivot('model_type', $urlSlug->model_type)->wherePivot('model_id', $urlSlug->model_id)->exists()
                    or
                    $this->discountCode->packages()->wherePivot('model_type', $urlSlug->model_type)->wherePivot('model_id', $urlSlug->model_id)->exists()
                ) {
                    $cartHasItem = true;
                    break;
                }
            }
            if (!$cartHasItem) {
                $this->setMessage($this->discountCode->productSpecificMessage)->setStatus()->setResult();
                return $this->getResult();
            }
        }
        return parent::handle($parameter);
    }
}
