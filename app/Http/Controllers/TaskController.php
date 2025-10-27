<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Notifications\TaskAssignedNotification; // <-- added

class TaskController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Show tasks for Admin or User
    public function index()
    {
        if (Auth::user()->role == 'admin') {
            $tasks = Task::with('user')->latest()->get();
        } else {
            $tasks = Task::where('user_id', Auth::id())->latest()->get();
        }

        return view('tasks.index', compact('tasks'));
    }

    // Show create task form
    public function create()
    {
        $users = User::where('role', 'user')->get();
        return view('tasks.create', compact('users'));
    }

    // Save task and notify user
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'task_time' => 'required|date',
        ]);

        $task = Task::create([
            'user_id' => $request->user_id,
            'title' => $request->title,
            'description' => $request->description,
            'task_time' => $request->task_time,
            'created_by' => Auth::id(),
        ]);

        // Send notification instantly to the user
        $user = User::find($request->user_id);
        $user->notify(new TaskAssignedNotification($task));

        return redirect()->route('tasks.index')->with('success', 'Task assigned successfully and user notified!');
    }
}
