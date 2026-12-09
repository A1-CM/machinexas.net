@extends('layouts.workspace')
@section('title', 'Add lesson — Machinexas')
@section('page-title', 'Add a lesson')
@section('content')
@include('admin.lessons.form', ['lesson' => null, 'action' => route('admin.lessons.store'), 'method' => 'POST'])
@endsection
