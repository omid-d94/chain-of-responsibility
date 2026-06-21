<?php

namespace DesignPattern\ChainOfResponsibility;

use \DesignPattern\ChainOfResponsibility\Discount\DiscountCode;

$discount = new DiscountCode();
$cart = [];
$result = $discount->validate($cart);
if (!$result->getAttribute('validation')['status'])
    return unProcessableJsonResponse($result->getAttribute('validation')['message']);
$discountedCartItem = $result->calculateDiscount($cart);