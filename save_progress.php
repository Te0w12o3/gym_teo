<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    echo json_encode(['success' => false, 'error' => 'Sin datos']);
    exit;
}

$date = $input['date'] ?? date('d/m/Y');
$session = $input['session'] ?? '3º Sesión';
$routine = $input['routine'] ?? 'Día 1 (Sentadillas & Torso)';
$exercise = $input['exercise'] ?? 'Ejercicio';
$weight = floatval($input['weight'] ?? 0);
$status = $input['status'] ?? 'Completado ✓';
$notes = $input['notes'] ?? 'Cargado desde la app';

// 1. Guardar en JSON acumulativo
$jsonFile = __DIR__ . '/registros.json';
$records = file_exists($jsonFile) ? json_decode(file_get_contents($jsonFile), true) : [];
if (!is_array($records)) $records = [];

$records[] = [
    'date' => $date,
    'session' => $session,
    'routine' => $routine,
    'exercise' => $exercise,
    'weight' => $weight,
    'status' => $status,
    'notes' => $notes,
    'timestamp' => time()
];
file_put_contents($jsonFile, json_encode($records, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

// 2. Guardar en CSV compatible con Excel
$csvFile = __DIR__ . '/historial_sesiones.csv';
$isNew = !file_exists($csvFile);
$fp = fopen($csvFile, 'a');
if ($isNew) {
    fputcsv($fp, ['Fecha', 'Sesion', 'Rutina', 'Ejercicio', 'Peso (kg)', 'Estado', 'Notas / PR']);
}
fputcsv($fp, [$date, $session, $routine, $exercise, $weight, $status, $notes]);
fclose($fp);

echo json_encode([
    'success' => true,
    'message' => 'Guardado correctamente en Excel y JSON',
    'total_records' => count($records)
]);
