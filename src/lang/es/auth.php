<?php

return [
    'skip_to_content' => 'Saltar al contenido principal',
    'error_summary' => 'Revisa los campos marcados:',

    'failed' => 'El correo o la contraseña no son correctos.',
    'throttle' => 'Demasiados intentos. Inténtalo de nuevo en :seconds segundos.',

    'login' => [
        'title' => 'Iniciar sesión',
        'heading' => 'Iniciar sesión',
        'intro' => 'Ingresa con tu correo y contraseña para continuar.',
        'email' => 'Correo electrónico',
        'password' => 'Contraseña',
        'submit' => 'Iniciar sesión',
        'no_account' => '¿Todavía no tienes cuenta?',
        'register_link' => 'Crear una cuenta',
        'forgot_password' => '¿Olvidaste tu contraseña?',
    ],

    'register' => [
        'title' => 'Crear cuenta',
        'heading' => 'Crear cuenta',
        'intro' => 'Completa tus datos para empezar a aprender comunicación inclusiva.',
        'name' => 'Nombre',
        'name_help' => 'Escribe el nombre con el que quieres aparecer en la plataforma.',
        'email' => 'Correo electrónico',
        'email_help' => 'Usaremos este correo para identificar tu cuenta.',
        'password' => 'Contraseña',
        'password_help' => 'Debe tener al menos 8 caracteres.',
        'password_confirmation' => 'Confirmar contraseña',
        'submit' => 'Crear cuenta',
        'success' => 'Tu cuenta se creó correctamente.',
    ],

    'local_mail' => [
        'register' => 'Estás en la versión local. Puedes usar una dirección de prueba, por ejemplo estudiante@example.test. No necesitas crear un correo real.',
        'help' => 'En esta versión los mensajes se guardan en Mailpit, en este equipo. Abre el buzón en otra pestaña y busca el mensaje dirigido a tu cuenta.',
        'open' => 'Abrir buzón local (nueva pestaña)',
        'verify' => 'Pulsa «Verificar correo electrónico» en el mensaje y mantén abierta tu sesión en este navegador.',
    ],
    'mail_error' => 'No pudimos enviar el mensaje. Inténtalo de nuevo en unos minutos.',
    'verification' => [
        'failed' => 'Tu cuenta está creada, pero no pudimos enviar el enlace. Usa «Reenviar correo de verificación» para volver a intentarlo.',
        'address' => 'Correo de tu cuenta: :email',
        'title' => 'Verifica tu correo electrónico',
        'heading' => 'Verifica tu correo electrónico',
        'intro' => 'Busca el enlace de verificación de :email y ábrelo para activar tu cuenta.',
        'resend' => 'Reenviar correo de verificación',
        'sent' => 'Te enviamos un nuevo enlace de verificación.',
        'verified' => 'Tu correo electrónico se verificó correctamente.',
        'already_verified' => 'Tu correo electrónico ya está verificado.',
        'logout' => 'Cerrar sesión',
        'back_home' => 'Volver al inicio',
    ],

    'forgot' => [
        'title' => 'Recuperar contraseña',
        'heading' => 'Recuperar contraseña',
        'intro' => 'Escribe el correo de tu cuenta y te enviaremos un enlace para restablecerla.',
        'email' => 'Correo electrónico',
        'email_help' => 'Usaremos este correo para enviarte el enlace de recuperación.',
        'submit' => 'Enviar enlace de recuperación',
        'back_to_login' => 'Volver a iniciar sesión',
    ],

    'reset' => [
        'title' => 'Restablecer contraseña',
        'heading' => 'Restablecer contraseña',
        'intro' => 'Elige una contraseña nueva para tu cuenta.',
        'email' => 'Correo electrónico',
        'password' => 'Nueva contraseña',
        'password_help' => 'Debe tener al menos 8 caracteres.',
        'password_confirmation' => 'Confirmar nueva contraseña',
        'submit' => 'Restablecer contraseña',
        'back_to_login' => 'Volver a iniciar sesión',
    ],

    'validation' => [
        'name_required' => 'El nombre es obligatorio.',
        'name_max' => 'El nombre no puede tener más de 255 caracteres.',
        'email_required' => 'El correo electrónico es obligatorio.',
        'email_email' => 'Escribe un correo electrónico válido.',
        'email_max' => 'El correo electrónico no puede tener más de 255 caracteres.',
        'email_unique' => 'Ya existe una cuenta con este correo electrónico.',
        'password_required' => 'La contraseña es obligatoria.',
        'password_min' => 'La contraseña debe tener al menos 8 caracteres.',
        'password_confirmed' => 'La confirmación de la contraseña no coincide.',
    ],
];
