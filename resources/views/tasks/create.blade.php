@extends('layouts.app')

@section('title', 'Tambah Task')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-semibold mb-6">Tambah Task</h1>

    <form method="POST" action="{{ route('tasks.store') }}" class="bg-white rounded-lg shadow p-6">
        @csrf
        @include('tasks._form')
    </form>
</div>
@endsection
