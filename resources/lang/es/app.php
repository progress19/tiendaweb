<?php

return [
    // Navegación
    'nav' => [
        'all_packages' => 'Todos los paquetes',
        'info' => 'Información',
        'language' => 'Idioma',
    ],

    // Carrito
    'cart' => [
        'title' => 'Tu Carrito',
        'empty' => 'Tu carrito está vacío',
        'add_to_cart' => 'Agregar',
        'remove' => 'Quitar',
        'delete' => 'Eliminar',
        'clear_cart' => 'Vaciar Carrito',
        'proceed_to_checkout' => 'Proceder al Checkout',
        'subtotal' => 'Subtotal:',
        'discount' => 'Descuento',
        'total' => 'Total:',
    ],

    // Actividades
    'activities' => [
        'no_activities' => 'No hay actividades para mostrar',
        'check_api' => 'Verifica que el API esté funcionando correctamente',
        'entries_included' => 'entrada|entradas incluida|incluidas',
        'difficulty' => 'Dificultad:',
        'height' => 'Altura:',
        'min_height' => 'Mín. :height cm',
        'max_height' => 'Máx. :height cm',
        'height_range' => ':min - :max cm',
    ],

    // Dificultades
    'difficulty' => [
        'easy' => 'Fácil',
        'moderate' => 'Moderada',
        'difficult' => 'Difícil',
        'extreme' => 'Extrema',
        'not_specified' => 'No especificada',
    ],

    // Checkout
    'checkout' => [
        'title' => 'Finalizar Reserva',
        'summary' => 'Resumen de tu reserva',
        'discount_code' => 'Código de descuento',
        'apply' => 'Aplicar',
        'remove' => 'Remover',
        'discount_applied' => 'Descuento aplicado: :code',
        'customer_data' => 'Datos del cliente',
        'full_name' => 'Nombre completo *',
        'full_name_placeholder' => 'Tu nombre completo',
        'email' => 'Email *',
        'email_placeholder' => 'tu@email.com',
        'phone' => 'Teléfono *',
        'phone_placeholder' => '+54 9 11 1234-5678',
        'activity_details' => 'Detalles de la actividad',
        'date' => 'Fecha *',
        'start_time' => 'Hora inicio *',
        'end_time' => 'Hora fin *',
        'payment_method' => 'Método de pago',
        'observations' => 'Observaciones',
        'additional_comments' => 'Comentarios adicionales...',
        'cancel' => 'Cancelar',
        'confirm_reservation' => 'Confirmar Reserva',
        'processing' => 'Procesando...',
    ],

    // Métodos de pago
    'payment_methods' => [
        'transferencia' => 'Transferencia Bancaria',
        'mercadopago' => 'MercadoPago', 
        'efectivo' => 'Efectivo',
    ],

    // Notificaciones
    'notifications' => [
        'added_to_cart' => '¡:activity agregado al carrito!',
        'discount_applied' => '¡Código :code aplicado! Descuento del :percent%',
        'discount_removed' => 'Código :code removido',
        'reservation_success' => '¡Reserva realizada exitosamente!',
        'reservation_error' => 'Error al procesar la reserva',
        'language_changed' => 'Idioma cambiado a',
    ],

    // Footer
    'footer' => [
        'contact' => 'Contacto',
        'address' => 'Dirección',
        'whatsapp' => 'WhatsApp',
        'email' => 'Email',
        'follow_us' => 'Síguenos',
        'facebook' => 'Facebook',
        'instagram' => 'Instagram',
        'company_name' => 'EucaTigre',
        'company_description' => 'Experiencias de turismo aventura en el Delta del Tigre. Descubre actividades únicas en un entorno natural incomparable.',
        'business_hours' => 'Horarios de Atención:',
        'schedule' => 'Lunes a Domingo: 8:00 AM - 6:00 PM',
        'copyright' => '© :year EucaTigre. Todos los derechos reservados.',
    ],

    // Modal de información
    'info_modal' => [
        'title' => 'Información Importante',
        'no_info' => 'No hay información disponible',
        'loading_soon' => 'La información se cargará pronto',
        'understood' => 'Entendido',
    ],

    // Idiomas
    'languages' => [
        'spanish' => 'Español',
        'english' => 'English',
        'portuguese' => 'Português',
    ],

    // Validaciones
    'validation' => [
        'required_field' => 'Este campo es requerido',
        'invalid_email' => 'Ingresa un email válido',
        'invalid_phone' => 'Ingresa un teléfono válido',
    ],
];