<?php

namespace App\Http\Controllers;

use App\Models\Personas;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PersonaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $personas = Personas::all();

        return response()->json($personas, Response::HTTP_OK);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $existencia = Personas::where("documento", $request->input("documento"))->first();
        if ($existencia){
            return response()->json(["error"=>"Esto ya existe en el aplicativo"], Response::HTTP_CONFLICT);
        }
        $personas = Personas::create([
            'nombre' => htmlspecialchars($request->input("nombre")),
            "documento" => htmlspecialchars($request->input("documento"))
        ]);

        return response()->json($personas, Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $personas = Personas::find($id);
        if (!$personas) {
            return response()->json(["error"=>"No encontrado"], Response::HTTP_NOT_FOUND);
        }
        return response()->json($personas, Response::HTTP_OK);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $existencia = Personas::where("documento", $request->input("documento"))->where("id", "!=", $id)->first();
        if ($existencia){
            return response()->json(["error"=>"Esto ya existe en el aplicativo"], Response::HTTP_CONFLICT);
        }
        $personas = Personas::find($id);
        if ($personas) {
            $personas-> nombre = $request->input("nombre");
            $personas-> documento = $request->input("documento");
            $personas->save();
            return response()->json(["OKEY"=>"Actualizado con exito"], Response::HTTP_OK);
           
            }
        return response()->json(["error"=>"No encontrado"], Response::HTTP_NOT_FOUND);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $personas = Personas::find($id);
        if (!$personas) {
            return response()->json(["error"=>"No encontrado"], Response::HTTP_NOT_FOUND);
        }
        $personas->delete();
    }
}
