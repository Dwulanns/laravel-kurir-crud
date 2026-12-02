<?php

namespace App\Http\Requests;

class StoreCourierRequest extends BaseCourierRequest
{
    public function rules(): array
    {
        return $this->courierRules();
    }
}
