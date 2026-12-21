<?php

namespace App\Http\Controllers\Admin\Team;

use App\Http\Controllers\Controller;
use App\Models\Admin\Team\TeamDepartment;
use App\Models\Admin\Team\TeamMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TeamDepartmentController extends Controller
{
    public function index()
    {
        return redirect()->route('team-members.index', ['tab' => 'departments']);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:team_departments,name',
            'subtitle' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:1',
            'status' => 'nullable|in:active,inactive',
        ]);

        $department = DB::transaction(function () use ($validated) {
            $maxOrder = (int) TeamDepartment::count();
            $requestedOrder = isset($validated['sort_order']) && $validated['sort_order'] > 0
                ? (int) $validated['sort_order']
                : ($maxOrder + 1);
            $targetOrder = min($requestedOrder, $maxOrder + 1);

            TeamDepartment::where('sort_order', '>=', $targetOrder)->increment('sort_order');

            $dept = TeamDepartment::create([
                'name' => trim($validated['name']),
                'subtitle' => trim($validated['subtitle'] ?? '') ?: 'OUR TEAM MEMBERS',
                'slug' => Str::slug($validated['name']),
                'sort_order' => $targetOrder,
                'status' => $validated['status'] ?? 'active',
            ]);

            $this->resequenceDepartments($dept->id);

            return $dept->fresh();
        });

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Department created successfully.',
                'department' => $department,
            ], 201);
        }

        return redirect()
            ->route('team-members.index', ['tab' => 'departments'])
            ->with('message', 'Department "'.$department->name.'" added at order #'.$department->sort_order.'.');
    }

    public function update(Request $request, TeamDepartment $teamDepartment)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('team_departments', 'name')->ignore($teamDepartment->id),
            ],
            'subtitle' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:1',
            'status' => 'nullable|in:active,inactive',
        ]);

        $oldName = $teamDepartment->name;
        $newName = trim($validated['name']);
        $oldOrder = (int) $teamDepartment->sort_order;
        $maxOrder = (int) TeamDepartment::count();
        $targetOrder = isset($validated['sort_order']) && $validated['sort_order'] > 0
            ? min((int) $validated['sort_order'], $maxOrder)
            : $oldOrder;

        DB::transaction(function () use ($teamDepartment, $validated, $oldName, $newName, $oldOrder, $targetOrder) {
            if ($targetOrder !== $oldOrder) {
                if ($targetOrder < $oldOrder) {
                    TeamDepartment::where('id', '!=', $teamDepartment->id)
                        ->whereBetween('sort_order', [$targetOrder, $oldOrder - 1])
                        ->increment('sort_order');
                } else {
                    TeamDepartment::where('id', '!=', $teamDepartment->id)
                        ->whereBetween('sort_order', [$oldOrder + 1, $targetOrder])
                        ->decrement('sort_order');
                }
            }

            $teamDepartment->update([
                'name' => $newName,
                'subtitle' => trim($validated['subtitle'] ?? '') ?: 'OUR TEAM MEMBERS',
                'slug' => Str::slug($newName),
                'sort_order' => $targetOrder,
                'status' => $validated['status'] ?? $teamDepartment->status,
            ]);

            if ($oldName !== $newName) {
                TeamMember::where('department', $oldName)->update(['department' => $newName]);
            }

            $this->resequenceDepartments($teamDepartment->id);
        });

        return redirect()
            ->route('team-members.index', ['tab' => 'departments'])
            ->with('message', 'Department "'.$newName.'" updated successfully.');
    }

    public function toggleStatus(TeamDepartment $teamDepartment)
    {
        $newStatus = $teamDepartment->status === 'active' ? 'inactive' : 'active';
        $teamDepartment->update(['status' => $newStatus]);

        return redirect()
            ->route('team-members.index', ['tab' => 'departments'])
            ->with('message', 'Department "'.$teamDepartment->name.'" marked as '.ucfirst($newStatus).'.');
    }

    public function destroy(TeamDepartment $teamDepartment)
    {
        $memberCount = $teamDepartment->members()->count();
        if ($memberCount > 0) {
            return redirect()
                ->route('team-members.index', ['tab' => 'departments'])
                ->with('error', 'Cannot delete "'.$teamDepartment->name.'" because it still has '.$memberCount.' team member(s). Please reassign or delete them first.');
        }

        $name = $teamDepartment->name;
        DB::transaction(function () use ($teamDepartment) {
            $teamDepartment->delete();
            $this->resequenceDepartments();
        });

        return redirect()
            ->route('team-members.index', ['tab' => 'departments'])
            ->with('message', 'Department "'.$name.'" deleted successfully.');
    }

    /**
     * Keep sort_order strictly unique and sequential (1, 2, 3, ...).
     * When two records temporarily tie, the prioritized ID comes first.
     */
    private function resequenceDepartments(?int $priorityId = null): void
    {
        $departments = TeamDepartment::query()
            ->orderBy('sort_order')
            ->when($priorityId !== null, function ($q) use ($priorityId) {
                $q->orderByRaw('CASE WHEN id = ? THEN 0 ELSE 1 END', [$priorityId]);
            })
            ->orderBy('id')
            ->get();

        foreach ($departments as $index => $dept) {
            $desiredOrder = $index + 1;
            if ((int) $dept->sort_order !== $desiredOrder) {
                $dept->update(['sort_order' => $desiredOrder]);
            }
        }
    }
}
