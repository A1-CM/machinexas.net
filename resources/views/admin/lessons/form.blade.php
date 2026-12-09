<section class="panel" style="max-width:800px">
    <form method="POST" action="{{ $action }}">@csrf @if ($method !== 'POST') @method($method) @endif
        <div class="field"><label for="title">Title</label><input id="title" name="title" maxlength="160" required value="{{ old('title', $lesson?->title) }}"></div>
        <div class="field"><label for="slug">URL slug</label><input id="slug" name="slug" maxlength="180" pattern="[a-z0-9]+(-[a-z0-9]+)*" required value="{{ old('slug', $lesson?->slug) }}"></div>
        <div class="field"><label for="topic">Topic</label><input id="topic" name="topic" maxlength="80" required value="{{ old('topic', $lesson?->topic) }}"></div>
        <div class="field"><label for="summary">Summary</label><textarea id="summary" name="summary" maxlength="300" rows="3" required>{{ old('summary', $lesson?->summary) }}</textarea></div>
        <div class="field"><label for="content">Lesson text</label><textarea id="content" name="content" maxlength="20000" rows="12" required>{{ old('content', $lesson?->content) }}</textarea></div>
        <div class="field"><label for="read_minutes">Reading time in minutes</label><input id="read_minutes" name="read_minutes" type="number" min="1" max="30" required value="{{ old('read_minutes', $lesson?->read_minutes ?? 2) }}"></div>
        <div class="field"><input type="hidden" name="is_published" value="0"><label><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $lesson?->is_published ?? true))> Publish this lesson</label></div>
        <button class="button" type="submit">Save lesson</button> <a class="button secondary" href="{{ route('admin.lessons.index') }}">Cancel</a>
    </form>
</section>
