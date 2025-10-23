@extends('layouts.main')

@section('content')
<div class="top-bar" 
     style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">

    <div style="display: flex; align-items: center; gap: 10px;">
        <a href="{{ route('todos.create') }}" class="add-todo-btn">Add ToDo</a>

        <form action="{{ route('todos.reset') }}" method="POST" class="form-reset"
              onsubmit="return confirm('Yakin mau reset semua ToDo?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-reset">Reset</button>
        </form>
    </div>
</div>

@if(session('success'))
    <div style="background-color:#d1e7dd; color:#0f5132; padding:10px; border-radius:8px; margin-bottom:15px;">
        {{ session('success') }}
    </div>
@endif

<table class="todo-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Judul</th>
            <th>Deskripsi</th>
            <th>Status</th>
            <th class="text-center">Aktivitas</th>
        </tr>
    </thead>
    <tbody>
        @forelse($todos as $todo)
        <tr>
            <td>{{ $todo->id }}</td>
            <td>{{ $todo->title }}</td>
            <td>{{ $todo->description }}</td>
            <td>
                @if($todo->is_completed)
                    <span class="badge completed">Finish</span>
                @else
                    <span class="badge pending">On Progress</span>
                @endif
            </td>
            <td class="actions text-center">
                <a href="{{ route('todos.edit', $todo->id) }}" class="table-btn edit">Edit</a>
                <form action="{{ route('todos.destroy', $todo->id) }}" method="POST" 
                      class="inline" onsubmit="return confirm('Yakin mau hapus ToDo ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="table-btn delete">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" style="text-align:center; padding:15px;">Belum ada ToDo.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
