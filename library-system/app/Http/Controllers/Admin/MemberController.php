<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class MemberController extends Controller
{
    /**
     * Get view prefix based on current route
     */
    private function getViewPrefix()
    {
        $routeName = request()->route()->getName();
        if (str_starts_with($routeName, 'librarian.')) {
            return 'librarian';
        }
        return 'admin';
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Member::with('user');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            })->orWhere('member_code', 'like', "%{$search}%")
              ->orWhere('student_id', 'like', "%{$search}%");
        }

        $members = $query->latest()->paginate(10);
        $prefix = $this->getViewPrefix();

        return view("{$prefix}.members.index", compact('members', 'prefix'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $prefix = $this->getViewPrefix();
        return view("{$prefix}.members.create", compact('prefix'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'member_code' => 'required|string|max:20|unique:members',
            'student_id' => 'nullable|string|max:20|unique:members',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        DB::transaction(function() use ($request) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'member',
                'phone' => $request->phone,
                'address' => $request->address,
            ]);

            Member::create([
                'user_id' => $user->id,
                'member_code' => $request->member_code,
                'student_id' => $request->student_id,
                'join_date' => now(),
                'status' => 'active',
            ]);
        });

        $prefix = $this->getViewPrefix();
        return redirect()->route("{$prefix}.members.index")
            ->with('success', 'Anggota berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Member $member)
    {
        $member->load(['user', 'borrowings.book']);
        $prefix = $this->getViewPrefix();
        return view("{$prefix}.members.show", compact('member', 'prefix'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Member $member)
    {
        $member->load('user');
        $prefix = $this->getViewPrefix();
        return view("{$prefix}.members.edit", compact('member', 'prefix'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Member $member)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $member->user_id,
            'password' => 'nullable|string|min:8|confirmed',
            'member_code' => 'required|string|max:20|unique:members,member_code,' . $member->id,
            'student_id' => 'nullable|string|max:20|unique:members,student_id,' . $member->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'status' => 'required|in:active,inactive,suspended',
        ]);

        DB::transaction(function() use ($request, $member) {
            $userData = [
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
            ];

            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }

            $member->user->update($userData);

            $member->update([
                'member_code' => $request->member_code,
                'student_id' => $request->student_id,
                'status' => $request->status,
            ]);
        });

        $prefix = $this->getViewPrefix();
        return redirect()->route("{$prefix}.members.index")
            ->with('success', 'Anggota berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Member $member)
    {
        $prefix = $this->getViewPrefix();

        if ($member->borrowings()->where('status', 'borrowed')->exists()) {
            return redirect()->route("{$prefix}.members.index")
                ->with('error', 'Tidak dapat menghapus anggota yang masih meminjam buku!');
        }

        DB::transaction(function() use ($member) {
            $user = $member->user;
            $member->delete();
            $user->delete();
        });

        return redirect()->route("{$prefix}.members.index")
            ->with('success', 'Anggota berhasil dihapus!');
    }
}
