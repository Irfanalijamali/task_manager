@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">🗂️ Tasks</h3>
                @if(Auth::user()->role == 'admin')
                    <a href="{{ route('tasks.create') }}" class="btn btn-primary">+ Create Task</a>
                @endif
            </div>

            <div class="card-body">
                @if($tasks->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Title</th>
                                    <th>Assigned To</th>
                                    <th>Created By</th>
                                    <th>Time</th>
                                    <th>Status</th>
                                    <th width="150">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($tasks as $task)
                                    @php
                                        $assignedUser = $task->user;
                                        $admin = \App\Models\User::find($task->created_by);
                                        $taskTime = \Carbon\Carbon::parse($task->task_time);
                                        $now = \Carbon\Carbon::now();
                                        $timeReached = $now->greaterThanOrEqualTo($taskTime);
                                    @endphp
                                    <tr>
                                        <td>{{ $task->title }}</td>
                                        <td>{{ $assignedUser ? $assignedUser->name : 'N/A' }}</td>
                                        <td>{{ $admin ? $admin->name : 'Unknown' }}</td>
                                        <td>{{ $taskTime->format('d M Y, h:i A') }}</td>

                                        <td>
                                            @if($timeReached && $task->status != 'completed')
                                                <span class="badge bg-info text-dark">View Available</span>
                                            @elseif($task->status == 'completed')
                                                <span class="badge bg-success">Completed</span>
                                            @else
                                                <span class="badge bg-warning text-dark">Pending</span>
                                            @endif
                                        </td>

                                        <td>
                                            {{-- Show View Button only when time reached --}}
                                            @if($timeReached)
                                                <a href="{{ route('tasks.show', $task->id) }}" class="btn btn-sm btn-info">View</a>
                                            @endif

                                            {{-- Mark Completed --}}
                                            @if($timeReached && $task->status != 'completed')
                                                <form action="{{ route('tasks.complete', $task->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button class="btn btn-sm btn-success">Mark Done</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center">No tasks found.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
