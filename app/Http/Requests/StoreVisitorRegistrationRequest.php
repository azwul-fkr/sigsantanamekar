<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreVisitorRegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Guest visitor can register
    }

    public function rules(): array
    {
        return [
            'visitor_name' => ['required', 'string', 'max:150'],
            'visitor_phone' => ['required', 'string', 'regex:/^(08|\+62)[0-9]{8,13}$/'],
            'visitor_email' => ['nullable', 'email', 'max:150'],
            'gender' => ['required', 'string', 'in:Laki-laki,Perempuan'],
            'visit_date' => ['required', 'date', 'after_or_equal:today'],
            'number_of_people' => ['required', 'integer', 'min:1'],
            'origin' => ['required', 'string', 'max:150'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'visitor_name.required' => 'Nama lengkap wajib diisi.',
            'visitor_name.max' => 'Nama lengkap tidak boleh lebih dari 150 karakter.',
            'visitor_phone.required' => 'Nomor WhatsApp wajib diisi.',
            'visitor_phone.regex' => 'Nomor WhatsApp harus valid (dimulai dengan 08 atau +62 dan berisi 10-15 digit).',
            'visitor_email.email' => 'Format alamat email tidak valid.',
            'visitor_email.max' => 'Alamat email tidak boleh lebih dari 150 karakter.',
            'gender.required' => 'Jenis kelamin wajib dipilih.',
            'gender.in' => 'Jenis kelamin yang dipilih tidak valid.',
            'visit_date.required' => 'Tanggal kunjungan wajib diisi.',
            'visit_date.after_or_equal' => 'Tanggal kunjungan tidak boleh sebelum hari ini.',
            'number_of_people.required' => 'Jumlah pengunjung wajib diisi.',
            'number_of_people.integer' => 'Jumlah pengunjung harus berupa angka.',
            'number_of_people.min' => 'Jumlah pengunjung minimal 1 orang.',
            'origin.required' => 'Asal daerah wajib diisi.',
            'origin.max' => 'Asal daerah tidak boleh lebih dari 150 karakter.',
            'notes.max' => 'Catatan tidak boleh lebih dari 1000 karakter.',
        ];
    }
}
