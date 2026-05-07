# Plugin FCM Notification (v3)

Plugin ini mengintegrasikan Firebase Cloud Messaging ke dalam NativePHP Mobile (v3) untuk manajemen push notifications, token perangkat, dan perizinan notifikasi secara runtime.

## Cara Penggunaan (PHP Facade)
Selalu gunakan Facade `Denis156\FcmNotification\Facades\FcmNotification`.

```php
use Denis156\FcmNotification\Facades\FcmNotification;

// 1. Cek status izin notifikasi saat ini ('granted' atau 'denied')
$status = FcmNotification::getStatus();

// 2. Minta izin notifikasi (Memicu dialog sistem di Android 13+)
if ($status !== 'granted') {
    FcmNotification::requestPermission();
}

// 3. Buka halaman pengaturan aplikasi (Setting sistem Android)
// Gunakan ini jika user sudah pernah menolak izin atau butuh pengaturan manual
FcmNotification::openSettings();

// 4. Ambil token FCM perangkat
$token = FcmNotification::getToken();
```

## Cara Penggunaan (JavaScript/TypeScript)
Import fungsi dari library `@denis156/fcm-notification`.

```typescript
import { fcmNotification } from '@denis156/fcm-notification';

// Mendapatkan status izin
const status = await fcmNotification.getStatus();

// Meminta izin
if (status !== 'granted') {
    await fcmNotification.requestPermission();
}

// Buka pengaturan aplikasi
await fcmNotification.openSettings();

// Ambil token perangkat
const token = await fcmNotification.getToken();
```

## Arsitektur Plugin (NativePHP v3)
Plugin ini mengikuti struktur direktori v3:
- Lokasi Kode Kotlin: `resources/android/src/com/nativephp/plugins/fcm_notification/`
- Manifest: `nativephp.json` mendefinisikan bridge functions dan hooks.


## Panduan Debugging (Wajib Diketahui)

Jika fitur notifikasi tidak berjalan sebagaimana mestinya, periksa poin-poin berikut:

1. **Pantau Log Native (Sangat Disarankan)**:
   Gunakan perintah berikut untuk melihat aktivitas bridge dan log native secara real-time:
   ```bash
   php artisan native:tail
   ```
   Untuk debugging lebih dalam di Android, gunakan:
   ```bash
   adb logcat -s FCM_PLUGIN
   ```

2. **File Konfigurasi Firebase**:
   Pastikan `google-services.json` diletakkan di folder `firebase/` pada root proyek Laravel. Plugin akan menyalinnya secara otomatis via hook `copy_assets` saat proses build:
   ```bash
   php artisan native:run android
   ```

3. **Integritas Plugin**:
   Pastikan plugin terdaftar dengan benar. Jalankan validasi untuk memastikan tidak ada file bridge yang hilang:
   ```bash
   php artisan native:plugin:validate
   ```

4. **Reset State Data**:
   Jika token sudah ada di DB tapi ingin mengambil ulang dari bridge:
   ```bash
   php artisan tinker --execute 'App\Models\AppSession::query()->update(["fcm_token" => null]);'
   ```

5. **Penyebab Dialog Izin Tidak Muncul**:
   - Android < 13: Izin otomatis diberikan (Auto-granted).
   - User menolak 2x: Android memblokir dialog. Harus diaktifkan manual via Settings HP.
   - Status `denied` di log: Berarti saklar notifikasi di pengaturan HP sedang OFF.
