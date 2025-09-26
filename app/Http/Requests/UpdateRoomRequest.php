<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRoomRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()?->is_admin === true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('rooms', 'name')->ignore($this->room)],
            'description' => ['nullable', 'string', 'max:1000'],
            'capacity' => ['required', 'integer', 'min:1', 'max:1000'],
            'location' => ['required', 'string', 'max:255'],
            'equipment' => ['nullable', 'array'],
            'equipment.*' => ['string', 'max:255'],
            'availability_hours' => ['nullable', 'array'],
            'availability_hours.*.day' => ['required_with:availability_hours', 'string', 'in:monday,tuesday,wednesday,thursday,friday,saturday,sunday'],
            'availability_hours.*.start_time' => ['required_with:availability_hours', 'date_format:H:i'],
            'availability_hours.*.end_time' => ['required_with:availability_hours', 'date_format:H:i', 'after:availability_hours.*.start_time'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * Get custom error messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Room name is required.',
            'name.unique' => 'A room with this name already exists.',
            'capacity.required' => 'Room capacity is required.',
            'capacity.min' => 'Room capacity must be at least 1 person.',
            'capacity.max' => 'Room capacity cannot exceed 1000 people.',
            'location.required' => 'Room location is required.',
            'equipment.*.string' => 'Each equipment item must be a text value.',
            'availability_hours.*.day.in' => 'Day must be one of: monday, tuesday, wednesday, thursday, friday, saturday, sunday.',
            'availability_hours.*.start_time.date_format' => 'Start time must be in HH:MM format.',
            'availability_hours.*.end_time.date_format' => 'End time must be in HH:MM format.',
            'availability_hours.*.end_time.after' => 'End time must be after start time.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'name' => 'room name',
            'capacity' => 'room capacity',
            'location' => 'room location',
            'equipment.*' => 'equipment item',
            'availability_hours.*.day' => 'availability day',
            'availability_hours.*.start_time' => 'availability start time',
            'availability_hours.*.end_time' => 'availability end time',
        ];
    }
}
