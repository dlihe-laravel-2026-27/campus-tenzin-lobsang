<?php

namespace App\Http\Requests;

use App\Models\Event;
use Illuminate\Foundation\Http\FormRequest;

class EventRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $event = $this->route('event');

        if ($event === null) {
            return $this->user()->can('create', Event::class);
        }

        return $this->user()->can('update', $event);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'club_id' => ['required', 'exists:clubs,id'],
            'title' => ['required', 'max:255'],
            'description' => ['required'],
            'venue' => ['required', 'max:255'],
            'event_date' => ['required', 'date'],
            'event_time' => ['required'],
            'capacity' => ['required', 'integer', 'min:1'],
        ];
    }
}
