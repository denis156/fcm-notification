/**
 * FcmNotification Plugin for NativePHP Mobile
 *
 * @example
 * import { fcmNotification } from '@denis156/fcm-notification';
 *
 * Ambil token FCM
 * const token = await fcmNotification.getToken();
 *
 * Get status
 * const status = await fcmNotification.getStatus();
 */

const baseUrl = '/_native/api/call';

interface NativeResponse {
    status: 'success' | 'error';
    message?: string;
    data?: any;
}

/**
 * Internal bridge call function
 * @private
 */
async function bridgeCall(method: string, params: Record<string, any> = {}): Promise<any> {
    const response = await fetch(baseUrl, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement)?.content || ''
        },
        body: JSON.stringify({ method, params })
    });

    const result: NativeResponse = await response.json();

    if (result.status === 'error') {
        throw new Error(result.message || 'Native call failed');
    }

    const nativeResponse = result.data;

    if (nativeResponse && nativeResponse.data !== undefined) {
        return nativeResponse.data;
    }

    return nativeResponse;
}

/**
 * Mendapatkan token FCM perangkat.
 * @returns {Promise<string>}
 */
export async function getToken(): Promise<string> {
    const result = await bridgeCall('FcmNotification.GetToken');

    return result.token;
}

/**
 * Menjalankan fungsi utama plugin.
 * @param {Record<string, any>} options - Options to pass to the native function
 * @returns {Promise<any>}
 */
export async function execute(options: Record<string, any> = {}): Promise<any> {
    return bridgeCall('FcmNotification.Execute', options);
}

/**
 * Mendapatkan status layanan notification.
 * @returns {Promise<any>}
 */
export async function getStatus(): Promise<any> {
    const result = await bridgeCall('FcmNotification.GetStatus');

    return result.status;
}

/**
 * Meminta izin notifikasi.
 * @returns {Promise<any>}
 */
export async function requestPermission(): Promise<any> {
    const result = await bridgeCall('FcmNotification.RequestPermission');

    return result.status;
}

/**
 * Membuka halaman pengaturan notifikasi aplikasi.
 * @returns {Promise<any>}
 */
export async function openSettings(): Promise<any> {
    const result = await bridgeCall('FcmNotification.OpenSettings');

    return result.status;
}

/**
 * FcmNotification namespace object
 */
export const fcmNotification = {
    getToken,
    execute,
    getStatus,
    requestPermission,
    openSettings
};

export default fcmNotification;
