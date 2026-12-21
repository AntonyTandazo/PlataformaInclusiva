<?php

return [
    'title' => 'Mi perfil',
    'heading' => 'Mi perfil',
    'intro' => 'Personaliza cómo te llamamos y cómo se muestra la plataforma.',

    'sections' => [
        'identity' => 'Datos del perfil',
        'accessibility' => 'Preferencias de accesibilidad',
    ],

    'fields' => [
        'display_name' => 'Apodo',
        'display_name_help' => 'Es el nombre que verás en la plataforma. Puede quedar vacío.',
        'high_contrast' => 'Alto contraste',
        'high_contrast_help' => 'Aumenta el contraste de los colores para facilitar la lectura.',
        'font_size' => 'Tamaño de letra',
        'font_size_help' => 'Compara los ejemplos y elige el que te resulte más cómodo. Puedes cambiarlo cuando quieras en Mi perfil.',
        'reduce_motion' => 'Reducir movimiento',
        'reduce_motion_help' => 'Disminuye las animaciones y transiciones.',
    ],

    'sample' => 'Hoy practico Braille.',
    'sample_label' => 'Ejemplos de tamaño de letra',
    'selected' => 'Elegido',
    'font_size_options' => [
        'normal' => 'Normal',
        'large' => 'Grande',
        'extra_large' => 'Muy grande',
    ],

    'actions' => [
        'save' => 'Guardar cambios',
        'continue' => 'Guardar e ir a mis cursos',
        'courses' => 'Ir a mis cursos',
    ],

    'messages' => [
        'saved' => 'Perfil actualizado correctamente.',
    ],

    'validation' => [
        'display_name_max' => 'El apodo no puede tener más de 50 caracteres.',
        'preferences_array' => 'Las preferencias de accesibilidad no son válidas.',
        'high_contrast_boolean' => 'El alto contraste debe ser verdadero o falso.',
        'font_size_in' => 'El tamaño de letra debe ser normal, grande o muy grande.',
        'reduce_motion_boolean' => 'Reducir movimiento debe ser verdadero o falso.',
    ],
];
