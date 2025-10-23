@extends('layouts.main')

@section('content')
<form action="{{ route('todos.store') }}" method="POST" class="bg-white p-6 shadow rounded">
    @csrf
    <div class="mb-4">
        <label for="title" class="block mb-1 font-semibold">Judul To-Do</label>
        <input type="text" name="title" id="title" class="w-full border p-2 rounded" required>
    </div>

    <div class="mb-4">
        <label for="description" class="block mb-1 font-semibold">Deskripsi</label>
        <textarea name="description" id="description" class="w-full border p-2 rounded"></textarea>
    </div>

    <div class="mb-4">
        <label for="is_completed" class="block mb-1 font-semibold">Status</label>
        <select name="is_completed" id="is_completed" class="w-full border p-2 rounded" required>
            <option value="0" selected>On Progress</option>
            <option value="1">Finish</option>
        </select>
    </div>

    {{-- Tombol Add & Cancel --}}
    <div style="display: flex; gap: 10px; margin-top: 20px;">
        <button type="submit" class="add-todo-btn">Add</button>
        <a href="{{ route('todos.index') }}" class="add-todo-btn">Cancel</a>
    </div>
</form>
@endsection
