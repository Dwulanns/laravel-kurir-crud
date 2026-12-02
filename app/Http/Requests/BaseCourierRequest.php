<?php

namespace App\Http\Requests;

use App\Models\Courier;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class BaseCourierRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function courierRules(?Courier $courier = null, bool $isUpdate = false): array
    {
        $presence = $isUpdate ? ['sometimes', 'required'] : ['required'];
        $effectiveVehicleType = $this->input('vehicle_type', $courier?->vehicle_type);
        $platePresence = $effectiveVehicleType === 'bicycle'
            ? ['nullable']
            : ($isUpdate && $courier?->vehicle_plate ? ['sometimes', 'required'] : ['required']);

        return [
            'name' => [...$presence, 'string', 'min:2', 'max:255'],
            'phone' => [
                ...$presence,
                'string',
                'regex:/^(\+62|62|0)8[1-9][0-9]{6,11}$/',
                'max:20',
                Rule::unique('couriers', 'phone')->ignore($courier),
            ],
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('couriers', 'email')->ignore($courier),
            ],
            'identity_number' => [
                ...$presence,
                'string',
                'digits:16',
                Rule::unique('couriers', 'identity_number')->ignore($courier),
            ],
            'address' => [...$presence, 'string', 'min:5', 'max:500'],
            'vehicle_type' => [...$presence, 'string', Rule::in(Courier::VEHICLE_TYPES)],
            'vehicle_plate' => [
                ...$platePresence,
                'string',
                'max:15',
                Rule::unique('couriers', 'vehicle_plate')->ignore($courier),
            ],
            'level' => [
                ...$presence,
                'integer',
                'between:'.Courier::LEVEL_MIN.','.Courier::LEVEL_MAX,
            ],
            'status' => ['sometimes', 'required', 'string', Rule::in(Courier::STATUSES)],
        ];
    }
}
