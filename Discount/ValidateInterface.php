<?php

namespace DesignPattern\ChainOfResponsibility\Discount;

interface ValidateInterface
{
    public function handle($parameter = null): array;

    public function setNext($handler);
}
