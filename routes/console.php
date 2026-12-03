<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;

Artisan::command('mediasiku:create-admin', function () {
    $data = [
        'name' => $this->ask('Nama administrator'),
        'email' => $this->ask('Email administrator'),
        'password' => $this->secret('Kata sandi (minimal 12 karakter)'),
    ];
    $validator = Validator::make($data, [
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255', 'unique:users'],
        'password' => ['required', 'string', 'min:12'],
    ]);
    if ($validator->fails()) {
        foreach ($validator->errors()->all() as $error) {
            $this->error($error);
        }

        return 1;
    }
    User::create([...$data, 'role' => 'admin']);
    $this->info('Administrator berhasil dibuat.');

    return 0;
})->purpose('Buat akun administrator Mediasiku');
