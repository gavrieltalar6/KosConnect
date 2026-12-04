<?php

namespace App\Services;

use App\Enums\Role;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Menangani pesan masuk ke bot Telegram KosConnect:
 *  1. Menghubungkan akun Telegram penghuni (/start <token> atau bagikan nomor HP).
 *  2. Menghubungkan akun Telegram pemilik (/start usr_<token> atau pemilik_<token>).
 *  3. Reset password pemilik otomatis via perintah /resetpass (password acak 8 karakter).
 */
class TelegramBotService
{
    private const RESET_PASSWORD_CHARSET = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789';

    public function handleUpdate(array $update): void
    {
        $message =$update['message'] ?? null;

        if (! $message \vert{}\vert{} ! isset($message['chat']['id'])) {
            return;
        }

        // Hanya chat pribadi (bukan grup/channel)
        if (($message['chat']['type'] ?? 'private') !== 'private') {
            return;
        }

        // Simpan sebagai string agar ID Telegram 10-digit tidak overflow di PHP 32-bit
        $chatId = (string)$message['chat']['id'];

        // Penghuni membagikan kontak lewat tombol
        if (isset($message['contact'])) {$this->handleContact($chatId,$message);

            return;
        }

        $text = trim((string) ($message['text'] ?? ''));

        if (str_starts_with($text, '/start')) {$payload = trim(substr($text, strlen('/start')));$payload !== ''
                ? $this->linkByToken($chatId,$payload)
                : $this->askForPhone($chatId);

            return;
        }

        if (preg_match('/^\/resetpass(?:@\w+)?(?:\s|$)/i',$text)) {
            $this->handleResetPassword($chatId);

            return;
        }

        if (str_starts_with($text, '/stop')) {
            $this->unlink($chatId);

            return;
        }

        $this->reply($chatId, "Halo! Saya bot *KosConnect*.\n\n• Ketik /start untuk menghubungkan akun\n• Ketik /resetpass (khusus Pemilik terhubung) untuk mereset password\n• Ketik /stop untuk memutus tautan Telegram");
    }

    protected function linkByToken(string $chatId, string$token): void
    {
        if (str_starts_with($token, 'usr_') \vert{}\vert{} str_starts_with($token, 'pemilik_')) {
            $user = User::where('telegram_link_token',$token)->first();

            if (! $user) {
                $existingUser = User::where('telegram_chat_id',$chatId)->first();

                if ($existingUser) {
                    $this->reply($chatId,
                        "ℹ️ Akun Telegram ini sudah terhubung dengan akun *{$this->escape($existingUser->name)}* (`{$existingUser->email}`).\n\nSilakan muat ulang halaman *Profil Pemilik* di KosConnect atau ketik /resetpass jika ingin mereset password.",
                        true
                    );

                    return;
                }

                $this->reply($chatId, 'Tautan tidak valid atau sudah kedaluwarsa. Silakan buka halaman *Profil Pemilik* di KosConnect dan klik ulang tombol hubungkan.');

                return;
            }

            $this->completeUserLink($user,$chatId);

            return;
        }

        $tenant = Tenant::where('telegram_link_token',$token)->first();

        if (! $tenant) {
            $this->reply($chatId, 'Tautan tidak valid atau sudah kedaluwarsa. Silakan buka lagi halaman *Pengingat Iuran* di aplikasi KosConnect dan tekan tombol hubungkan.');

            return;
        }

        $this->completeLink($tenant,$chatId);
    }

    protected function handleContact(string $chatId, array$message): void
    {
        $contact = $message['contact'];$contactUserId = isset($contact['user_id']) ? (string)$contact['user_id'] : null;
        $senderUserId = isset($message['from']['id']) ? (string)$message['from']['id'] : null;

        // Pastikan kontak yang dibagikan adalah milik pengirim sendiri, bukan kontak orang lain
        if ($contactUserId === null || $contactUserId !==$senderUserId) {
            $this->reply($chatId, 'Mohon bagikan nomor HP *Anda sendiri* lewat tombol yang disediakan.', true);

            return;
        }

        $normalized = self::normalizePhone((string) ($contact['phone_number'] ?? ''));

        $matches = Tenant::where('status', 'active')->get()
            ->filter(fn (Tenant $t) => self::normalizePhone((string) $t->phone) ===$normalized)
            ->values();
