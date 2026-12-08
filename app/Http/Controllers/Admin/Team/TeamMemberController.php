<?php

namespace App\Http\Controllers\Admin\Team;

use App\Http\Controllers\Controller;
use App\Models\Admin\Team\TeamMember;
use Illuminate\Http\Request;

class TeamMemberController extends Controller
{
    public function index()
    {
        return view('admin.team.index', [
            'team_members' => TeamMember::orderBy('sort_order')->latest()->get(),
        ]);
    }

    public function create()
    {
        return view('admin.team.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('company/images/section/team'), $imageName);
            $imagePath = 'company/images/section/team/' . $imageName;
        }

        TeamMember::create([
            'name' => $request->name,
            'designation' => $request->designation,
            'department' => $request->department,
            'image' => $imagePath,
            'bio' => $request->bio,
            'sort_order' => $request->sort_order ?? 0,
            'status' => $request->status ?? 'active',
        ]);

        return redirect()->route('team-members.index')->with('message', 'Team member added successfully.');
    }

    public function edit(TeamMember $teamMember)
    {
        return view('admin.team.edit', [
            'member' => $teamMember,
        ]);
    }

    public function update(Request $request, TeamMember $teamMember)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $imagePath = $teamMember->image;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('company/images/section/team'), $imageName);
            $imagePath = 'company/images/section/team/' . $imageName;
        }

        $teamMember->update([
            'name' => $request->name,
            'designation' => $request->designation,
            'department' => $request->department,
            'image' => $imagePath,
            'bio' => $request->bio,
            'sort_order' => $request->sort_order ?? 0,
            'status' => $request->status ?? 'active',
        ]);

        return redirect()->route('team-members.index')->with('message', 'Team member updated successfully.');
    }

    public function destroy(TeamMember $teamMember)
    {
        $teamMember->delete();
        return redirect()->route('team-members.index')->with('message', 'Team member deleted successfully.');
    }
}
