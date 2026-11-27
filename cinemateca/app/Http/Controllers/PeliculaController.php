<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelicula;
class PeliculaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $datosPeliculas=Pelicula::all();
        return view('pelicula.index')->with('peliculas',$datosPeliculas);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pelicula.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $peliculaNuevo=new Pelicula();
        $peliculaNuevo->titulo=$request->get('titulo');
        $peliculaNuevo->año=$request->get('año');
        $peliculaNuevo->nacionalidad=$request->get('nacionalidad');
        $peliculaNuevo->cinematografia=$request->get('cinematografia');
        $peliculaNuevo->idioma=$request->get('idioma');
        $peliculaNuevo->clasificacion=$request->get('clasificacion');
        $peliculaNuevo->resumen=$request->get('resumen');
        $peliculaNuevo->observacion=$request->get('observacion');
        $peliculaNuevo->codigodirector=$request->get('codigodirector');
        $peliculaNuevo->save();
        return redirect("/pelicula");

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $verPelicula=Pelicula::find($id);
        return view('pelicula.details')->with('ver',$verPelicula);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $datoPelicula=Pelicula::find($id);
        return view('pelicula.edit')->with('dato',$datoPelicula);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $peliculaActualizar=Pelicula::find($id);
        $peliculaActualizar->titulo=$request->get('titulo');
        $peliculaActualizar->año=$request->get('año');
        $peliculaActualizar->nacionalidad=$request->get('nacionalidad');
        $peliculaActualizar->cinematografia=$request->get('cinematografia');
        $peliculaActualizar->idioma=$request->get('idioma');
        $peliculaActualizar->clasificacion=$request->get('clasificacion');
        $peliculaActualizar->resumen=$request->get('resumen');
        $peliculaActualizar->observacion=$request->get('observacion');
        $peliculaActualizar->codigodirector=$request->get('codigodirector');
        $peliculaActualizar->save();
        return redirect('/pelicula');
    }
    PUBLIC function verEliminar(string $id)
    {
        $peliculaEliminar=Pelicula::find($id);
        return view('pelicula.eliminar')->with('eliminado',$peliculaEliminar);
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $eliminar=Pelicula::find($id);
        $eliminar->delete();
        return redirect('/pelicula');
    }
}
