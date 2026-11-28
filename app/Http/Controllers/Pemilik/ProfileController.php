<?php

namespace App\Http\Controllers\Pemilik;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        abort_if($user->role !== Role::PEMILIK, 403);

        if (! $user->telegram_chat_id && ! $user->telegram_link_token) {
            $user->update(['telegram_link_token' => 'usr_' . Str::random(24)]);
        }

        $botUsername = config('services.telegram.bot_username');
        $telegramLink = ($botUsername && $user->telegram_link_token)
            ? "https://t.me/{$botUsername}?start={$user->telegram_link_token}"
            : null;

        return view('pemilik.profile.edit', compact('user', 'botUsername', 'telegramLink'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        abort_if($user->role !== Role::PEMILIK, 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'required_with:password_confirmation', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required' => 'Nama pemilik wajib diisi.',
            'email.required' => 'Email pemilik wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah digunakan oleh akun lain.',
            'password.required_with' => 'Password baru wajib diisi jika konfirmasi password diisi.',
            'password.min' => 'Password baru minimal terdiri dari 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok. Pastikan kedua kolom password sama.',
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()->route('pemilik.profile.edit')
            ->with('success', 'Profil pemilik berhasil diperbarui.');
    }

    public function unlinkTelegram()
    {
        $user = Auth::user();
        abort_if($user->role !== Role::PEMILIK, 403);

        $user->update([
            'telegram_chat_id' => null,
            'telegram_link_token' => 'usr_' . Str::random(24),
        ]);

        return redirect()->route('pemilik.profile.edit')
            ->with('success', 'Tautan akun Telegram berhasil diputuskan.');
    }
}
