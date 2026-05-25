<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Area;

class Incidencia extends Model
{
    public function area()
{
    return $this->belongsTo(Area::class);
}
    use HasFactory;

    protected $fillable = [
        'titulo',
        'descripcion',
        'area_id',
        'area',
        'responsable',
        'prioridad',
        'estado'
    ];
}
