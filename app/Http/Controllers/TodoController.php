<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Todo;
use Illuminate\Support\Facades\DB;

class TodoController extends Controller
{
    /**
     * Reset semua ToDo dan ID-nya dimulai lagi dari 1
     */
    public function reset()
    {
        DB::table('todos')->truncate();

        return redirect()->route('todos.index')->with('success', 'Semua ToDo berhasil direset!');
    }

    /**
     * Tampilkan semua ToDo
     */
    public function index()
    {
        $todos = Todo::all();
        return view('todos.index', compact('todos'));
    }

    /**
     * Form untuk menambah ToDo baru
     */
    public function create()
    {
        return view('todos.create');
    }

    /**
     * Simpan data ToDo baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_completed' => 'required|boolean',
        ]);

        $todo = new Todo();
        $todo->title = $validated['title'];
        $todo->description = $validated['description'] ?? null;
        $todo->is_completed = $validated['is_completed'];
        $todo->completed_at = $validated['is_completed'] ? now() : null;
        $todo->save();

        return redirect()->route('todos.index')->with('success', 'ToDo berhasil ditambahkan!');
    }

    /**
     * Form edit ToDo
     */
    public function edit(Todo $todo)
    {
        return view('todos.edit', compact('todo'));
    }

    /**
     * Update ToDo
     */
    public function update(Request $request, Todo $todo)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_completed' => 'required|boolean',
        ]);

        $todo->title = $validated['title'];
        $todo->description = $validated['description'] ?? null;
        $todo->is_completed = $validated['is_completed'];
        $todo->completed_at = $validated['is_completed'] ? now() : null;
        $todo->save();

        return redirect()->route('todos.index')->with('success', 'ToDo berhasil diperbarui!');
    }

    /**
     * Hapus ToDo
     */
    public function destroy(Todo $todo)
    {
        $todo->delete();
        return redirect()->route('todos.index')->with('success', 'ToDo berhasil dihapus!');
    }
}
