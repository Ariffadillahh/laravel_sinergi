<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function getRegularUsers(Request $request)
    {
        $users = User::whereNotIn('role', ['MITRA', 'ALUMNI'])
            ->where('id', '!=', $request->user()->id)
            ->get(['id', 'username', 'full_name', 'path_photo', 'role']);

        return response()->json(['success' => true, 'data' => $users]);
    }

    public function getAllUsers(Request $request)
    {
        $users = User::where('id', '!=', $request->user()->id)
            ->where('status', 'APPROVED')
            ->get(['id', 'username', 'full_name', 'path_photo', 'role']);

        return response()->json(['success' => true, 'data' => $users]);
    }

    public function getPaginatedUsers(Request $request)
    {
        $limit = $request->query('limit', 10);
        $search = $request->query('search', '');

        $query = User::where('status', 'APPROVED');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'LIKE', "%{$search}%")
                    ->orWhere('personal_number', 'LIKE', "%{$search}%");
            });
        }

        $users = $query->orderBy('full_name', 'asc')->paginate($limit);

        return response()->json(['success' => true, 'data' => $users]);
    }

    public function getPendingRequests()
    {
        // Query menggunakan Eloquent & Relationship (jika ada forum, sesuaikan relationshipnya)
        $users = User::where('status', 'PENDING')->orderBy('created_at', 'desc')->get();
        return response()->json(['success' => true, 'data' => $users]);
    }

    public function approveUser($id)
    {
        $user = User::where('id', $id)->where('status', 'PENDING')->first();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User tidak ditemukan.'], 404);
        }

        $user->update(['status' => 'APPROVED']);

        // Catatan: Jika Anda butuh update table FORUM_MEMBERS, 
        // gunakan: ForumMember::where('user_id', $id)->update(['status' => 'JOINED']);

        return response()->json(['success' => true, 'message' => 'User berhasil disetujui.']);
    }

    public function rejectUser($id)
    {
        $user = User::where('id', $id)->where('status', 'PENDING')->first();
        if ($user) {
            $user->delete(); // Atau cascade hapus related model jika dibutuhkan
            return response()->json(['success' => true, 'message' => 'User berhasil ditolak/dihapus.']);
        }
        return response()->json(['success' => false, 'message' => 'User tidak ditemukan.'], 404);
    }
}
