<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reparto;

class RepartoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $datosRepartos=Reparto::all();
        return view('reparto.index')->with('repartos',$datosRepartos);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('reparto.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $repartoNuevo=new Reparto();
        $repartoNuevo->nombrepersonaje=$request->get('nombrepersonaje');
        $repartoNuevo->codigopelicula=$request->get('codigopelicula');
        $repartoNuevo->codigoactor=$request->get('codigoactor');
        $repartoNuevo->save();
        return redirect('/reparto');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $verReparto=Reparto::find($id);
        return view('reparto.details')->with('ver',$verReparto);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $datoReparto=Reparto::find($id);
        return view('reparto.edit')->with('dato',$datoReparto);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $repartoActualizar=Reparto::find($id);
        $repartoActualizar->nombrepersonaje=$request->get('nombrepersonaje');
        $repartoActualizar->codigopelicula=$request->get('codigopelicula');
        $repartoActualizar->codigoactor=$request->get('codigoactor');
        $repartoActualizar->save();
        return redirect('/reparto');
    }
    public function verEliminar(string $id)
    {
        $repartoEliminar=Reparto::find($id);
        return view('reparto.eliminar')->with('eliminado',$repartoEliminar);
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $eliminar=Reparto::find($id);
        $eliminar->delete();
        return redirect('/reparto');
    }
}
