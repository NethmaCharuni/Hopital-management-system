 <?php
    // view_appointments.php - admin view of appointments (simple)
    require 'db.php';

    $stmt = $pdo->query('
        SELECT a.id, p.full_name AS patient, d.name AS doctor, a.appointment_date, a.appointment_time, a.status
        FROM appointments a
        LEFT JOIN patients p ON a.patient_id = p.id
        LEFT JOIN doctors d ON a.doctor_id = d.id
        ORDER BY a.appointment_date DESC, a.appointment_time DESC
        LIMIT 500
    ');

    $rows = $stmt->fetchAll();
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($rows, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    ?>