<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PenugasanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'penjemputan_id' => ['required','exists:penjemputan,id'],
            'petugas_id' => ['required','exists:petugas,id'],
            'tanggal_tugas' => ['nullable','date'],
        ];
    }
}
