<?php

return [
    'max_intentos_fallidos' => (int) env('AUTH_MAX_INTENTOS_FALLIDOS', 5),
    'minutos_bloqueo' => (int) env('AUTH_MINUTOS_BLOQUEO', 15),
];
