<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Halaman utama setelah login: sambutan dan tugas terbaru milik user.
     * Daftar lengkap & CRUD tugas ada di halaman /tasks.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $projects = $user->projects()->withCount('tasks')->latest()->get();
        $recentTasks = $user->tasks()->with('project')->latest()->take(5)->get();
        $totalTasks = $user->tasks()->count();

        return view('dashboard', compact('user', 'projects', 'recentTasks', 'totalTasks'));
    }
}
