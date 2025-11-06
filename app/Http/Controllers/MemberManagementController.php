<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class MemberManagementController extends Controller
{
    public function adminIndex()
    {
        $members = User::whereHas('role', fn($q) => $q->where('name', 'Member'))
            ->with('memberships.plan')
            ->get();

        return view('admin.members.index', compact('members'));
    }

    public function show($id)
    {
        $member = User::with('memberships.plan')->findOrFail($id);
        return view('admin.members.show', compact('member'));
    }

    public function destroy($id)
    {
        $member = User::findOrFail($id);
        $member->delete();
        return redirect()->route('admin.members')->with('success', 'Member deleted successfully!');
    }

    // ✅ Toggle Active / Inactive
    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);

        if ($user->role && $user->role->name !== 'Member') {
            return back()->with('error', 'You can only toggle status for members.');
        }

        $user->is_active = !$user->is_active;
        $user->save();

        $status = $user->is_active ? 'activated' : 'deactivated';

        return back()->with('success', "Member has been {$status} successfully!");
    }
}
