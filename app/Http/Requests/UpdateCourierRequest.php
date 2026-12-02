<?php

namespace App\Http\Requests;

class UpdateCourierRequest extends BaseCourierRequest
{
    public function rules(): array
    {
        return $this->courierRules($this->route('courier'), true);
    }
}
