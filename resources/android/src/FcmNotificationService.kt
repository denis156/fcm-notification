package com.nativephp.plugins.fcm_notification

import android.util.Log
import com.google.firebase.messaging.FirebaseMessagingService
import com.google.firebase.messaging.RemoteMessage

class FcmNotificationService : FirebaseMessagingService() {
    override fun onMessageReceived(remoteMessage: RemoteMessage) {
        Log.d("FCM", "Pesan diterima dari: ${remoteMessage.from}")
    }

    override fun onNewToken(token: String) {
        Log.d("FCM", "Token baru dihasilkan: $token")
    }
}
