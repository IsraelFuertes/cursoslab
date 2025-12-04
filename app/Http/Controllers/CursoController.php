<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CursoController extends Controller
{
    public function index()
    {
        $cursos = \App\Models\Curso::all();
        return view('cursos.index', compact('cursos'));
    }
    
    public function create()
    {
        return view('cursos.create');
    }

    public function store(Request $request)
    {
        $curso = new \App\Models\Curso();
        $curso->nombre = $request->nombre;
        $curso->descripcion = $request->descripcion;
        $curso->save();

        return redirect('/cursos');
    }

    public function edit($id)
    {
        $curso = \App\Models\Curso::find($id);
        return view('cursos.edit', compact('curso'));
    }

    public function update(Request $request, $id)
    {
        $curso = \App\Models\Curso::find($id);
        $curso->nombre = $request->nombre;
        $curso->descripcion = $request->descripcion;
        $curso->save();

        return redirect('/cursos');
    }

    public function destroy($id)
    {
        $curso = \App\Models\Curso::find($id);
        $curso->delete();

        return redirect('/cursos');
    }
}
