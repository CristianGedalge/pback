<?php

return [
    'required' => 'El campo :attribute es obligatorio.',
    'string' => 'El campo :attribute debe ser texto.',
    'numeric' => 'El campo :attribute debe ser un número.',
    'integer' => 'El campo :attribute debe ser un número entero.',
    'boolean' => 'El campo :attribute debe ser verdadero o falso.',
    'unique' => 'El valor de :attribute ya está registrado.',
    'exists' => 'El valor seleccionado de :attribute no existe.',
    'decimal' => 'El campo :attribute admite hasta :decimal decimales.',
    'min' => ['numeric' => 'El campo :attribute debe ser al menos :min.'],
    'max' => ['numeric' => 'El campo :attribute no puede superar :max.', 'string' => 'El campo :attribute no puede superar :max caracteres.'],
    'attributes' => ['name' => 'nombre', 'description' => 'descripción', 'category_id' => 'categoría', 'price' => 'precio', 'stock' => 'existencias', 'active' => 'estado', 'sku' => 'SKU'],
];
