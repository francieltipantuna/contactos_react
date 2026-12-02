<?php
// Indicamos que la respuesta será en formato JSON
header('Content-Type: application/json; charset=utf-8');

// 1. Leemos el texto JSON que nos envió React con fetch('guardar.php', ...)
$datosRecibidos = file_get_contents('php://input');

// 2. Verificamos que lo que llegó sea un JSON válido
$listaContactos = json_decode($datosRecibidos, true);

if ($listaContactos !== null) {
    // 3. Guardamos la lista actualizada dentro del archivo contactos.json
    // JSON_PRETTY_PRINT lo deja ordenado con saltos de línea para que sea fácil de leer
    // JSON_UNESCAPED_UNICODE evita que tildes o la ñ se conviertan en códigos raros
    file_put_contents(
        'contactos.json',
        json_encode($listaContactos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
    );

    echo json_encode(['ok' => true]);
} else {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'JSON inválido']);
}
?>
