@extends('layouts.workspace')
@section('title', 'Money lessons — Machinexas')
@section('page-title', 'Money lessons')
@section('content')
<div class="section-heading"><p style="font-size:12px;color:#566267;line-height:1.7">Short, general explanations for learning everyday money concepts. This content is educational and does not account for individual circumstances.</p></div>
<div class="feature-grid">
    @foreach ($lessons as $lesson)
        <article class="feature-card"><span class="tag">{{ $lesson->topic }} · {{ $lesson->read_minutes }} min</span><h3><a href="{{ route('learning.show', $lesson->slug) }}">{{ $lesson->title }}</a></h3><p>{{ $lesson->summary }}</p><p><a class="text-link" href="{{ route('learning.show', $lesson->slug) }}">Read lesson →</a></p></article>
    @endforeach
</div>
@endsection
