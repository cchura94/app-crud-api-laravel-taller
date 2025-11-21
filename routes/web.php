<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get("/saludos", function(){
    return "Hola bienvenidos a Taller api rest con laravel";
});

Route::get("/persona", function(){
    return 
    [
        [
            "nombre" => "Cristian",
            "tecnologias" => ["PHP", "JAVA", "PYTHON"],
            "direccion" => [
                "ubicacion" => "Av. 123 Zona. ABC",
                "ciudad" => "La Paz",
                "pais" => "Bolivia",
                "latitud" => "13456754",
                "longitud" => "35464567"
            ]        
        ],
        [
            "nombre" => "Juan",
            "tecnologias" => ["TYPESCRIPT", "GO", "PYTHON"],
            "direccion" => [
                "ubicacion" => "Av. ABC Zona. PRUEBA",
                "ciudad" => "La Paz",
                "pais" => "Perú",
                "latitud" => "45613456754",
                "longitud" => "76735464567"
            ]        
        ]

    ];
});