<?php

namespace DesignPattern\ChainOfResponsibility\Discount;

class UserSpecificationCheck extends ValidateDiscountCode
{
    public function handle($parameter = null): array
    {
        if ($this->discountCode->is_user_specific) {
            if (is_null($this->user)) {
                $message = $this->discountCode->loginMessage;
            } else {
                $codeBelongsToUser = $this->discountCode->users()->wherePivot('user_id', $this->user->id)->exists();
                $message = $codeBelongsToUser ? $this->discountCode->validCodeMessage : $this->discountCode->userSpecificMessage;
            }
            $this->setStatus($codeBelongsToUser ?? false)->setMessage($message)->setResult();
            return $this->getResult();
        }
        return parent::handle($parameter);
    }
}
