<?php

namespace App\Http\Controllers\Admin\Team;

use App\Http\Controllers\Controller;
use App\Models\Admin\Team\TeamDepartment;
use App\Models\Admin\Team\TeamMember;
use Illuminate\Http\Request;

class TeamMemberController extends Controller
{
    public function index(Request $request)
    {
        $query = TeamMember::query();

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('designation', 'like', "%{$search}%")
                    ->orWhere('department', 'like', "%{$search}%");
            });
        }

        if ($request->filled('department')) {
            $query->where('department', $request->department);
        }

        if ($request->filled('status') && in_array($request->status, ['active', 'inactive'], true)) {
            $query->where('status', $request->status);
        }

        $departments = TeamDepartment::withCount('members')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
        $departmentOrder = $departments->pluck('name')->flip();
        $teamMembers = $query->orderBy('sort_order')->latest()->get()
            ->sortBy(fn (TeamMember $member) => $departmentOrder[$member->department] ?? PHP_INT_MAX);

        $allMembers = TeamMember::query();
        $stats = [
            'total_members' => (clone $allMembers)->count(),
            'active_members' => (clone $allMembers)->where('status', 'active')->count(),
            'inactive_members' => (clone $allMembers)->where('status', 'inactive')->count(),
            'total_departments' => $departments->count(),
        ];

        return view('admin.team.index', [
            'team_members' => $teamMembers,
            'departments' => $departments,
            'stats' => $stats,
            'activeTab' => $request->query('tab', 'members'),
        ]);
    }

    public function create()
    {
        return view('admin.team.create', [
            'departments' => TeamDepartment::orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'sort_order' => 'nullable|integer|min:0',
            'status' => 'nullable|in:active,inactive',
            'bio' => 'nullable|string',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time().'_'.uniqid().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('company/images/section/team'), $imageName);
            $imagePath = 'company/images/section/team/'.$imageName;
        }

        TeamMember::create([
            'name' => trim($validated['name']),
            'designation' => trim($validated['designation']),
            'department' => trim($validated['department']),
            'image' => $imagePath,
            'bio' => $validated['bio'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'status' => $validated['status'] ?? 'active',
        ]);

        return redirect()->route('team-members.index')->with('message', 'Team member added successfully.');
    }

    public function edit(TeamMember $teamMember)
    {
        return view('admin.team.edit', [
            'member' => $teamMember,
            'departments' => TeamDepartment::orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, TeamMember $teamMember)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'sort_order' => 'nullable|integer|min:0',
            'status' => 'nullable|in:active,inactive',
            'bio' => 'nullable|string',
        ]);

        $imagePath = $teamMember->image;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time().'_'.uniqid().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('company/images/section/team'), $imageName);
            $imagePath = 'company/images/section/team/'.$imageName;
        }

        $teamMember->update([
            'name' => trim($validated['name']),
            'designation' => trim($validated['designation']),
            'department' => trim($validated['department']),
            'image' => $imagePath,
            'bio' => $validated['bio'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'status' => $validated['status'] ?? 'active',
        ]);

        return redirect()->route('team-members.index')->with('message', 'Team member updated successfully.');
    }

    public function toggleStatus(TeamMember $teamMember)
    {
        $newStatus = $teamMember->status === 'active' ? 'inactive' : 'active';
        $teamMember->update(['status' => $newStatus]);

        return redirect()->back()->with('message', 'Team member "'.$teamMember->name.'" marked as '.ucfirst($newStatus).'.');
    }

    public function destroy(string $teamMember)
    {
        // Implicit binding would return a 404 for an already deleted member.
        if (! ctype_digit($teamMember) || ! TeamMember::destroy($teamMember)) {
            return redirect()->route('team-members.index')
                ->with('error', 'Team member not found. They may have already been deleted.');
        }

        return redirect()->route('team-members.index')->with('message', 'Team member deleted successfully.');
    }
}
