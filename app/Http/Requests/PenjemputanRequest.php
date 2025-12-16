<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PenjemputanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'wilayah_id' => ['required','exists:wilayah,id'],
            'jenis_sampah_id' => ['required','exists:jenis_sampah,id'],
            'tanggal_penjemputan' => ['required','date','after_or_equal:today'],
            'catatan' => ['nullable','string','max:2000'],
        ];
    }
}
