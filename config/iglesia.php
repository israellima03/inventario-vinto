<?php

return [
    // Datos que salen impresos en las etiquetas
    'nombre' => env('IGLESIA_NOMBRE', 'Iglesia de Dios de la Profecía - Vinto'),
    'telefono' => env('IGLESIA_TELEFONO'),

    // Límites de los PDF: un servidor gratuito tiene poca memoria
    'pdf' => [
        'maximoBienes' => (int) env('PDF_MAXIMO_BIENES', 1000),
        'memoria' => env('PDF_MEMORIA', '512M'),
    ],

    // Primer administrador: solo se usa cuando todavía no hay usuarios
    'administrador' => [
        'nombre' => env('ADMIN_NOMBRE', 'Administrador'),
        'correo' => env('ADMIN_CORREO'),
        'clave' => env('ADMIN_CLAVE'),
    ],
];
