<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        return view('admin.overview', [
            'userCount' => User::query()->count(),
            'administratorCount' => User::query()->where('is_admin', true)->count(),
            'publishedLessons' => Lesson::query()->where('is_published', true)->count(),
            'draftLessons' => Lesson::query()->where('is_published', false)->count(),
        ]);
    }

    public function users(): View
    {
        return view('admin.users.index', ['users' => User::query()->orderBy('name')->paginate(25)]);
    }

    public function updateRole(Request $request, int $userId): RedirectResponse
    {
        $validated = $request->validate(['is_admin' => ['required', 'boolean']]);
        $makeAdmin = (bool) $validated['is_admin'];

        if (! $makeAdmin && (int) $request->user()->id === $userId) {
            return back()->withErrors(['is_admin' => 'You cannot remove your own content administrator access.']);
        }

        DB::transaction(function () use ($request, $userId, $makeAdmin): void {
            $target = User::query()->lockForUpdate()->findOrFail($userId);

            if ($target->is_admin === $makeAdmin) {
                return;
            }

            $target->forceFill(['is_admin' => $makeAdmin])->save();
            $request->user()->activities()->create([
                'event' => 'admin.user_role_changed',
                'subject_type' => User::class,
                'subject_id' => $target->id,
                'details' => ['is_admin' => $makeAdmin],
            ]);
        });

        return back()->with('status', 'Account role updated.');
    }
}
