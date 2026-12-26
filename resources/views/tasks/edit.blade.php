@extends('layouts.app')

@section('title', 'Edit Task')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-semibold mb-6">Edit Task</h1>

    <form method="POST" action="{{ route('tasks.update', $task) }}" class="bg-white rounded-lg shadow p-6">
        @csrf
        @method('PUT')
        @include('tasks._form')
    </form>
</div>
@endsection
