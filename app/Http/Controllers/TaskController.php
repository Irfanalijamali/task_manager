<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Notifications\TaskAssignedNotification;

class TaskController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // 📋 Show tasks for Admin or User
    public function index()
    {
        if (Auth::user()->role == 'admin') {
            // Admin can see all tasks
            $tasks = Task::with('user')->latest()->get();
        } else {
            // User sees only their tasks
            $tasks = Task::where('user_id', Auth::id())
                ->orderBy('task_time', 'asc')
                ->get();

            // 🔄 Update status dynamically based on current time
            foreach ($tasks as $task) {
                if (now()->greaterThanOrEqualTo($task->task_time)) {
                    $task->status = 'active';
                } else {
                    $task->status = 'pending';
                }
            }
        }

        return view('tasks.index', compact('tasks'));
    }

    // ➕ Show create task form
    public function create()
    {
        $users = User::where('role', 'user')->get();
        return view('tasks.create', compact('users'));
    }

    // 💾 Store task & notify assigned user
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
            'status' => 'pending', // 🟡 default
        ]);

        // 📩 Notify user instantly
        $user = User::find($request->user_id);
        if ($user) {
            $user->notify(new TaskAssignedNotification($task));
        }

        return redirect()->route('tasks.index')->with('success', '✅ Task assigned successfully and user notified!');
    }

    // ✅ Mark task as completed
    public function complete($id)
    {
        $task = Task::findOrFail($id);
        $task->update(['status' => 'completed']);

        return redirect()->back()->with('success', '🎯 Task marked as completed!');
    }

    // 👁️ View full task details
    public function show($id)
    {
        $task = Task::with('user')->findOrFail($id);
        return view('tasks.show', compact('task'));
    }
}
