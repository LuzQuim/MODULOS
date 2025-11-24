<?php
// Configuración de Supabase

// Credenciales - REEMPLAZA CON LAS TUYAS
define('SUPABASE_URL', 'https://sgrzgpynbehyrytzelii.supabase.co');
define('SUPABASE_KEY', 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6InNncnpncHluYmVoeXJ5dHplbGlpIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NjM1MDA1OTAsImV4cCI6MjA3OTA3NjU5MH0.JddKCjkH1Tdm_KtkK1n4kRFLLZj5VTQ-rlYtAJ1QJwU');

// Función para hacer peticiones a Supabase
function supabase_query($table, $action = 'select', $data = [], $filters = [])
{
    $url = SUPABASE_URL . '/rest/v1/' . $table;

    $headers = [
        'apikey: ' . SUPABASE_KEY,
        'Authorization: Bearer ' . SUPABASE_KEY,
        'Content-Type: application/json',
        'Prefer: return=representation'
    ];

    $ch = curl_init();

    switch ($action) {
        case 'select':
            // Construir filtros
            if (!empty($filters)) {
                $query_params = [];
                foreach ($filters as $key => $value) {
                    if (is_array($value)) {
                        // Operadores especiales
                        $operator = $value['op'] ?? 'eq';
                        $val = $value['value'];
                        $query_params[] = "$key=$operator.$val";
                    } else {
                        $query_params[] = "$key=eq.$value";
                    }
                }
                $url .= '?' . implode('&', $query_params);
            }

            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            break;

        case 'insert':
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            break;

        case 'update':
            if (!empty($filters)) {
                $query_params = [];
                foreach ($filters as $key => $value) {
                    $query_params[] = "$key=eq.$value";
                }
                $url .= '?' . implode('&', $query_params);
            }

            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PATCH');
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            break;

        case 'delete':
            if (!empty($filters)) {
                $query_params = [];
                foreach ($filters as $key => $value) {
                    $query_params[] = "$key=eq.$value";
                }
                $url .= '?' . implode('&', $query_params);
            }

            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            break;
    }

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    curl_close($ch);

    if ($http_code >= 200 && $http_code < 300) {
        return json_decode($response, true);
    } else {
        error_log("Supabase error: " . $response);
        return false;
    }
}

// Función auxiliar para escape (aunque Supabase usa JSON, es buena práctica)
function limpiar_dato($dato)
{
    return htmlspecialchars(strip_tags(trim($dato)), ENT_QUOTES, 'UTF-8');
}
