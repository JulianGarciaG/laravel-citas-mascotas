<?php

namespace App\Http\Controllers;

use App\Models\Mascota;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class MascotaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mascotas = Mascota::all();

        return response()->json($mascotas, Response::HTTP_OK);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $existencia = Mascota::where("nombre", $request->input("nombre"))->first();
        if ($existencia){
            return response()->json(["error"=>"Este nombre de mascotas ya existe en el aplicativo"], Response::HTTP_CONFLICT);
        }
        $mascotas = Mascota::create([
            'nombre' => htmlspecialchars($request->input("nombre")),
            'raza' => htmlspecialchars($request->input("raza"))
        ]);

        return response()->json($mascotas, Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $mascotas = Mascota::find($id);
        if (!$mascotas) {
            return response()->json(["error"=>"No encontrado"], Response::HTTP_NOT_FOUND);
        }
        return response()->json($mascotas, Response::HTTP_OK);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $existencia = Mascota::where("nombre", $request->input("nombre"))->where("id", "!=", $id)->first();
        if ($existencia){
            return response()->json(["error"=>"Este nombre ya existe en el aplicativo"], Response::HTTP_CONFLICT);
        }
        $mascotas = Mascota::find($id);
        if ($mascotas) {
            $mascotas-> nombre = $request->input("nombre");
            $mascotas-> raza = $request->input("raza");
            $mascotas->save();
            return response()->json(["OKEY"=>"Actualizado con exito"], Response::HTTP_OK);
           
            }
        return response()->json(["error"=>"No encontrado"], Response::HTTP_NOT_FOUND);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $mascotas = Mascota::find($id);
        if (!$mascotas) {
            return response()->json(["error"=>"No encontrado"], Response::HTTP_NOT_FOUND);
        }
        $mascotas->delete();
    }
}
