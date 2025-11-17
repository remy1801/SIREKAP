<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMeetingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nomor_surat'  => 'required|string|max:150',
            'judul'        => 'required|string|max:150',
            'sifat'        => 'required|in:Biasa,Segera,Penting',
            'lampiran'     => 'nullable|string|max:100',
            'tempat'       => 'required|string|max:100',
            'tanggal'      => 'required|date',
            'waktu_mulai'  => 'required',
        ];
    }
}
