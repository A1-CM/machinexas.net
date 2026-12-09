@extends('layouts.workspace')
@section('title', 'Edit lesson — Machinexas')
@section('page-title', 'Edit lesson')
@section('content')
@include('admin.lessons.form', ['lesson' => $lesson, 'action' => route('admin.lessons.update', $lesson), 'method' => 'PUT'])
@endsection
