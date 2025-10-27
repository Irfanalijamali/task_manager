@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">{{ $task->title }}</h4>
        </div>

        <div class="card-body">
            <p><strong>🧑‍💼 Assigned To:</strong> {{ $task->user->name ?? 'N/A' }}</p>
            <p><strong>👨‍💻 Created By:</strong> {{ \App\Models\User::find($task->created_by)->name ?? 'Unknown' }}</p>
            <p><strong>🕒 Task Time:</strong> {{ \Carbon\Carbon::parse($task->task_time)->format('d M Y, h:i A') }}</p>

            <hr>

            <p><strong>📝 Description:</strong></p>
            <p class="text-muted">{{ $task->description ?? 'No description provided.' }}</p>

            <hr>

            <p><strong>📊 Status:</strong>
                @if($task->status == 'completed')
                    <span class="badge bg-success">Completed</span>
                @else
                    <span class="badge bg-warning text-dark">Pending</span>
                @endif
            </p>

            <div class="mt-3">
                <a href="{{ route('tasks.index') }}" class="btn btn-secondary">⬅ Back to Tasks</a>

                @if($task->status != 'completed')
                    <form action="{{ route('tasks.complete', $task->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button class="btn btn-success">✅ Mark as Completed</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
