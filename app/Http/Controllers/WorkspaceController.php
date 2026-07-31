<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WorkspaceController extends Controller
{

    public function index()
    {

        $workspaces = auth()->user()->workspaces;

        return view('workspaces.index', compact('workspaces'));

    }



    public function create()
    {

        return view('workspaces.create');

    }



    public function store(Request $request)
    {

        $request->validate([

            'nombre'=>'required'

        ]);


        auth()->user()->workspaces()->create([

            'nombre'=>$request->nombre,

            'descripcion'=>$request->descripcion

        ]);


        return redirect()->route('dashboard');

    }



    public function show(string $id)
    {
        //
    }




    public function edit(string $id)
    {

        $workspace = auth()->user()
            ->workspaces()
            ->findOrFail($id);


        return view('workspaces.edit', compact('workspace'));

    }




    public function update(Request $request, string $id)
    {

        $request->validate([

            'nombre'=>'required'

        ]);


        $workspace = auth()->user()
            ->workspaces()
            ->findOrFail($id);


        $workspace->update([

            'nombre'=>$request->nombre,

            'descripcion'=>$request->descripcion

        ]);


        return redirect()->route('dashboard');

    }




    public function destroy(string $id)
    {

        $workspace = auth()->user()
            ->workspaces()
            ->findOrFail($id);


        $workspace->delete();


        return redirect()->route('dashboard');

    }


}
