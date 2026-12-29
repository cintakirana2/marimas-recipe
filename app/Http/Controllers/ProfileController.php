<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    // HALAMAN PROFIL
    public function edit()
    {
        /** @var User $user */
        $user = Auth::user();

        return view('profile.edit', compact('user'));
    }


    // UPDATE INFORMASI DAN FOTO PROFIL
    public function update(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
            ],

            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'avatar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        // Simpan nama dan email
        $user->name = $request->name;
        $user->email = $request->email;

        // Jika pengguna mengunggah foto baru
        if ($request->hasFile('avatar')) {

            // Hapus foto lama
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            // Simpan foto baru
            $avatar = $request->file('avatar')
                ->store('avatars', 'public');

            $user->avatar = $avatar;
        }

        // Simpan perubahan profil
        $user->save();

        return redirect()
            ->route('profile.edit')
            ->with('status', 'Profil berhasil diperbarui!');
    }


    // UPDATE PASSWORD
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => [
                'required',
                'current_password',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ], [
            'current_password.current_password' =>
                'Password saat ini tidak sesuai.',

            'password.min' =>
                'Password baru minimal 8 karakter.',

            'password.confirmed' =>
                'Konfirmasi password tidak cocok.',
        ]);

        /** @var User $user */
        $user = Auth::user();

        // Simpan password baru
        $user->password = Hash::make($request->password);

        $user->save();

        return redirect()
            ->route('profile.edit')
            ->with('password_status', 'Password berhasil diperbarui!');
    }


    // HALAMAN POSTINGAN SAYA
    public function myRecipes()
    {
        /** @var User $user */
        $user = Auth::user();

        // Mengambil resep milik pengguna yang sedang login
        $userRecipes = Recipe::where('user_id', $user->id)
            ->latest('updated_at')
            ->paginate(12);

        return view('profile.posts', compact(
            'user',
            'userRecipes'
        ));
    }
}
