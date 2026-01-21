<?php
session_start();
require 'db_config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$dept_id = $_GET['dept_id'] ?? 0;
$sem_id  = $_GET['sem_id'] ?? 0;

if (!$dept_id || !$sem_id) die("Invalid Request");

/* ------------------ GRADE FUNCTION ------------------ */
function gradeFromMarks($obtained, $fullMarks = 50) {

    if ($fullMarks <= 0) return ['F', 0.0];

    $percent = ($obtained / $fullMarks) * 100;

    if ($percent >= 90) return ['A', 4.0];
    if ($percent >= 85) return ['A-', 3.7];
    if ($percent >= 80) return ['B+', 3.3];
    if ($percent >= 75) return ['B', 3.0];
    if ($percent >= 70) return ['B-', 2.7];
    if ($percent >= 65) return ['C+', 2.3];
    if ($percent >= 60) return ['C', 2.0];
    if ($percent >= 55) return ['C-', 1.7];
    if ($percent >= 50) return ['D+', 1.0];

    return ['F', 0.0];
}


/* ------------------ FETCH DATA ------------------ */

$dept = $conn->query("SELECT department_name FROM departments WHERE id=$dept_id")->fetch_assoc();

$students = [];
$stmt = $conn->prepare("SELECT id, full_name, symbol_no FROM students WHERE department_id=? AND semester=? ORDER BY symbol_no ASC");
$stmt->bind_param("ii", $dept_id, $sem_id);
$stmt->execute();
$res = $stmt->get_result();
while ($r = $res->fetch_assoc()) $students[] = $r;

$subjects = [];
$sub_q = $conn->prepare("
    SELECT ts.id AS teacher_subject_id, sm.subject_name
    FROM teacher_subjects ts
    JOIN subjects_department_semester sds ON ts.subject_map_id = sds.id
    JOIN subjects_master sm ON sds.subject_id = sm.id
    WHERE ts.department_id=? AND ts.semester_id=?
");
$sub_q->bind_param("ii", $dept_id, $sem_id);
$sub_q->execute();
$res = $sub_q->get_result();
while ($r = $res->fetch_assoc()) $subjects[] = $r;

/* ---------- FETCH RESULTS ---------- */
$results = [];
if ($students) {
    $ids = array_column($students, 'id');
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $types = str_repeat('i', count($ids));

    $sql = "SELECT * FROM results WHERE student_id IN ($placeholders)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$ids);
    $stmt->execute();
    $res = $stmt->get_result();

    while ($row = $res->fetch_assoc()) {
        $results[$row['student_id']][$row['subject_id']] = $row;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($dept['department_name']) ?> - Semester <?= $sem_id ?> Result</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { background:#f5f7fa; padding:25px; }
.table thead th { background:#1f2937; color:#fff; text-align:center; }
.table td { text-align:center; vertical-align:middle; }
.student-name { font-weight:600; }
.grade { font-weight:bold; }
</style>
</head>

<body>

<h3 class="mb-4"><?= htmlspecialchars($dept['department_name']) ?> — Semester <?= $sem_id ?> Result Sheet</h3>

<div class="table-responsive">
<table class="table table-bordered">
<thead>
<tr>
    <th rowspan="2">Student</th>
    <th rowspan="2">Symbol</th>
    <?php foreach ($subjects as $s): ?>
        <th colspan="4"><?= htmlspecialchars($s['subject_name']) ?></th>
    <?php endforeach; ?>
    <th rowspan="2">GPA</th>
</tr>
<tr>
    <?php foreach ($subjects as $s): ?>
        <th>Theory</th>
        <th>Practical</th>
        <th>Total</th>
        <th>Grade</th>
    <?php endforeach; ?>
</tr>
</thead>

<tbody>
<?php foreach ($students as $stu): 
    $totalGPA = 0;
    $subjectCount = 0;
?>
<tr>
    <td class="student-name"><?= htmlspecialchars($stu['full_name']) ?></td>
    <td><?= htmlspecialchars($stu['symbol_no']) ?></td>

    <?php foreach ($subjects as $sub):
        $r = $results[$stu['id']][$sub['teacher_subject_id']] ?? null;

        $theory    = $r['final_theory'] ?? 0;
        $practical = $r['practical_marks'] ?? 0;

        $total = $theory + $practical;
        [$grade, $gpa] = gradeFromMarks($total);

        if ($total > 0) {
            $totalGPA += $gpa;
            $subjectCount++;
        }
    ?>
        <td><?= $theory ?: '-' ?></td>
        <td><?= $practical ?: '-' ?></td>
        <td><?= $total ?: '-' ?></td>
        <td class="grade"><?= $grade ?></td>
    <?php endforeach; ?>

    <td><strong><?= $subjectCount ? round($totalGPA / $subjectCount, 2) : '-' ?></strong></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>

<a href="admin_dashboard.php" class="btn btn-secondary mt-3">⬅ Back</a>

</body>
</html>
