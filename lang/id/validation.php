<?php

return [
    'required' => ':Attribute wajib diisi.',
    'string' => ':Attribute harus berupa teks.',
    'integer' => ':Attribute harus berupa angka bulat.',
    'alpha' => ':Attribute hanya boleh berisi huruf.',
    'regex' => 'Format :attribute tidak valid.',
    'unique' => ':Attribute sudah digunakan.',
    'in' => ':Attribute tidak valid.',
    'email' => ':Attribute harus berupa alamat email yang valid.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'current_password' => 'Kata sandi salah.',
    'gte' => ['numeric' => ':Attribute harus lebih besar atau sama dengan :value.'],
    'min' => ['numeric' => ':Attribute minimal :min.', 'string' => ':Attribute minimal :min karakter.'],
    'max' => ['numeric' => ':Attribute maksimal :max.', 'string' => ':Attribute maksimal :max karakter.'],
    'size' => ['string' => ':Attribute harus :size karakter.'],
    'attributes' => ['email' => 'email', 'password' => 'kata sandi', 'min_people' => 'minimal orang'],
];
