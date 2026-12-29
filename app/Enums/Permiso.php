<?php

namespace App\Enums;

/**
 * Cada cosa que se puede permitir en el sistema.
 */
enum Permiso: string
{
    case BienesGestionar = 'bienes.gestionar'; // Registrar y editar bienes
    case BienesTodos = 'bienes.todos'; // De cualquier ministerio, no solo del suyo
    case OrganizacionGestionar = 'organizacion.gestionar'; // Ambientes, ministerios y categorías
    case UsuariosGestionar = 'usuarios.gestionar';
}