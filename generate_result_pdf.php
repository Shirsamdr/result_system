<?php
session_start();
require 'db_config.php';
require 'vendor/autoload.php';

use Dompdf\Dompdf;

if (!isset($_SESSION['student_id'])) {
    exit;
}

$student_id = $_SESSION['student_id'];

$sql = "
SELECT 
    s.full_name,
    s.symbol_no,
    s.semester,
    sub.subject_name,
    r.subject_code,
    r.credit_hours,
    r.letter_grade,
    r.grade_point
FROM students s
JOIN results r ON s.id = r.student_id
JOIN subjects sub ON r.subject_id = sub.id
WHERE s.id = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

$total_credit = 0;
$total_gp = 0;
$rows = [];
$student = null;

while ($row = $result->fetch_assoc()) {
    $student = $row;
    $rows[] = $row;
    $total_credit += $row['credit_hours'];
    $total_gp += $row['credit_hours'] * $row['grade_point'];
}

$gpa = round($total_gp / $total_credit, 2);

/* Same HTML as above */
$html = "<h2>Result of {$student['full_name']}</h2><p>GPA: {$gpa}</p>";

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4');
$dompdf->render();

$dompdf->stream("Result_{$student['symbol_no']}.pdf", ["Attachment" => true]);
