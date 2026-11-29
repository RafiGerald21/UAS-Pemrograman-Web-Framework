<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('q');

        $members = Member::withCount('borrowings')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('member_code', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->get();

        return view('members.index', compact('members', 'search'));
    }

    public function create()
    {
        return view('members.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules(), $this->messages());

        Member::create($validated);

        return redirect()->route('members.index')
            ->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function show(Member $member)
    {
        $member->load(['borrowings' => fn ($q) => $q->latest()]);

        return view('members.show', compact('member'));
    }

    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $validated = $request->validate($this->rules($member), $this->messages());

        $member->update($validated);

        return redirect()->route('members.index')
            ->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function destroy(Member $member)
    {
        // borrowings.member_id memakai cascade, jadi menghapus anggota
        // akan ikut menghapus riwayat peminjamannya. Karena itu diblokir.
        if ($member->borrowings()->exists()) {
            return back()->with('error', 'Anggota tidak dapat dihapus karena sudah memiliki riwayat peminjaman.');
        }

        $member->delete();

        return redirect()->route('members.index')
            ->with('success', 'Anggota berhasil dihapus.');
    }

    private function rules(?Member $member = null): array
    {
        return [
            'name'        => ['required', 'string', 'min:3', 'max:255', 'regex:/^[\pL\s\.\,\-\']+$/u'],
            'member_code' => ['required', 'string', 'max:20', 'regex:/^[A-Za-z0-9\-]+$/', Rule::unique('members', 'member_code')->ignore($member?->id)],
            'phone'       => ['nullable', 'regex:/^[0-9\+\-\s]+$/', 'min:8', 'max:20'],
            'address'     => ['nullable', 'string', 'max:500'],
        ];
    }

    private function messages(): array
    {
        return [
            'name.required'        => 'Nama anggota wajib diisi.',
            'name.min'             => 'Nama anggota minimal 3 karakter.',
            'name.max'             => 'Nama anggota maksimal 255 karakter.',
            'name.regex'           => 'Nama anggota hanya boleh berisi huruf, spasi, titik, koma, dan tanda hubung.',
            'member_code.required' => 'Kode anggota wajib diisi.',
            'member_code.max'      => 'Kode anggota maksimal 20 karakter.',
            'member_code.regex'    => 'Kode anggota hanya boleh berisi huruf, angka, dan tanda hubung.',
            'member_code.unique'   => 'Kode anggota sudah digunakan.',
            'phone.regex'          => 'Nomor HP hanya boleh berisi angka, +, -, dan spasi.',
            'phone.min'            => 'Nomor HP minimal 8 karakter.',
            'phone.max'            => 'Nomor HP maksimal 20 karakter.',
            'address.max'          => 'Alamat maksimal 500 karakter.',
        ];
    }
}