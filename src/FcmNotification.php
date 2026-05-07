<?php

namespace Denis156\FcmNotification;

use Illuminate\Support\Facades\Log;

class FcmNotification
{
    /**
     * Menjalankan fungsi utama integrasi FCM.
     */
    public function execute(array $options = []): mixed
    {
        if (! function_exists('nativephp_call')) {
            Log::warning('FcmNotification: Fungsi nativephp_call tidak ditemukan. Pastikan aplikasi berjalan di lingkungan NativePHP (Android).');

            return null;
        }

        $result = \nativephp_call('FcmNotification.Execute', json_encode($options));

        if ($result) {
            $decoded = json_decode($result);

            return $decoded->data ?? null;
        }

        Log::error('FcmNotification: Gagal mengeksekusi fungsi Execute. Tidak ada respon dari native bridge.');

        return null;
    }

    /**
     * Mendapatkan status layanan notifikasi saat ini.
     */
    public function getStatus(): ?string
    {
        if (! function_exists('nativephp_call')) {
            Log::warning('FcmNotification: Fungsi nativephp_call tidak ditemukan.');

            return null;
        }

        $result = \nativephp_call('FcmNotification.GetStatus', '{}');

        if ($result) {
            $decoded = json_decode($result);

            // NativePHP BridgeResponse.success membungkus data di dalam 'data'
            return $decoded->data->status ?? $decoded->status ?? null;
        }

        Log::error('FcmNotification: Gagal mengambil status. Tidak ada respon dari native bridge.');

        return null;
    }

    /**
     * Meminta izin notifikasi dari pengguna (diperlukan untuk Android 13+).
     */
    public function requestPermission(): ?string
    {
        if (! function_exists('nativephp_call')) {
            Log::warning('FcmNotification: Fungsi nativephp_call tidak ditemukan.');

            return null;
        }

        $result = \nativephp_call('FcmNotification.RequestPermission', '{}');

        if ($result) {
            $decoded = json_decode($result);

            return $decoded->data->status ?? $decoded->status ?? null;
        }

        Log::error('FcmNotification: Gagal meminta izin. Tidak ada respon dari native bridge.');

        return null;
    }

    /**
     * Membuka halaman pengaturan notifikasi aplikasi.
     */
    public function openSettings(): ?string
    {
        if (! function_exists('nativephp_call')) {
            Log::warning('FcmNotification: Fungsi nativephp_call tidak ditemukan.');

            return null;
        }

        $result = \nativephp_call('FcmNotification.OpenSettings', '{}');

        if ($result) {
            $decoded = json_decode($result);

            return $decoded->data->status ?? $decoded->status ?? null;
        }

        Log::error('FcmNotification: Gagal membuka pengaturan. Tidak ada respon dari native bridge.');

        return null;
    }

    /**
     * Mengambil token FCM perangkat.
     */
    public function getToken(): ?string
    {
        if (! function_exists('nativephp_call')) {
            Log::warning('FcmNotification: Fungsi nativephp_call tidak ditemukan. getToken() akan selalu mengembalikan null di browser desktop.');

            return null;
        }

        $result = \nativephp_call('FcmNotification.GetToken', '{}');

        if ($result) {
            $decoded = json_decode($result);

            // Cek jika respons sukses dan memiliki token
            if (($decoded->success ?? true) && isset($decoded->data->token)) {
                return $decoded->data->token;
            }

            // Fallback jika token ada di root (BridgeResponse.success kadang langsung ke data)
            if (isset($decoded->token)) {
                return $decoded->token;
            }

            // Cek jika ada error
            $error = $decoded->message ?? $decoded->error ?? 'Gagal mengambil token';
            Log::error("FcmNotification Native Error: {$error}");
        }

        return null;
    }
}
