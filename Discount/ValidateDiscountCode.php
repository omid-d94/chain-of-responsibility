<?php

namespace DesignPattern\ChainOfResponsibility\Discount;

use App\Models\User\User;
use App\Services\Cart;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Log;

abstract class ValidateDiscountCode implements ValidateInterface
{
    private $nextHandler = null;
    protected array $result = ['status' => true, 'message' => ''];
    protected bool $status = true;
    protected string $message;

    public function __construct(
        protected DiscountCode              $discountCode,
        protected Authenticatable|User|null $user = null,
        protected ?Cart                     $cart = null)
    {
        if ($this->status and !isset($this->message))
            $this->setMessage($this->discountCode->validCodeMessage);
    }


    public function handle($parameter = null): array
    {
        return $this->nextHandler?->handle($parameter) ?? $this->getResult();
    }

    public function setNext($nextHandler)
    {
        $this->nextHandler = $nextHandler;
        return $nextHandler;
    }

    protected function setResult(array $result = []): self
    {
        $this->result = empty($result)
            ? [
                'status' => $this->status,
                'message' => $this->message]
            : $result;
        return $this;
    }

    protected function getResult(): array
    {
        return $this->result;
    }

    protected function setStatus(bool $status = false): self
    {
        $this->status = $status;
        return $this;
    }

    protected function setMessage(?string $message = null): self
    {
        $this->message = $message;
        return $this;
    }
}
