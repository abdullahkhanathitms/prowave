<?php

namespace App\Http\Controllers;

use App\Models\TeamMember;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeamController extends Controller
{
    public function index(Request $request): View
    {
        $members = TeamMember::query()
            ->published()
            ->ordered()
            ->get();

        $departments = $members
            ->pluck('department')
            ->filter()
            ->unique()
            ->values();

        $activeDepartment = trim((string) $request->query('department', ''));

        if ($activeDepartment !== '') {
            $filteredMembers = $members->filter(
                fn (TeamMember $member): bool => strcasecmp((string) $member->department, $activeDepartment) === 0
            )->values();
        } else {
            $filteredMembers = $members;
        }

        return view('team.index', [
            'members' => $filteredMembers,
            'allMembersCount' => $members->count(),
            'departments' => $departments,
            'activeDepartment' => $activeDepartment,
        ]);
    }
}
