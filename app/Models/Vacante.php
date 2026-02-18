<?php

namespace App\Models;

use App\Models\Candidato;
use App\Models\Categoria;
use App\Models\Salario;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vacante extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'salario_id',
        'categoria_id',
        'empresa',
        'ultimo_dia',
        'descripcion',
        'imagen',
        'user_id',
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function salario()
    {
        return $this->belongsTo(Salario::class);
    }

    public function candidatos()
    {
        return $this->hasMany(Candidato::class)->orderBy('created_at', 'DESC');
    }

    // Le decimos que el que creo la vacante le pertenece a un usuario(Reclutador),
    // pero si llamamos todos los usuarios no pueden ser cierto, ya que solo el reclutador crea vacantes
    // pero le especificamos que verificaremos que usuario(reclutador) es el que le perteneces dicha vacante
    // verificamos a traves del user_id del reclutador que creo la vacante que a la vez es un usuario.
    public function reclutador()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
