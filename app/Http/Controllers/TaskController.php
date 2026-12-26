<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    /**
     * Daftar tugas milik user yang sedang login, dikelompokkan per status.
     */
    public function index(Request $request): View
    {
        $tasks = $request->user()->tasks()
            ->with('project')
            ->latest()
            ->get();

        return view('tasks.index', compact('tasks'));
    }

    public function create(Request $request): View
    {
        return view('tasks.create', [
            'task' => new Task(['status' => 'todo', 'priority' => 'medium']),
            'projects' => $request->user()->projects()->orderBy('name')->get(),
        ]);
    }

    public function store(TaskRequest $request): RedirectResponse
    {
        $request->user()->tasks()->create($request->validated());

        return redirect()->route('tasks.index')
            ->with('success', 'Tugas berhasil ditambahkan.');
    }

    public function edit(Request $request, Task $task): View
    {
        $this->ensureOwner($request, $task);

        return view('tasks.edit', [
            'task' => $task,
            'projects' => $request->user()->projects()->orderBy('name')->get(),
        ]);
    }

    public function update(TaskRequest $request, Task $task): RedirectResponse
    {
        $this->ensureOwner($request, $task);

        $task->update($request->validated());

        return redirect()->route('tasks.index')
            ->with('success', 'Tugas berhasil diperbarui.');
    }

    public function destroy(Request $request, Task $task): RedirectResponse
    {
        $this->ensureOwner($request, $task);

        $task->delete();

        return redirect()->route('tasks.index')
            ->with('success', 'Tugas berhasil dihapus.');
    }

    /**
     * Authorization: user hanya boleh mengelola tugas miliknya sendiri.
     * Menyembunyikan tombol Edit/Hapus bukan keamanan, jadi dicek di server.
     */
    private function ensureOwner(Request $request, Task $task): void
    {
        abort_if($task->user_id !== $request->user()->id, 403);
    }
}
