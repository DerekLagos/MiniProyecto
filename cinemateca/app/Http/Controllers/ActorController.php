<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Actor;
class ActorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $datosActores=Actor::all();
        return view('actor.index')->with('actores',$datosActores);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('actor.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $actorNuevo=new Actor();
        $actorNuevo->nombre=$request->get('nombre');
        $actorNuevo->nacionalidad=$request->get('nacionalidad');
        $actorNuevo->save();
        return redirect('/actor');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $verActor=Actor::find($id);
        return view('actor.details')->with('ver',$verActor);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $datoActor=Actor::find($id);
        return view('actor.edit')->with('dato',$datoActor);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $actorActualizar=Actor::find($id);
        $actorActualizar->nombre=$request->get('nombre');
        $actorActualizar->nacionalidad=$request->get('nacionalidad');
        $actorActualizar->save();
        return redirect('/actor');
    }
    public function verEliminar(string $id)
    {
        $actorEliminar=Actor::find($id);
        return view('actor.eliminar')->with('eliminado',$actorEliminar);
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $eliminar=Actor::find($id);
        $eliminar->delete();
        return redirect('/actor');
    }
}
