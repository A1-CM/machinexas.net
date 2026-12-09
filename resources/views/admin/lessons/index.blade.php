@extends('layouts.workspace')
@section('title', 'Manage lessons — Machinexas')
@section('page-title', 'Manage lessons')
@section('content')
<section class="panel">
    <div class="panel-header"><h2>Education content</h2><a class="button small" href="{{ route('admin.lessons.create') }}">Add a lesson</a></div>
    <div class="table-wrap"><table class="data-table"><thead><tr><th>Title</th><th>Topic</th><th>Visibility</th><th></th></tr></thead><tbody>
    @foreach ($lessons as $lesson)<tr><td>{{ $lesson->title }}</td><td>{{ $lesson->topic }}</td><td>{{ $lesson->is_published ? 'Published' : 'Draft' }}</td><td><a class="text-link" href="{{ route('admin.lessons.edit', $lesson) }}">Edit</a> <form style="display:inline" method="POST" action="{{ route('admin.lessons.destroy', $lesson) }}" onsubmit="return confirm('Delete this lesson?');">@csrf @method('DELETE')<button class="link-button" type="submit">Delete</button></form></td></tr>@endforeach
    </tbody></table></div>
</section>
@endsection
