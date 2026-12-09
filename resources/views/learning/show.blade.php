@extends('layouts.workspace')
@section('title', $lesson->title.' — Machinexas')
@section('page-title', $lesson->title)
@section('content')
<article class="panel" style="max-width:800px">
    <span class="tag">{{ $lesson->topic }} · {{ $lesson->read_minutes }} min</span>
    <p style="font-size:14px;color:#566267;line-height:1.7">{{ $lesson->summary }}</p>
    <div style="font-size:13px;line-height:1.9;white-space:pre-line">{{ $lesson->content }}</div>
    <p class="disclaimer">This lesson is general education. It is not financial, investment, tax, or legal advice.</p>
    <a class="button secondary small" href="{{ route('learning.index') }}">Back to all lessons</a>
</article>
@endsection
