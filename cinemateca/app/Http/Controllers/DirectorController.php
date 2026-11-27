<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Director;
class DirectorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $datosDirectores=Director::all();
        return view('director.index')->with('directores',$datosDirectores);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('director.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $directorNuevo=new Director();
        $directorNuevo->nombre=$request->get('nombre');
        $directorNuevo->paisorigen=$request->get('paisorigen');
        $directorNuevo->fechanacimiento=$request->get('fechanacimiento');
        $directorNuevo->save();
        return redirect('/director');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $verDirector=Director::find($id);
        return view('director.details')->with('ver',$verDirector);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $datoDirector=Director::find($id);
        return view('director.edit')->with('dato',$datoDirector);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $directorActualizar=Director::find($id);
        $directorActualizar->nombre=$request->get('nombre');
        $directorActualizar->paisorigen=$request->get('paisorigen');
        $directorActualizar->fechanacimiento=$request->get('fechanacimiento');
        $directorActualizar->save();
        return redirect('/director');
    }
    public function verEliminar(string $id)
    {
        $directorEliminar=Director::find($id);
        return view('director.eliminar')->with('eliminado',$directorEliminar);
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $eliminar=Director::find($id);
        $eliminar->delete();
        return redirect('/director');
    }
}
