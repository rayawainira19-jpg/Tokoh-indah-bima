<?php

return [
    'after_or_equal' => ':attribute harus sama atau sesudah :date.',
    'alpha_dash' => ':attribute hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
    'array' => ':attribute tidak valid.',
    'between' => ['numeric' => ':attribute harus antara :min dan :max.'],
    'boolean' => ':attribute tidak valid.',
    'confirmed' => 'Konfirmasi :attribute tidak sama.',
    'current_password' => 'Password lama salah.',
    'date' => ':attribute bukan tanggal yang valid.',
    'email' => 'Format email tidak valid.',
    'exists' => ':attribute yang dipilih tidak tersedia.',
    'image' => ':attribute harus berupa gambar.',
    'in' => ':attribute yang dipilih tidak valid.',
    'integer' => ':attribute harus berupa bilangan bulat.',
    'max' => [
        'array' => ':attribute maksimal :max berkas.',
        'file' => ':attribute maksimal :max KB.',
        'numeric' => ':attribute maksimal :max.',
        'string' => ':attribute maksimal :max karakter.',
    ],
    'mimes' => ':attribute harus berformat: :values.',
    'min' => [
        'numeric' => ':attribute minimal :min.',
        'string' => ':attribute minimal :min karakter.',
    ],
    'regex' => 'Format :attribute tidak valid.',
    'required' => ':attribute wajib diisi.',
    'required_if' => ':attribute wajib diisi untuk layanan ini.',
    'required_with' => ':attribute wajib diisi.',
    'string' => ':attribute harus berupa teks.',
    'unique' => ':attribute sudah dipakai.',
    'uploaded' => ':attribute gagal diunggah. Periksa ukuran berkas.',
    'url' => ':attribute harus berupa tautan https yang valid.',

    'attributes' => [
        'name' => 'nama', 'phone' => 'nomor WhatsApp', 'password' => 'password', 'customer_name' => 'nama pelanggan',
        'address' => 'alamat', 'amount_received' => 'uang diterima',
        'price' => 'harga', 'stock' => 'stok', 'category_id' => 'kategori', 'items' => 'menu',
    ],
];
