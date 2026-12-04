<?php

namespace App\Http\Controllers;

use App\Services\TelegramBotService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TelegramWebhookController extends Controller
{
    public function handle(Request $request, TelegramBotService $bot): JsonResponse
    {
        $secret = config('services.telegram.webhook_secret');

        // Telegram mengirim secret yang kita daftarkan saat setWebhook lewat header ini
        if ($secret && ! hash_equals($secret, (string) $request->header('X-Telegram-Bot-Api-Secret-Token'))) {
            abort(403);
        }

        // Gunakan JSON_BIGINT_AS_STRING agar chat_id 10-digit tidak berubah menjadi float/overflow di PHP 32-bit
        $rawContent = $request->getContent();
        $update = $rawContent !== ''
            ? json_decode($rawContent, true, 512, JSON_BIGINT_AS_STRING)
            : $request->all();

        if (! is_array($update)) {
            $update = [];
        }

        $bot->handleUpdate($update);

        // Selalu 200 supaya Telegram tidak mengulang kirim update yang sama
        return response()->json(['ok' => true]);
    }
}
