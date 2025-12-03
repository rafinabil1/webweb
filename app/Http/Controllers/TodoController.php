<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    return Todo::paginate(5);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required',
        'priority' => 'required',
        'status' => 'required',
        'category' => 'required',
    ]);

    $todo = Todo::create($data);
    return response()->json($todo, 201);
}


    /**
     * Display the specified resource.
     */
    public function show(Todo $todo)
    {
        return $todo;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Todo $todo)
{
    $todo->update($request->all());
    return $todo;
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Todo $todo)
{
    $todo->delete();
    return response()->json(['message' => 'deleted']);
}

}
