<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MemberApiController extends Controller
{
    /**
     * Display all members.
     */
    public function index()
    {
        $members = Member::withCount('borrowings')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Data anggota berhasil ditampilkan.',
            'data' => $members
        ], 200);
    }

    /**
     * Store a new member.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_code' => [
                'required',
                'string',
                'max:255',
                'unique:members,member_code'
            ],
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:members,email'
            ],
            'phone' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string'],
        ]);

        $member = Member::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Anggota berhasil ditambahkan.',
            'data' => $member
        ], 201);
    }

    /**
     * Display a specific member.
     */
    public function show(string $id)
    {
        $member = Member::with('borrowings.book')
            ->withCount('borrowings')
            ->find($id);

        if (!$member) {
            return response()->json([
                'success' => false,
                'message' => 'Anggota tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail anggota berhasil ditampilkan.',
            'data' => $member
        ], 200);
    }

    /**
     * Update a member.
     */
    public function update(Request $request, string $id)
    {
        $member = Member::find($id);

        if (!$member) {
            return response()->json([
                'success' => false,
                'message' => 'Anggota tidak ditemukan.'
            ], 404);
        }

        $validated = $request->validate([
            'member_code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('members', 'member_code')->ignore($member->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('members', 'email')->ignore($member->id),
            ],
            'phone' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string'],
        ]);

        $member->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data anggota berhasil diperbarui.',
            'data' => $member->fresh()
        ], 200);
    }

    /**
     * Delete a member.
     */
    public function destroy(string $id)
    {
        $member = Member::find($id);

        if (!$member) {
            return response()->json([
                'success' => false,
                'message' => 'Anggota tidak ditemukan.'
            ], 404);
        }

        if ($member->borrowings()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Anggota tidak dapat dihapus karena masih memiliki riwayat peminjaman.'
            ], 422);
        }

        $member->delete();

        return response()->json([
            'success' => true,
            'message' => 'Anggota berhasil dihapus.'
        ], 200);
    }
}
