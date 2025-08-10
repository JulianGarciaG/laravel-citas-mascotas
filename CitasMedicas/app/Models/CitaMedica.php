<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CitaMedica extends Model
{
    use HasFactory;
    protected $table = "citas_medicas";
    protected $fillable = ["persona_id", "mascota_id", "fecha_cita","hora_cita","atendido","descripcion"];


    public function persona()
    {
        return $this->belongsTo(Persona::class, 'persona_id');
    }

    public function mascota()
    {
        return $this->belongsTo(Mascota::class, 'mascota_id');
    }
}
    