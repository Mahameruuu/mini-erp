@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-8 space-y-8">
    <h1 class="text-2xl font-semibold">Halo, {{ $user->name }}</h1>

    <section>
        <h2 class="text-lg font-medium mb-3">Project ({{ $projects->count() }})</h2>
        <div class="bg-white rounded-lg shadow divide-y">
            @forelse ($projects as $project)
                <div class="p-4">
                    <div class="font-medium">{{ $project->name }}</div>
                    <div class="text-sm text-gray-500">{{ $project->description }}</div>
                    <div class="text-xs text-gray-400 mt-1">{{ $project->tasks_count }} task</div>
                </div>
            @empty
                <div class="p-4 text-gray-500">Belum ada project.</div>
            @endforelse
        </div>
    </section>

    <section>
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-lg font-medium">Task ({{ $tasks->count() }})</h2>
            <a href="{{ route('tasks.create') }}"
                class="px-3 py-2 rounded-md bg-blue-600 text-white text-sm font-medium hover:bg-blue-700">
                + Tambah Task
            </a>
        </div>
        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-left text-gray-600">
                    <tr>
                        <th class="p-3">Judul</th>
                        <th class="p-3">Project</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Prioritas</th>
                        <th class="p-3">Deadline</th>
                        <th class="p-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($tasks as $task)
                        @php
                            $statusColor = [
                                'todo' => 'bg-gray-100 text-gray-700',
                                'in_progress' => 'bg-blue-100 text-blue-700',
                                'done' => 'bg-green-100 text-green-700',
                            ][$task->status] ?? 'bg-gray-100 text-gray-700';
                            $priorityColor = [
                                'low' => 'text-gray-500',
                                'medium' => 'text-yellow-600',
                                'high' => 'text-red-600 font-medium',
                            ][$task->priority] ?? 'text-gray-500';
                        @endphp
                        <tr>
                            <td class="p-3">
                                <div class="font-medium">{{ $task->title }}</div>
                                @if ($task->description)
                                    <div class="text-xs text-gray-500">{{ \Illuminate\Support\Str::limit($task->description, 60) }}</div>
                                @endif
                            </td>
                            <td class="p-3">{{ $task->project?->name ?? '-' }}</td>
                            <td class="p-3">
                                <span class="px-2 py-0.5 rounded-full text-xs {{ $statusColor }}">
                                    {{ \App\Models\Task::STATUSES[$task->status] ?? $task->status }}
                                </span>
                            </td>
                            <td class="p-3 {{ $priorityColor }}">
                                {{ \App\Models\Task::PRIORITIES[$task->priority] ?? $task->priority }}
                            </td>
                            <td class="p-3">{{ $task->due_date?->format('d M Y') ?? '-' }}</td>
                            <td class="p-3">
                                <div class="flex items-center justify-end gap-3">
                                    <a href="{{ route('tasks.edit', $task) }}" class="text-blue-600 hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('tasks.destroy', $task) }}"
                                        onsubmit="return confirm('Yakin ingin menghapus task ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-3 text-gray-500">Belum ada task.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
