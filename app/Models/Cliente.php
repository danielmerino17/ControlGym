<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;


class Cliente extends Model
{
    use HasFactory;

    // Apunta a la tabla de la migración
    protected $table = 'cliente'; 

    protected $primaryKey = 'id_cliente'; // Llave primaria personalizada.

    // Campos que el usuario puede llenar desde la interfaz de registro.
    protected $fillable = [
        'nombre',
        'apellido_paterno',
        'apellido_materno',
        'telefono',
        'correo',
        'documento_identidad',
        'fecha_registro',
        'contacto_emergencia',
        'observaciones',
        'activo', // Campo importante para la baja lógica
    ];

    // Primer nombre + primer apellido.
    public function getNombreCortoAttribute(): string
    {
        $primerNombre = Str::of($this->nombre)->trim()->before(' ');

        return trim("{$primerNombre} {$this->apellido_paterno}");
    }

    // Atributo para mostrar el nombre completo en selects y tablas
    public function getNombreCompletoAttribute(): string
    {
        return trim("{$this->nombre} {$this->apellido_paterno} {$this->apellido_materno}");
    }

    // Relación: un cliente tiene muchas membresías.
    public function membresias()
    {
        return $this->hasMany(Membresia::class, 'id_cliente', 'id_cliente');
    }

    // Relación: un cliente tiene muchos pagos a través de sus membresías.
    public function pagos()
    {
        return $this->hasManyThrough(
            Pago::class,
            Membresia::class,
            'id_cliente',   // Llave foránea en membresia
            'id_membresia', // Llave foránea en pago
            'id_cliente',   // Llave local en cliente
            'id_membresia'  // Llave local en membresia
        );
    }

    // Relación: un cliente tiene muchos préstamos de material.
    public function prestamos()
    {
        return $this->hasMany(Prestamo::class, 'id_cliente', 'id_cliente');
    }

    protected static function booted(): void
    {
        static::deleting(function (Cliente $cliente) {
            if ($cliente->membresias()->where('estado', 'activa')->exists()) {
                return false; // Impide eliminar si tiene una membresía activa
            }
        });
    }
}