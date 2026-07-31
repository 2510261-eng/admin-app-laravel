<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tasks = auth()->user()->tasks;

        return view('tasks.index', compact('tasks'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        $workspaces = auth()->user()->workspaces;

        return view('tasks.create', compact('workspaces'));

    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([

            'titulo' => 'required',

        ]);


        Task::create([

            'workspace_id' => $request->workspace_id,

            'titulo' => $request->titulo,

            'descripcion' => $request->descripcion,

            'estado' => $request->estado ?? 'pendiente',

            'fecha_limite' => $request->fecha_limite,

        ]);


        return redirect()->route('dashboard');

    }



    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {

        $task = Task::findOrFail($id);


        $workspaces = auth()->user()->workspaces;


        return view('tasks.edit', compact('task','workspaces'));

    }



    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $request->validate([

            'titulo' => 'required',

        ]);


        $task = Task::findOrFail($id);


        $task->update([

            'workspace_id' => $request->workspace_id,

            'titulo' => $request->titulo,

            'descripcion' => $request->descripcion,

            'estado' => $request->estado,

            'fecha_limite' => $request->fecha_limite,

        ]);


        return redirect()->route('dashboard');

    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {

        $task = Task::findOrFail($id);


        $task->delete();


        return redirect()->route('dashboard');

    }

}
