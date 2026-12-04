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
        $message = $update['message'] ?? null;

        if (! $message || ! isset($message['chat']['id'])) {
            return;
        }

        // Hanya chat pribadi (bukan grup/channel)
        if (($message['chat']['type'] ?? 'private') !== 'private') {
            return;
        }

        // Simpan sebagai string agar ID Telegram 10-digit tidak overflow di PHP 32-bit
        $chatId = (string) $message['chat']['id'];

        // Penghuni membagikan kontak lewat tombol
        if (isset($message['contact'])) {
            $this->handleContact($chatId, $message);

            return;
        }

        $text = trim((string) ($message['text'] ?? ''));

        if (str_starts_with($text, '/start')) {
            $payload = trim(substr($text, strlen('/start')));
            $payload !== ''
                ? $this->linkByToken($chatId, $payload)
                : $this->askForPhone($chatId);

            return;
        }

        if (preg_match('/^\/resetpass(?:@\w+)?(?:\s|$)/i', $text)) {
            $this->handleResetPassword($chatId);

            return;
        }

        if (str_starts_with($text, '/stop')) {
            $this->unlink($chatId);

            return;
        }

        $this->reply($chatId, "Halo! Saya bot *KosConnect*.\n\n• Ketik /start untuk menghubungkan akun\n• Ketik /resetpass (khusus Pemilik terhubung) untuk mereset password\n• Ketik /stop untuk memutus tautan Telegram");
    }

    protected function linkByToken(string $chatId, string $token): void
    {
        if (str_starts_with($token, 'usr_') || str_starts_with($token, 'pemilik_')) {
            $user = User::where('telegram_link_token', $token)->first();

            if (! $user) {
                $existingUser = User::where('telegram_chat_id', $chatId)->first();

                if ($existingUser) {
                    $this->reply(
                        $chatId,
                        "ℹ️ Akun Telegram ini sudah terhubung dengan akun *{$this->escape($existingUser->name)}* (`{$existingUser->email}`).\n\nSilakan muat ulang halaman *Profil Pemilik* di KosConnect atau ketik /resetpass jika ingin mereset password.",
                        true
                    );

                    return;
                }

                $this->reply($chatId, 'Tautan tidak valid atau sudah kedaluwarsa. Silakan buka halaman *Profil Pemilik* di KosConnect dan klik ulang tombol hubungkan.');

                return;
            }

            $this->completeUserLink($user, $chatId);

            return;
        }

        $tenant = Tenant::where('telegram_link_token', $token)->first();

        if (! $tenant) {
            $this->reply($chatId, 'Tautan tidak valid atau sudah kedaluwarsa. Silakan buka lagi halaman *Pengingat Iuran* di aplikasi KosConnect dan tekan tombol hubungkan.');

            return;
        }

        $this->completeLink($tenant, $chatId);
    }

    protected function handleContact(string $chatId, array $message): void
    {
        $contact = $message['contact'];
        $contactUserId = isset($contact['user_id']) ? (string) $contact['user_id'] : null;
        $senderUserId = isset($message['from']['id']) ? (string) $message['from']['id'] : null;

        // Pastikan kontak yang dibagikan adalah milik pengirim sendiri, bukan kontak orang lain
        if ($contactUserId === null || $contactUserId !== $senderUserId) {
            $this->reply($chatId, 'Mohon bagikan nomor HP *Anda sendiri* lewat tombol yang disediakan.', true);

            return;
        }

        $normalized = self::normalizePhone((string) ($contact['phone_number'] ?? ''));

        $matches = Tenant::where('status', 'active')->get()
            ->filter(fn (Tenant $t) => self::normalizePhone((string) $t->phone) === $normalized)
            ->values();

        if ($normalized === '' || $matches->count() !== 1) {
            $this->reply($chatId, $matches->count() > 1
                ? 'Nomor HP ini terdaftar lebih dari satu penghuni. Silakan hubungkan lewat tombol di halaman *Pengingat Iuran* aplikasi KosConnect.'
                : 'Nomor HP Anda belum terdaftar sebagai penghuni aktif. Hubungi pengurus kos untuk memastikan nomor HP Anda sudah benar.');

            return;
        }

        $this->completeLink($matches->first(), $chatId);
    }

    protected function handleResetPassword(string $chatId): void
    {
        $user = User::where('telegram_chat_id', $chatId)
            ->where('role', Role::PEMILIK->value)
            ->first();

        if (! $user) {
            $this->reply(
                $chatId,
                "❌ Akun Telegram ini belum terhubung dengan akun *Pemilik* KosConnect.\n\nSilakan hubungkan terlebih dahulu melalui halaman *Profil Pemilik* di aplikasi KosConnect.",
                true
            );

            return;
        }

        if (! $user->is_active) {
            $this->reply($chatId, 'Akun pemilik ini sedang berstatus nonaktif dan tidak dapat mereset password.', true);

            return;
        }

        $newPassword = $this->generateRandomPassword(8);
        $user->password = Hash::make($newPassword);
        $user->setRememberToken(Str::random(60));
        $user->save();

        $this->reply(
            $chatId,
            "🔐 *RESET PASSWORD PEMILIK*\n\n"
            . "Password akun *{$this->escape($user->name)}* (`{$user->email}`) berhasil direset.\n\n"
            . "Password baru Anda (8 karakter):\n"
            . "`{$newPassword}`\n\n"
            . 'Sesi login aktif Anda telah dikeluarkan secara otomatis. Silakan login kembali ke *KosConnect* menggunakan password tersebut, lalu sesuaikan kembali password Anda melalui menu *Profil Pemilik*.',
            true
        );
    }

    protected function generateRandomPassword(int $length = 8): string
    {
        $maxIndex = strlen(self::RESET_PASSWORD_CHARSET) - 1;
        $password = '';

        for ($i = 0; $i < $length; $i++) {
            $password .= self::RESET_PASSWORD_CHARSET[random_int(0, $maxIndex)];
        }

        return $password;
    }

    protected function askForPhone(string $chatId): void
    {
        $this->post('sendMessage', [
            'chat_id' => $chatId,
            'text' => "Halo! Saya bot pengingat iuran *KosConnect*.\n\nUntuk menghubungkan akun, tekan tombol *Bagikan Nomor HP* di bawah. Nomor akan dicocokkan dengan nomor yang terdaftar di data penghuni.",
            'parse_mode' => 'Markdown',
            'reply_markup' => [
                'keyboard' => [[['text' => '📱 Bagikan Nomor HP', 'request_contact' => true]]],
                'resize_keyboard' => true,
                'one_time_keyboard' => true,
            ],
        ]);
    }

    protected function completeLink(Tenant $tenant, string $chatId): void
    {
        // Satu chat Telegram hanya boleh terhubung ke satu penghuni
        Tenant::where('telegram_chat_id', $chatId)->where('id', '!=', $tenant->id)
            ->update(['telegram_chat_id' => null]);

        $tenant->update(['telegram_chat_id' => $chatId]);

        $this->reply($chatId,
            "✅ Akun Telegram berhasil terhubung, *{$this->escape($tenant->full_name)}*!\n\n"
            . "Anda akan menerima pengingat iuran kos pada *H-7*, *H-1*, dan *hari jatuh tempo*.",
            true
        );
    }

    protected function completeUserLink(User $user, string $chatId): void
    {
        // Satu chat Telegram hanya boleh terhubung ke satu akun user
        User::where('telegram_chat_id', $chatId)->where('id', '!=', $user->id)
            ->update(['telegram_chat_id' => null]);

        $user->update([
            'telegram_chat_id' => $chatId,
            'telegram_link_token' => null,
        ]);

        $this->reply($chatId,
            "✅ Akun Telegram berhasil terhubung ke akun *{$this->escape($user->name)}*!\n\n"
            . "Jika suatu saat Anda lupa password, kirim perintah /resetpass ke bot ini untuk mengganti password dengan kode acak 8 karakter.",
            true
        );
    }

    public function notifyUnlinkedFromWeb(int|string $chatId): void
    {
        $this->reply(
            (string) $chatId,
            'Akun Telegram Anda telah diputuskan dari halaman *Pengingat Iuran* di KosConnect. Ketik /start atau hubungkan kembali lewat aplikasi jika ingin menerima pengingat lagi.',
            true
        );
    }

    public function notifyOwnerUnlinkedFromWeb(int|string $chatId): void
    {
        $this->reply(
            (string) $chatId,
            'Koneksi Telegram untuk akun *Pemilik KosConnect* telah diputuskan dari halaman *Profil Pemilik*. Anda dapat menghubungkannya kembali kapan saja melalui aplikasi.',
            true
        );
    }

    protected function unlink(string $chatId): void
    {
        $tenantCount = Tenant::where('telegram_chat_id', $chatId)->update(['telegram_chat_id' => null]);
        $userCount = User::where('telegram_chat_id', $chatId)->update(['telegram_chat_id' => null]);

        $this->reply($chatId, ($tenantCount + $userCount) > 0
            ? 'Akun Telegram diputuskan. Anda tidak akan menerima notifikasi lagi. Ketik /start atau hubungkan ulang lewat aplikasi KosConnect.'
            : 'Akun Telegram ini belum terhubung ke akun mana pun.',
            true
        );
    }

    /** 0812..., +62812..., 62812... -> 62812... */
    public static function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';

        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        return $digits;
    }

    /**
     * Kirim pesan teks (Markdown) ke chat Telegram tertentu.
     */
    public function sendMessage(int|string $chatId, string $text): bool
    {
        return $this->post('sendMessage', [
            'chat_id' => (string) $chatId,
            'text' => $text,
            'parse_mode' => 'Markdown',
        ]);
    }

    protected function reply(int|string $chatId, string $text, bool $removeKeyboard = false): void
    {
        $payload = ['chat_id' => (string) $chatId, 'text' => $text, 'parse_mode' => 'Markdown'];

        if ($removeKeyboard) {
            $payload['reply_markup'] = ['remove_keyboard' => true];
        }

        $this->post('sendMessage', $payload);
    }

    protected function post(string $method, array $payload): bool
    {
        $token = config('services.telegram.bot_token');

        if (! $token) {
            Log::warning('TelegramBotService: TELEGRAM_BOT_TOKEN belum diset.');

            return false;
        }

        try {
            $response = Http::timeout(8)->post("https://api.telegram.org/bot{$token}/{$method}", $payload);

            if (! $response->successful()) {
                Log::warning("TelegramBotService {$method} gagal", ['body' => $response->body()]);

                return false;
            }

            return true;
        } catch (\Throwable $e) {
            Log::error("TelegramBotService {$method} exception: " . $e->getMessage());

            return false;
        }
    }

    /** Escape karakter khusus Markdown (legacy) Telegram. */
    public function escape(string $text): string
    {
        return preg_replace('/([_*`\[])/', '\\\\$1', $text) ?? $text;
    }
}
