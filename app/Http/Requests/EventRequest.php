<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            "event_name" => ['required', 'unique:events,event_name', 'max:255'],
            "event_date" => ['required', 'date'],
            "event_max_capacity" => ['required', 'integer' ,'min:2', 'max:100000'],
            "event_speaker_name" => ['required', 'max:255'],
            "event_location_name" => ['nullable', 'max:255'],
            "event_meetup_url" => ['nullable', 'url'],
            "event_is_virtual" => ['required', 'boolean'],
            'fk_venue_event' => ['required', 'exists:venues,id_venue'],
            

            'categoria_id' => ['required', 'exists:categorias,id'],
            'codigo_barras' => ['required', 'string', 'max:255']
        ];
    }
}