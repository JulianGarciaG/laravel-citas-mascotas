<?php

namespace App\Http\Controllers;

use App\Models\CitaMedica;
use App\Models\Mascota;
use App\Models\Persona;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CitaMedicaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $citas_medicas = CitaMedica::all();

        return response()->json($citas_medicas, Response::HTTP_OK);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // aqui estamos verificando si la persona y la mascota exite
        $personaId = $request->input('persona_id');
        $persona = Persona::on('personas_db')->find($personaId);
    
        if (!$persona) {
            return response()->json(['error' => 'Persona no encontrada'], Response::HTTP_NOT_FOUND);
        }

        $mascotaId = $request->input('mascota_id');
        $mascota = Mascota::on('mascotas_db')->find($mascotaId);
    
        if (!$mascota) {
            return response()->json(['error' => 'Mascota no encontrada'], Response::HTTP_NOT_FOUND);
        }

        // aqui verificamos que la hora de la cita no este ocupada
        $existencia = CitaMedica::where("hora_cita", $request->input("hora_cita"))->first();
        if ($existencia){
            return response()->json(["error"=>"a esta hora ya hay un paciente programado"], Response::HTTP_CONFLICT);
        }


        // aqui creamos la cita
        $citas_medicas = CitaMedica::create([
            'persona_id' => htmlspecialchars($request->input("persona_id")),
            'mascota_id' =>  htmlspecialchars($request->input("mascota_id")),
            'fecha_cita' => htmlspecialchars($request->input("fecha_cita")),
            "hora_cita" => htmlspecialchars($request->input("hora_cita")),
            'atendido' => htmlspecialchars($request->input("atendido")),
            "descripcion" => htmlspecialchars($request->input("descripcion"))
        ]);

        return response()->json($citas_medicas, Response::HTTP_CREATED);
    }

    /** 
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Busca la cita médica por su ID, cargando las relaciones con Persona y Mascota
        $citaMedica = CitaMedica::with(['persona', 'mascota'])->find($id);

        // Si la cita médica no se encuentra, devuelve un error
        if (!$citaMedica) {
            return response()->json(["error" => "Cita no encontrada"], Response::HTTP_NOT_FOUND);
        }

        // Devuelve la cita médica en formato JSON con sus relaciones
        return response()->json($citaMedica, Response::HTTP_OK);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // aqui estamos verificando si la persona y la mascota exite
        $personaId = $request->input('persona_id');
        $persona = Persona::on('personas_db')->find($personaId);
    
        if (!$persona) {
            return response()->json(['error' => 'Persona no encontrada'], Response::HTTP_NOT_FOUND);
        }

        $mascotaId = $request->input('mascota_id');
        $mascota = Mascota::on('mascotas_db')->find($mascotaId);
    
        if (!$mascota) {
            return response()->json(['error' => 'Mascota no encontrada'], Response::HTTP_NOT_FOUND);
        }

        // aqui verificamos que la hora de la cita no este ocupada
        $existencia = CitaMedica::where("hora_cita", $request->input("hora_cita"))->where("id", "!=", $id)->first();
        if ($existencia){
            return response()->json(["error"=>"Esta hora ya esta ocupada"], Response::HTTP_CONFLICT);
        }

        $citas_medicas = CitaMedica::find($id);
        if ($citas_medicas) {
            $citas_medicas-> persona_id = $request->input("persona_id"); 
            $citas_medicas-> mascota_id = $request->input("mascota_id");
            $citas_medicas-> fecha_cita = $request->input("fecha_cita");
            $citas_medicas-> hora_cita = $request->input("hora_cita");
            $citas_medicas-> atendido = $request->input("atendido");
            $citas_medicas-> descripcion = $request->input("descripcion");
            $citas_medicas->save();
            return response()->json(["OKEY"=>"Actualizado con exito"], Response::HTTP_OK);
           
            }
        return response()->json(["error"=>"No encontrado"], Response::HTTP_NOT_FOUND);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $citas_medicas = CitaMedica::find($id);
        if (!$citas_medicas) {
            return response()->json(["error"=>"No encontrado"], Response::HTTP_NOT_FOUND);
        }
        $citas_medicas->delete();
    }
}
