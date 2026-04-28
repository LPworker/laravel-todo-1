<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Todo;

class TodoController extends Controller
{
    // C：Create（作成）
    public function store(Request $request)
    {
        Todo::create([
            'title' => $request->title
        ]);

        return redirect()->route('todos.index');
    }

    // R：Read（一覧取得）
    public function index()
    {
        $todos = Todo::all();
        return view('todos.index', compact('todos'));
    }

    // U：Update（更新）
    public function update(Request $request, $id)
    {
        $todo = Todo::find($id);

        $todo->update([
            'title' => $request->title
        ]);

        return redirect()->route('todos.index');
    }

    // D：Delete（削除）
    public function destroy($id)
    {
        Todo::destroy($id);
        return redirect()->route('todos.index');
    }
}
