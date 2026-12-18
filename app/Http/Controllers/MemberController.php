<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    /**
     * Daftar anggota + pencarian + pagination (3 data per halaman).
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $members = Member::withCount('borrowings')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('member_code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->latest('id')
            ->paginate(3)
            ->withQueryString();

        return view('members.index', compact('members', 'search'));
    }

    /**
     * Form tambah anggota.
     */
    public function create()
    {
        return view('members.create');
    }

    /**
     * Simpan anggota baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_code' => ['required', 'string', 'max:20', Rule::unique('members', 'member_code')],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', Rule::unique('members', 'email')],
            'phone' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'address' => ['required', 'string'],
        ], $this->messages(), $this->attributes());

        Member::create($validated);

        return redirect()->route('members.index')
            ->with('success', 'Anggota berhasil ditambahkan.');
    }

    /**
     * Detail anggota + riwayat peminjamannya.
     */
    public function show(Member $member)
    {
        $member->load(['borrowings' => function ($query) {
            $query->with('book')->latest('borrow_date');
        }]);

        return view('members.show', compact('member'));
    }

    /**
     * Form edit anggota.
     */
    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    /**
     * Update anggota. Kode & email boleh sama dengan miliknya sendiri (ignore id).
     */
    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'member_code' => ['required', 'string', 'max:20', Rule::unique('members', 'member_code')->ignore($member->id)],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', Rule::unique('members', 'email')->ignore($member->id)],
            'phone' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'address' => ['required', 'string'],
        ], $this->messages(), $this->attributes());

        $member->update($validated);

        return redirect()->route('members.index')
            ->with('success', 'Data anggota berhasil diperbarui.');
    }

    /**
     * Hapus anggota. Diblokir jika anggota punya riwayat peminjaman apa pun.
     */
    public function destroy(Member $member)
    {
        if ($member->borrowings()->exists()) {
            return redirect()->route('members.index')
                ->with('error', "Anggota {$member->name} tidak bisa dihapus karena memiliki riwayat peminjaman.");
        }

        $member->delete();

        return redirect()->route('members.index')
            ->with('success', 'Anggota berhasil dihapus.');
    }

    /**
     * Pesan validasi berbahasa Indonesia.
     */
    private function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'unique' => ':attribute sudah digunakan anggota lain.',
            'email' => 'Format :attribute tidak valid.',
            'max' => ':attribute maksimal :max karakter.',
            'regex' => ':attribute hanya boleh berisi angka, spasi, + atau -.',
        ];
    }

    private function attributes(): array
    {
        return [
            'member_code' => 'Kode anggota',
            'name' => 'Nama',
            'email' => 'Email',
            'phone' => 'No. telepon',
            'address' => 'Alamat',
        ];
    }
}
