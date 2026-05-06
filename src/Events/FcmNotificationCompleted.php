<?php

namespace Denis156\FcmNotification\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Event yang dipicu ketika operasi FCM selesai dilakukan.
 */
class FcmNotificationCompleted
{
    use Dispatchable, SerializesModels;

    /**
     * Buat instance event baru.
     *
     * @param  string  $result  Hasil dari operasi
     * @param  string|null  $id  ID unik operasi (opsional)
     */
    public function __construct(
        public string $result,
        public ?string $id = null
    ) {}
}
