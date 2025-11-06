<?php

namespace App\Services;

use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Illuminate\Support\Facades\Log;

class FcmService
{
    protected $messaging;

    public function __construct()
    {
        // ✅ GANTI NAMA FILE SESUAI YANG LU DOWNLOAD DARI FIREBASE
        $firebasePath = storage_path('app/firebase/garudayaksa-credentials.json');

        // CEK FILE ADA ATAU TIDAK
        if (!file_exists($firebasePath)) {
            Log::error('Firebase credentials file not found: ' . $firebasePath);
            throw new \Exception('Firebase credentials file not found at: ' . $firebasePath);
        }

        $factory = (new Factory)->withServiceAccount($firebasePath);
        $this->messaging = $factory->createMessaging();
    }

    /**
     * Kirim notifikasi ke 1 user
     */
    public function sendToUser($fcmToken, $title, $body, $data = [])
    {
        try {
            $notification = Notification::create($title, $body);

            $message = CloudMessage::withTarget('token', $fcmToken)
                ->withNotification($notification)
                ->withData($data);

            $this->messaging->send($message);

            Log::info('FCM notification sent successfully', [
                'title' => $title,
                'body' => $body,
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('FCM Send Error: ' . $e->getMessage(), [
                'title' => $title,
                'body' => $body,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * Kirim notifikasi ke banyak user sekaligus
     */
    public function sendToMultipleUsers($fcmTokens, $title, $body, $data = [])
    {
        try {
            $notification = Notification::create($title, $body);

            $message = CloudMessage::new()
                ->withNotification($notification)
                ->withData($data);

            $this->messaging->sendMulticast($message, $fcmTokens);

            Log::info('FCM multicast notification sent successfully', [
                'title' => $title,
                'body' => $body,
                'recipients' => count($fcmTokens),
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('FCM Multicast Send Error: ' . $e->getMessage(), [
                'title' => $title,
                'body' => $body,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * Kirim notifikasi ke topic (opsional)
     */
    public function sendToTopic($topic, $title, $body, $data = [])
    {
        try {
            $notification = Notification::create($title, $body);

            $message = CloudMessage::withTarget('topic', $topic)
                ->withNotification($notification)
                ->withData($data);

            $this->messaging->send($message);

            Log::info('FCM topic notification sent successfully', [
                'topic' => $topic,
                'title' => $title,
                'body' => $body,
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('FCM Topic Send Error: ' . $e->getMessage(), [
                'topic' => $topic,
                'title' => $title,
                'body' => $body,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }
}
