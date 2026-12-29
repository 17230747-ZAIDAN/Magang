<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $query = Member::orderedByHierarchy();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('party', 'like', "%{$search}%")
                  ->orWhere('faction', 'like', "%{$search}%")
                  ->orWhere('electoral_district', 'like', "%{$search}%")
                  ->orWhere('commission', 'like', "%{$search}%");
            });
        }

        if ($request->filled('party')) {
            $query->where('party', $request->party);
        }

        $members = $query->paginate(12)->withQueryString();
        $parties = Member::distinct()->whereNotNull('party')->pluck('party');

        return view('v_admin.anggota.index', compact('members', 'parties'));
    }

    public function create()
    {
        $commissions = ['Komisi I', 'Komisi II', 'Komisi III', 'Komisi IV'];
        return view('v_admin.anggota.create', compact('commissions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'party' => 'required|string|max:100',
            'electoral_district' => 'required|string|max:255',
            'position' => 'nullable|string|max:100',
            'commission' => 'nullable|in:Komisi I,Komisi II,Komisi III,Komisi IV',
            'faction' => 'nullable|string|max:100',
            'education' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:150',
            'phone' => 'nullable|string|max:30',
            'biography' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'is_active' => 'nullable|boolean',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $fileName = time() . '_' . Str::slug($request->name) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/members'), $fileName);
            $photoPath = 'uploads/members/' . $fileName;
        }

        $position = $validated['position'] ?? null;
        $commission = Member::isLeadershipPosition($position)
            ? null
            : ($validated['commission'] ?? null);

        Member::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . Str::random(5),
            'party' => $validated['party'],
            'electoral_district' => $validated['electoral_district'],
            'position' => $position,
            'commission' => $commission,
            'faction' => $validated['faction'],
            'education' => $validated['education'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'biography' => $validated['biography'],
            'photo' => $photoPath,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.anggota.index')
            ->with('success', 'Data anggota dewan berhasil ditambahkan.');
    }

    public function edit(Member $anggota)
    {
        $member = $anggota;
        $commissions = ['Komisi I', 'Komisi II', 'Komisi III', 'Komisi IV'];
        return view('v_admin.anggota.edit', compact('member', 'commissions'));
    }

    public function update(Request $request, Member $anggota)
    {
        $member = $anggota;
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'party' => 'required|string|max:100',
            'electoral_district' => 'required|string|max:255',
            'position' => 'nullable|string|max:100',
            'commission' => 'nullable|in:Komisi I,Komisi II,Komisi III,Komisi IV',
            'faction' => 'nullable|string|max:100',
            'education' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:150',
            'phone' => 'nullable|string|max:30',
            'biography' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'is_active' => 'nullable|boolean',
        ]);

        $photoPath = $member->photo;
        if ($request->hasFile('photo')) {
            if ($member->photo && File::exists(public_path($member->photo))) {
                File::delete(public_path($member->photo));
            }
            $file = $request->file('photo');
            $fileName = time() . '_' . Str::slug($request->name) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/members'), $fileName);
            $photoPath = 'uploads/members/' . $fileName;
        }

        $position = $validated['position'] ?? null;
        $commission = Member::isLeadershipPosition($position)
            ? null
            : ($validated['commission'] ?? null);

        $member->update([
            'name' => $validated['name'],
            'party' => $validated['party'],
            'electoral_district' => $validated['electoral_district'],
            'position' => $position,
            'commission' => $commission,
            'faction' => $validated['faction'],
            'education' => $validated['education'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'biography' => $validated['biography'],
            'photo' => $photoPath,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.anggota.index')
            ->with('success', 'Data anggota dewan berhasil diperbarui.');
    }

    public function destroy(Member $anggota)
    {
        if ($anggota->photo && File::exists(public_path($anggota->photo))) {
            File::delete(public_path($anggota->photo));
        }

        $anggota->delete();

        return redirect()->route('admin.anggota.index')
            ->with('success', 'Data anggota dewan berhasil dihapus.');
    }
}
