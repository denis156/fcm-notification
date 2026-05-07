package com.denis156.plugins.fcm_notification

import androidx.fragment.app.FragmentActivity
import android.content.Context
import android.util.Log
import com.nativephp.mobile.ui.MainActivity
import com.nativephp.mobile.bridge.BridgeFunction
import com.nativephp.mobile.bridge.BridgeResponse
import com.nativephp.mobile.bridge.BridgeError
import com.google.firebase.messaging.FirebaseMessaging
import com.google.android.gms.tasks.Tasks
import android.Manifest
import android.content.pm.PackageManager
import androidx.core.app.ActivityCompat
import androidx.core.content.ContextCompat
import androidx.core.app.NotificationManagerCompat
import android.os.Build
import android.provider.Settings
import android.content.Intent

object FcmNotificationFunctions {

    // Fungsi pembantu untuk mengambil context/activity dari MainActivity.instance
    private fun getContext(): Context? {
        return MainActivity.instance?.applicationContext ?: MainActivity.instance
    }

    private fun getActivity(): FragmentActivity? {
        return MainActivity.instance
    }

    class Execute(vararg args: Any) : BridgeFunction {
        override fun execute(parameters: Map<String, Any>): Map<String, Any> {
            return BridgeResponse.success(mapOf("status" to "ok"))
        }
    }

    class GetStatus(vararg args: Any) : BridgeFunction {
        override fun execute(parameters: Map<String, Any>): Map<String, Any> {
            val context = getContext()

            if (context == null) {
                Log.e("FCM_PLUGIN", "GetStatus: MainActivity instance is NULL")
                return BridgeResponse.success(mapOf("status" to "denied"))
            }

            val isEnabled = NotificationManagerCompat.from(context).areNotificationsEnabled()
            Log.d("FCM_PLUGIN", "GetStatus: areNotificationsEnabled = $isEnabled")

            var isPermissionGranted = isEnabled
            if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.TIRAMISU) {
                val check = ContextCompat.checkSelfPermission(context, Manifest.permission.POST_NOTIFICATIONS)
                isPermissionGranted = isEnabled && (check == PackageManager.PERMISSION_GRANTED)
            }

            return BridgeResponse.success(mapOf("status" to if (isPermissionGranted) "granted" else "denied"))
        }
    }

    class GetToken(vararg args: Any) : BridgeFunction {
        override fun execute(parameters: Map<String, Any>): Map<String, Any> {
            return try {
                val token = Tasks.await(FirebaseMessaging.getInstance().token)
                BridgeResponse.success(mapOf("token" to token))
            } catch (e: Exception) {
                Log.e("FCM_PLUGIN", "GetToken Error: ${e.message}")
                BridgeResponse.error(BridgeError.ExecutionFailed(e.message ?: "Gagal mengambil token"))
            }
        }
    }

    class RequestPermission(vararg args: Any) : BridgeFunction {
        override fun execute(parameters: Map<String, Any>): Map<String, Any> {
            val activity = getActivity()
            val context = getContext()

            Log.d("FCM_PLUGIN", "RequestPermission: MainActivity instance is ${if (activity != null) "FOUND" else "NULL"}")

            if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.TIRAMISU) {
                if (activity != null) {
                    val check = ContextCompat.checkSelfPermission(activity, Manifest.permission.POST_NOTIFICATIONS)
                    if (check != PackageManager.PERMISSION_GRANTED) {
                        Log.d("FCM_PLUGIN", "RequestPermission: Showing Dialog...")
                        ActivityCompat.requestPermissions(
                            activity,
                            arrayOf(Manifest.permission.POST_NOTIFICATIONS),
                            1001
                        )
                        return BridgeResponse.success(mapOf("status" to "requesting"))
                    }
                } else {
                    Log.e("FCM_PLUGIN", "RequestPermission: Cannot show dialog, Activity is NULL")
                }
            }

            val isEnabled = if (context != null) NotificationManagerCompat.from(context).areNotificationsEnabled() else false
            return BridgeResponse.success(mapOf("status" to if (isEnabled) "granted" else "denied"))
        }
    }

    class OpenSettings(vararg args: Any) : BridgeFunction {
        override fun execute(parameters: Map<String, Any>): Map<String, Any> {
            val activity = getActivity()

            if (activity != null) {
                val intent = Intent()
                if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.O) {
                    intent.action = Settings.ACTION_APP_NOTIFICATION_SETTINGS
                    intent.putExtra(Settings.EXTRA_APP_PACKAGE, activity.packageName)
                } else {
                    intent.action = "android.settings.APP_NOTIFICATION_SETTINGS"
                    intent.putExtra("app_package", activity.packageName)
                    intent.putExtra("app_uid", activity.applicationInfo.uid)
                }
                intent.addFlags(Intent.FLAG_ACTIVITY_NEW_TASK)
                activity.startActivity(intent)
                return BridgeResponse.success(mapOf("status" to "opening_settings"))
            }
            return BridgeResponse.error(BridgeError.ExecutionFailed("Activity not found"))
        }
    }
}
