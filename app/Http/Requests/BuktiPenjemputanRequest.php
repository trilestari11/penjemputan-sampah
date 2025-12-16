<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BuktiPenjemputanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'foto' => ['required','image','mimes:jpg,jpeg,png','max:5120'],
            'catatan' => ['nullable','string','max:2000'],
        ];
    }
}
