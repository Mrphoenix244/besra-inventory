<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('about-besra', function () {
    $this->info('Sistem Informasi Persediaan Gudang PT Besra Utama Sinaran');
})->purpose('Menampilkan identitas aplikasi');
