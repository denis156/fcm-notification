<?php

namespace Denis156\FcmNotification\Commands;

use Illuminate\Support\Facades\File;
use Native\Mobile\Plugins\Commands\NativePluginHookCommand;

/**
 * Perintah hook untuk menyalin aset yang dibutuhkan oleh plugin FcmNotification.
 * Perintah ini berjalan otomatis saat proses build aset native.
 */
class CopyAssetsCommand extends NativePluginHookCommand
{
    protected $signature = 'denis156:fcm-notification:copy-assets';

    protected $description = 'Menyalin aset Firebase (google-services.json) ke proyek native Android.';

    public function handle(): int
    {
        if ($this->isAndroid()) {
            $this->copyAndroidFirebaseConfig();
        }

        return self::SUCCESS;
    }

    /**
     * Menyalin file google-services.json ke folder app proyek Android.
     */
    protected function copyAndroidFirebaseConfig(): void
    {
        $sourcePath = base_path('firebase/google-services.json');

        if (File::exists($sourcePath)) {
            $this->info("Ditemukan: $sourcePath");
            $this->info('Menyalin google-services.json ke proyek Android...');

            // Mencoba beberapa lokasi target yang mungkin
            $targetPaths = [
                base_path('nativephp/android/app/google-services.json'),
                storage_path('nativephp/android/app/google-services.json'),
                storage_path('nativephp/android/project/app/google-services.json'),
                base_path('nativephp/android/project/app/google-services.json'),
            ];

            foreach ($targetPaths as $targetPath) {
                $targetDir = dirname($targetPath);
                if (File::isDirectory($targetDir)) {
                    File::copy($sourcePath, $targetPath);
                    $this->info("Berhasil menyalin ke $targetPath");

                    return;
                }
            }

            $this->warn('Folder tujuan native Android tidak ditemukan.');
        } else {
            $this->error('CRITICAL: File firebase/google-services.json tidak ditemukan!');
        }
    }
}
