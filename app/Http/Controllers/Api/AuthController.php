<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Mail\RegistrationMail;
use App\Mail\ForgetPasswordMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function signIn(Request $request)
    {
        $request->validate([
            'username_or_email' => 'required',
            'password' => 'required'
        ]);

        $user = User::where('username', $request->username_or_email)
            ->orWhere('email', $request->username_or_email)
            ->orWhere('personal_number', $request->username_or_email)
            ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['success' => false, 'message' => 'Username, email, atau password salah!'], 401);
        }

        if ($user->status !== 'APPROVED') {
            return response()->json(['success' => false, 'message' => 'Akun Anda belum di-approve!'], 403);
        }

        if ($user->role === 'MAHASISWA' && $user->tahun_masuk && $user->jenjang_studi) {
            $durasiStudi = $user->jenjang_studi === 'D4' ? 4 : ($user->jenjang_studi === 'D3' ? 3 : 0);

            if ($durasiStudi > 0) {
                $tahunLulus = $user->tahun_masuk + $durasiStudi;
                $tahunSekarang = (int) date('Y');
                $bulanSekarang = (int) date('m');

                if ($tahunSekarang > $tahunLulus || ($tahunSekarang === $tahunLulus && $bulanSekarang >= 10)) {
                    $user->update(['role' => 'ALUMNI']);
                }
            }
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil',
            'token' => $token,
            'user' => $user
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['success' => true, 'message' => 'Logout berhasil']);
    }


    public function setUp(Request $request)
    {
        $request->validate([
            'jenjang_studi' => 'required',
            'tahun_masuk' => 'required|integer',
            'prodi' => 'required'
        ]);

        $user = $request->user();
        $user->update([
            'jenjang_studi' => $request->jenjang_studi,
            'tahun_masuk' => $request->tahun_masuk,
            'prodi' => $request->prodi
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Profile berhasil diupdate!',
            'user' => $user
        ]);
    }

    public function register(Request $request)
    {
        $request->validate([
            'FullName' => 'required',
            'username' => 'required|unique:users,username',
            'personal_number' => 'required|unique:users,personal_number',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'photo' => 'nullable|image|max:2048'
        ]);

        $role = null;
        if (preg_match('/\.tik\d+@stu\.pnj\.ac\.id$/', $request->email)) {
            $role = 'MAHASISWA';
        } elseif (str_ends_with($request->email, '@tik.pnj.ac.id') || str_ends_with($request->email, '@lecturer.pnj.ac.id')) {
            $role = 'DOSEN';
        } else {
            return response()->json(['success' => false, 'message' => 'Gunakan email PNJ yang valid.'], 400);
        }

        $tempPhotoPath = null;
        if ($request->hasFile('photo')) {
            $tempPhotoPath = $request->file('photo')->store('users/temp', 'public');
        }

        $otp = rand(1000, 9999);
        $registrationData = [
            'id' => Str::uuid()->toString(),
            'username' => $request->username,
            'personal_number' => $request->personal_number,
            'full_name' => $request->FullName,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $role,
            'otp' => $otp,
            'temp_photo_path' => $tempPhotoPath
        ];

        Cache::put('register_' . $request->email, $registrationData, now()->addMinutes(5));

        Mail::to($request->email)->send(new RegistrationMail($request->FullName, $otp));

        return response()->json([
            'success' => true,
            'message' => 'OTP berhasil dikirim ke email Anda.',
            'email' => $request->email,
            'role' => $role
        ]);
    }

    public function resendRegistrationOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $sessionData = Cache::get('register_' . $request->email);

        if (!$sessionData) {
            return response()->json(['success' => false, 'message' => 'Sesi pendaftaran Anda telah berakhir. Silakan ulangi pendaftaran.'], 400);
        }

        $newOtp = rand(1000, 9999);
        $sessionData['otp'] = $newOtp;
        Cache::put('register_' . $request->email, $sessionData, now()->addMinutes(5));

        Mail::to($request->email)->send(new RegistrationMail($sessionData['full_name'], $newOtp));

        return response()->json(['success' => true, 'message' => 'Kode OTP baru berhasil dikirim.']);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required'
        ]);

        $sessionData = Cache::get('register_' . $request->email);

        if (!$sessionData) {
            return response()->json(['success' => false, 'message' => 'Sesi pendaftaran tidak ditemukan atau kadaluarsa.'], 400);
        }

        if ((string)$sessionData['otp'] !== (string)$request->otp) {
            return response()->json(['success' => false, 'message' => 'Kode OTP yang dimasukkan salah.'], 400);
        }

        $finalPhotoPath = null;
        if (!empty($sessionData['temp_photo_path']) && Storage::disk('public')->exists($sessionData['temp_photo_path'])) {
            $finalPhotoPath = str_replace('temp/', 'photos/', $sessionData['temp_photo_path']);
            Storage::disk('public')->move($sessionData['temp_photo_path'], $finalPhotoPath);
        }

        $user = User::create([
            'id' => $sessionData['id'],
            'username' => $sessionData['username'],
            'personal_number' => $sessionData['personal_number'],
            'full_name' => $sessionData['full_name'],
            'email' => $sessionData['email'],
            'password' => $sessionData['password'],
            'role' => $sessionData['role'],
            'path_photo' => $finalPhotoPath,
            'status' => 'APPROVED'
        ]);

        Cache::forget('register_' . $request->email);
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Registrasi berhasil!',
            'token' => $token,
            'user' => $user
        ]);
    }


    public function sendPasswordResetOtp(Request $request)
    {
        $request->validate([
            'username_or_email' => 'required',
            'new_password' => 'required|min:6'
        ]);

        $identifier = $request->username_or_email;
        $user = User::where('username', $identifier)
            ->orWhere('email', $identifier)
            ->first();

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User dengan username atau email tersebut tidak ditemukan.'], 404);
        }

        $otp = rand(1000, 9999);
        $sessionData = [
            'user_id' => $user->id,
            'new_password' => Hash::make($request->new_password),
            'otp' => $otp,
        ];

        Cache::put('forget_password_' . $user->email, $sessionData, now()->addMinutes(5));

        Mail::to($user->email)->send(new ForgetPasswordMail($user->full_name, $otp));

        return response()->json([
            'success' => true,
            'message' => 'OTP berhasil dikirim. Silakan cek email Anda.',
            'email' => $user->email
        ]);
    }

    public function verifyOtpForgetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required'
        ]);

        $sessionData = Cache::get('forget_password_' . $request->email);

        if (!$sessionData) {
            return response()->json(['success' => false, 'message' => 'Sesi verifikasi tidak ditemukan atau sudah kadaluarsa.'], 400);
        }

        if ((string)$sessionData['otp'] !== (string)$request->otp) {
            return response()->json(['success' => false, 'message' => 'Kode OTP yang Anda masukkan salah.'], 400);
        }

        $user = User::find($sessionData['user_id']);
        if ($user) {
            $user->update(['password' => $sessionData['new_password']]);

            Cache::forget('forget_password_' . $request->email);

            return response()->json(['success' => true, 'message' => 'Password Anda berhasil diubah! Silakan login.']);
        }

        return response()->json(['success' => false, 'message' => 'Gagal mengupdate password.'], 500);
    }

    public function resendOtpForgetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $sessionData = Cache::get('forget_password_' . $request->email);

        if (!$sessionData) {
            return response()->json(['success' => false, 'message' => 'Sesi Anda telah berakhir. Silakan ulangi proses dari awal.'], 400);
        }

        $user = User::find($sessionData['user_id']);
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User tidak ditemukan.'], 404);
        }

        $newOtp = rand(1000, 9999);
        $sessionData['otp'] = $newOtp;
        Cache::put('forget_password_' . $request->email, $sessionData, now()->addMinutes(5));

        Mail::to($user->email)->send(new ForgetPasswordMail($user->full_name, $newOtp));

        return response()->json(['success' => true, 'message' => 'Kode OTP baru berhasil dikirim.']);
    }

    public function me(Request $request)
    {
        return response()->json([
            'success' => true,
            'message' => 'Data user berhasil diambil.',
            'user' => $request->user()
        ]);
    }
}
