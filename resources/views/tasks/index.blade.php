@extends('layouts.app')

@section('title', 'Tugas Saya')

@section('content')
@php
    $priorityColor = [
        'low' => 'bg-blue-100 text-blue-700',
        'medium' => 'bg-yellow-100 text-yellow-800',
        'high' => 'bg-red-100 text-red-700',
    ];
    $tasksByStatus = $tasks->groupBy('status');
@endphp

<div class="max-w-6xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-semibold">Tugas Saya</h1>
            <p class="text-sm text-gray-500">{{ $tasks->count() }} tugas</p>
        </div>
        <a href="{{ route('tasks.create') }}"
            class="px-4 py-2 rounded-md bg-blue-600 text-white text-sm font-medium hover:bg-blue-700">
            + Tambah Tugas
        </a>
    </div>

    @if ($tasks->isEmpty())
        <div class="bg-white rounded-lg shadow p-10 text-center">
            <p class="text-gray-600 mb-4">Belum ada tugas. Mulai dengan membuat tugas pertama Anda.</p>
            <a href="{{ route('tasks.create') }}" class="text-blue-600 hover:underline">+ Tambah Tugas</a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach (\App\Models\Task::STATUSES as $status => $label)
                @php $column = $tasksByStatus->get($status, collect()); @endphp

                <section class="bg-gray-50 rounded-lg border border-gray-200 p-3">
                    <h2 class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wide text-gray-600 mb-3">
                        {{ $label }}
                        <span class="rounded-full bg-gray-200 px-2 py-0.5 text-gray-700">{{ $column->count() }}</span>
                    </h2>

                    <div class="space-y-3">
                        @forelse ($column as $task)
                            <article class="bg-white rounded-lg shadow-sm border border-gray-100 p-3">
                                <span class="inline-block rounded px-2 py-0.5 text-xs {{ $priorityColor[$task->priority] ?? 'bg-gray-100 text-gray-700' }}">
                                    {{ \App\Models\Task::PRIORITIES[$task->priority] ?? $task->priority }}
                                </span>

                                <h3 class="font-medium mt-2">{{ $task->title }}</h3>

                                @if ($task->description)
                                    <p class="text-sm text-gray-600 mt-1">{{ \Illuminate\Support\Str::limit($task->description, 100) }}</p>
                                @endif

                                <div class="flex flex-wrap gap-x-3 gap-y-1 text-xs text-gray-500 mt-2">
                                    @if ($task->due_date)
                                        <span>Tenggat {{ $task->due_date->format('d M Y') }}</span>
                                    @endif
                                    @if ($task->project)
                                        <span>{{ $task->project->name }}</span>
                                    @endif
                                </div>

                                <div class="flex items-center gap-3 text-sm mt-3 pt-2 border-t border-gray-100">
                                    <a href="{{ route('tasks.edit', $task) }}" class="text-blue-600 hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('tasks.destroy', $task) }}"
                                        onsubmit="return confirm('Apakah kamu yakin ingin menghapus tugas ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                    </form>
                                </div>
                            </article>
                        @empty
                            <p class="text-sm text-gray-400 px-1">Tidak ada tugas.</p>
                        @endforelse
                    </div>
                </section>
            @endforeach
        </div>
    @endif
</div>
@endsection
