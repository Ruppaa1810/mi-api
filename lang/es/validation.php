<?php

// Mensajes de las validaciones que usa la API, en español
return [
    'required' => 'El campo :attribute es obligatorio.',
    'required_if' => 'El campo :attribute es obligatorio cuando :other es :value.',
    'string' => 'El campo :attribute tiene que ser un texto.',
    'integer' => 'El campo :attribute tiene que ser un número entero.',
    'numeric' => 'El campo :attribute tiene que ser un número.',
    'boolean' => 'El campo :attribute tiene que ser verdadero o falso.',
    'array' => 'El campo :attribute tiene que ser una lista.',
    'email' => 'El campo :attribute tiene que ser un email válido.',
    'url' => 'El campo :attribute tiene que ser una URL válida.',
    'unique' => 'Ya existe un registro con ese :attribute.',
    'exists' => 'El valor de :attribute no existe.',
    'gt' => [
        'numeric' => 'El campo :attribute tiene que ser mayor que :value.',
    ],
    'in' => 'El valor de :attribute no es válido.',
    'digits' => 'El campo :attribute tiene que tener :digits números.',
    'min' => [
        'numeric' => 'El campo :attribute no puede ser menor que :min.',
        'string' => 'El campo :attribute tiene que tener al menos :min caracteres.',
        'array' => 'El campo :attribute tiene que tener al menos :min elemento.',
    ],
    'max' => [
        'numeric' => 'El campo :attribute no puede ser mayor que :max.',
        'string' => 'El campo :attribute no puede tener más de :max caracteres.',
        'file' => 'El archivo :attribute no puede pesar más de :max KB.',
    ],
];
