<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramAlertService
{
    /**
     * Send connection outage alert to Telegram.
     *
     * @param \App\Models\Location $location
     * @param string $pesan
     * @param string|null $time
     * @return void
     */
    public static function sendAlert($location, string $pesan, $time = null): void
    {
        $token = env('TELEGRAM_BOT_TOKEN');
        $chatId = env('TELEGRAM_CHAT_ID');

        if (!$token || !$chatId) {
            Log::warning("Telegram credentials not configured. Skipping alert for {$location->nama_lokasi}.");
            return;
        }

        $formattedTime = $time ? date('Y-m-d H:i:s', strtotime($time)) : now()->format('Y-m-d H:i:s');

        $text = "🔴 *ALERT: AP DOWN / UNREACHABLE*\n\n"
              . "• *Lokasi*: {$location->nama_lokasi} (Gedung {$location->gedung} Lt.{$location->lantai})\n"
              . "• *IP Address*: `{$location->ip_address}`\n"
              . "• *Waktu*: {$formattedTime}\n"
              . "• *Status*: {$pesan}";

        try {
            $response = Http::post("https://api.telegram.org/bot{$token}/sendMessage", [
                'chat_id' => $chatId,
                'text' => $text,
                'parse_mode' => 'Markdown',
            ]);

            if (!$response->successful()) {
                Log::error("Telegram API alert error: " . $response->body());
            }
        } catch (\Exception $e) {
            Log::error("Telegram request failed: " . $e->getMessage());
        }
    }
}
