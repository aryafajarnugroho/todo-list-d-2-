@extends('layouts.app')

@section('content')
    <h1 class="mb-4">Task List</h1>

    <a href="{{ route('tasks.create') }}" class="btn btn-success mb-4">+ Add Task</a>

    <!-- Filter Form -->
    <form method="GET" action="{{ route('tasks.index') }}" class="row mb-4">
        <div class="col-md-4">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="">-- Semua --</option>
                <option value="penting" {{ request('status') == 'penting' ? 'selected' : '' }}>Penting</option>
                <option value="kurang penting" {{ request('status') == 'kurang penting' ? 'selected' : '' }}>Kurang Penting</option>
                <option value="tidak penting" {{ request('status') == 'tidak penting' ? 'selected' : '' }}>Tidak Penting</option>
            </select>
        </div>
        <div class="col-md-4">
            <label>Tanggal</label>
            <input type="date" name="date" class="form-control" value="{{ request('date') }}">
        </div>
        <div class="col-md-4 d-flex align-items-end">
            <button type="submit" class="btn btn-primary me-2">Filter</button>
            <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Reset</a>
        </div>
    </form>

    <!-- Tasks Table -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Judul</th>
                <th>Deskripsi</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Completed</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($tasks as $task)
                <tr>
                    <td>{{ $task->title }}</td>
                    <td>{{ $task->description }}</td>
                    <td>{{ $task->date ? \Carbon\Carbon::parse($task->date)->format('d/m/Y') : '-' }}</td>
                        <td>
                            <span class="badge bg-secondary">
                                {{ ucfirst($task->status) }}
                            </span>
                        </td>
                        <td>
                            <input type="checkbox" disabled {{ $task->is_completed ? 'checked' : '' }}>
                        </td>
                    <td>
                        <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-sm btn-primary">Edit</a>
                        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus task ini?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada task.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
