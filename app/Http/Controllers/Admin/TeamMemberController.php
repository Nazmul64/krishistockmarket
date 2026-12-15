<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use Illuminate\Http\Request;

class TeamMemberController extends Controller
{
    /**
     * Admin: List & Manage Team Members
     */
    public function index(Request $request)
    {
        $role = $request->get('role', 'all');
        $query = TeamMember::orderBy('order_num', 'asc')->orderBy('id', 'desc');

        if ($role !== 'all' && $role !== '') {
            $query->where('role_type', $role);
        }

        $members = $query->get();
        $roleLabels = TeamMember::ROLE_LABELS;

        return view('admin.team_members.index', compact('members', 'roleLabels', 'role'));
    }

    /**
     * Admin: Store New Team Member
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'name_bn'     => 'nullable|string|max:255',
            'designation' => 'required|string|max:150',
            'role_type'   => 'required|string|max:50',
            'photo'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'phone'       => 'nullable|string|max:30',
            'email'       => 'nullable|email|max:120',
            'bio'         => 'nullable|string|max:1000',
            'order_num'   => 'nullable|integer',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $dir = public_path('upload/team_members');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $fileName = 'team_' . time() . '_' . rand(100, 999) . '.' . $request->file('photo')->getClientOriginalExtension();
            $request->file('photo')->move($dir, $fileName);
            $photoPath = 'upload/team_members/' . $fileName;
        }

        TeamMember::create([
            'name'        => $request->name,
            'name_bn'     => $request->name_bn,
            'designation' => $request->designation,
            'role_type'   => $request->role_type,
            'photo'       => $photoPath,
            'phone'       => $request->phone,
            'email'       => $request->email,
            'bio'         => $request->bio,
            'order_num'   => (int) $request->input('order_num', 0),
            'is_active'   => $request->has('is_active') ? (bool) $request->is_active : true,
        ]);

        return back()->with('success', 'টিম মেম্বার সফলভাবে যুক্ত করা হয়েছে!');
    }

    /**
     * Admin: Update Team Member
     */
    public function update(Request $request, $id)
    {
        $member = TeamMember::findOrFail($id);

        $request->validate([
            'name'        => 'required|string|max:255',
            'name_bn'     => 'nullable|string|max:255',
            'designation' => 'required|string|max:150',
            'role_type'   => 'required|string|max:50',
            'photo'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'phone'       => 'nullable|string|max:30',
            'email'       => 'nullable|email|max:120',
            'bio'         => 'nullable|string|max:1000',
            'order_num'   => 'nullable|integer',
        ]);

        $photoPath = $member->photo;
        if ($request->hasFile('photo')) {
            $dir = public_path('upload/team_members');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $fileName = 'team_' . time() . '_' . rand(100, 999) . '.' . $request->file('photo')->getClientOriginalExtension();
            $request->file('photo')->move($dir, $fileName);
            $photoPath = 'upload/team_members/' . $fileName;
        }

        $member->update([
            'name'        => $request->name,
            'name_bn'     => $request->name_bn,
            'designation' => $request->designation,
            'role_type'   => $request->role_type,
            'photo'       => $photoPath,
            'phone'       => $request->phone,
            'email'       => $request->email,
            'bio'         => $request->bio,
            'order_num'   => (int) $request->input('order_num', $member->order_num),
            'is_active'   => $request->has('is_active') ? (bool) $request->is_active : $member->is_active,
        ]);

        return back()->with('success', 'টিম মেম্বারের তথ্য আপডেট করা হয়েছে!');
    }

    /**
     * Admin: Toggle Active Status
     */
    public function toggleStatus($id)
    {
        $member = TeamMember::findOrFail($id);
        $member->update(['is_active' => !$member->is_active]);

        return back()->with('success', 'টিম মেম্বারের স্ট্যাটাস পরিবর্তন করা হয়েছে।');
    }

    /**
     * Admin: Delete Team Member
     */
    public function destroy($id)
    {
        $member = TeamMember::findOrFail($id);
        $member->delete();

        return back()->with('success', 'টিম মেম্বার মুছে ফেলা হয়েছে।');
    }

    /**
     * Public Website Page: /our-team
     */
    public function publicIndex(Request $request)
    {
        $role = $request->get('role', 'all');
        $query = TeamMember::active();
        if ($role !== 'all' && $role !== '') {
            $query->where('role_type', $role);
        }
        $members = $query->get();
        $roleLabels = TeamMember::ROLE_LABELS;

        return view('frontend.our_team', compact('members', 'roleLabels', 'role'));
    }

    /**
     * Public REST API: GET /api/team-members
     */
    public function apiIndex(Request $request)
    {
        try {
            $role = $request->query('role', 'all');
            $query = TeamMember::active();
            if ($role && $role !== 'all') {
                $query->where('role_type', $role);
            }

            $members = $query->get()->map(function ($m) {
                return [
                    'id'          => $m->id,
                    'name'        => $m->name,
                    'name_bn'     => $m->name_bn ?: $m->name,
                    'designation' => $m->designation,
                    'role_type'   => $m->role_type,
                    'role_label'  => $m->role_label,
                    'photo'       => $m->photo ? url($m->photo) : null,
                    'phone'       => $m->phone,
                    'email'       => $m->email,
                    'bio'         => $m->bio,
                    'order_num'   => $m->order_num,
                ];
            })->values();

            return response()->json([
                'success'     => true,
                'role_labels' => TeamMember::ROLE_LABELS,
                'members'     => $members,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'টিম মেম্বার লোড করা যায়নি: ' . $e->getMessage(),
                'members' => [],
            ], 500);
        }
    }
}
