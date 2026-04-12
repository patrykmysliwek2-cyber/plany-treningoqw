<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once 'db.php';

$days = isset($_GET['days']) ? (int)$_GET['days'] : 0;

if ($days < 2 || $days > 5) {
    echo json_encode(['error' => 'Nieprawidłowa liczba dni. Wybierz od 2 do 5.']);
    exit;
}

try {
    // Pobierz plan
    $stmt = $pdo->prepare("SELECT * FROM plans WHERE days_count = ? LIMIT 1");
    $stmt->execute([$days]);
    $plan = $stmt->fetch();

    if (!$plan) {
        echo json_encode(['error' => 'Brak planu dla ' . $days . ' dni.']);
        exit;
    }

    $plan_id = $plan['id'];

    // Pobierz dni treningowe
    $stmt2 = $pdo->prepare("SELECT * FROM training_days WHERE plan_id = ? ORDER BY day_number ASC");
    $stmt2->execute([$plan_id]);
    $training_days = $stmt2->fetchAll();

    // Dla każdego dnia pobierz ćwiczenia
    foreach ($training_days as &$day) {
        $stmt3 = $pdo->prepare("
            SELECT e.*, de.sets, de.reps, de.rest_seconds, de.notes
            FROM day_exercises de
            JOIN exercises e ON e.id = de.exercise_id
            WHERE de.day_id = ?
            ORDER BY de.order_num ASC
        ");
        $stmt3->execute([$day['id']]);
        $day['exercises'] = $stmt3->fetchAll();
    }

    // Statystyki planu
    $stmt4 = $pdo->prepare("
        SELECT 
            COUNT(DISTINCT td.id) as total_days,
            COUNT(de.id) as total_exercises,
            SUM(de.sets * de.reps) as total_reps
        FROM training_days td
        LEFT JOIN day_exercises de ON de.day_id = td.id
        WHERE td.plan_id = ?
    ");
    $stmt4->execute([$plan_id]);
    $stats = $stmt4->fetch();

    echo json_encode([
        'success' => true,
        'plan' => $plan,
        'days' => $training_days,
        'stats' => $stats
    ]);

} catch (PDOException $e) {
    echo json_encode(['error' => 'Błąd bazy danych: ' . $e->getMessage()]);
}
?>