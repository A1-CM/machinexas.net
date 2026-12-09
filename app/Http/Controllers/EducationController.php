<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EducationController extends Controller
{
    public function index(): View
    {
        return view('learning.index', [
            'lessons' => Lesson::query()->where('is_published', true)->orderBy('topic')->orderBy('title')->get(),
        ]);
    }

    public function show(string $slug): View
    {
        return view('learning.show', [
            'lesson' => Lesson::query()->where('is_published', true)->where('slug', $slug)->firstOrFail(),
        ]);
    }

    public function adminIndex(): View
    {
        $this->authorize('manage-content');

        return view('admin.lessons.index', ['lessons' => Lesson::query()->orderBy('title')->get()]);
    }

    public function create(): View
    {
        $this->authorize('manage-content');

        return view('admin.lessons.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('manage-content');
        $validated = $request->validate($this->rules());
        $validated['created_by'] = $request->user()->id;
        $lesson = Lesson::query()->create($validated);
        $request->user()->activities()->create([
            'event' => 'lesson.created',
            'subject_type' => Lesson::class,
            'subject_id' => $lesson->id,
            'details' => ['slug' => $lesson->slug],
        ]);

        return redirect()->route('admin.lessons.index')->with('status', 'Lesson created.');
    }

    public function edit(Lesson $lesson): View
    {
        $this->authorize('manage-content');

        return view('admin.lessons.edit', ['lesson' => $lesson]);
    }

    public function update(Request $request, Lesson $lesson): RedirectResponse
    {
        $this->authorize('manage-content');
        $validated = $request->validate($this->rules($lesson));
        $lesson->update($validated);
        $request->user()->activities()->create([
            'event' => 'lesson.updated',
            'subject_type' => Lesson::class,
            'subject_id' => $lesson->id,
            'details' => ['slug' => $lesson->slug, 'published' => $lesson->is_published],
        ]);

        return redirect()->route('admin.lessons.index')->with('status', 'Lesson updated.');
    }

    public function destroy(Request $request, Lesson $lesson): RedirectResponse
    {
        $this->authorize('manage-content');
        $lessonId = $lesson->id;
        $slug = $lesson->slug;
        DB::transaction(function () use ($request, $lesson, $lessonId, $slug): void {
            $request->user()->activities()->create([
                'event' => 'lesson.deleted',
                'subject_type' => Lesson::class,
                'subject_id' => $lessonId,
                'details' => ['slug' => $slug],
            ]);
            $lesson->delete();
        });

        return redirect()->route('admin.lessons.index')->with('status', 'Lesson deleted.');
    }

    private function rules(?Lesson $lesson = null): array
    {
        return [
            'slug' => ['required', 'string', 'max:180', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('lessons', 'slug')->ignore($lesson)],
            'title' => ['required', 'string', 'max:160'],
            'topic' => ['required', 'string', 'max:80'],
            'summary' => ['required', 'string', 'max:300'],
            'content' => ['required', 'string', 'max:20000'],
            'read_minutes' => ['required', 'integer', 'min:1', 'max:30'],
            'is_published' => ['required', 'boolean'],
        ];
    }
}
