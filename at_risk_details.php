<?php
session_start();
require 'db_config.php';

if (!isset($_SESSION['teacher_id'])) {
    header("Location: login.php");
    exit();
}

$teacher_id = $_SESSION['teacher_id'];

// SQL Query: UT athawa Assessment kunai ek ma fail vaye pani detail tanne
$query = "SELECT 
            s.full_name, 
            s.symbol_no, 
            sm.subject_name, 
            r.subject_code,
            r.ut_obtain, r.ut_pass_marks, r.ut_full_marks,
            r.assessment_raw,
            r.semester_id
          FROM results r
          JOIN students s ON r.student_id = s.id
          JOIN subjects_master sm ON r.subject_id = sm.id
          JOIN teacher_subjects ts ON ts.subject_map_id = sm.id
          WHERE ts.teacher_id = ? 
          AND (
            (r.ut_obtain < r.ut_pass_marks AND r.ut_obtain > 0) OR 
            (r.assessment_raw < 40 AND r.assessment_raw > 0)
          )
          ORDER BY r.semester_id ASC, s.full_name ASC";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>At-Risk Students - Detailed List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        
        :root {
            --danger-soft: #fff5f5;
            --danger-border: #ffc9c9;
            --danger-text: #e03131;
        }

        body { 
            background-color: #f8f9fa; 
            font-family: 'Inter', sans-serif; 
            color: #343a40;
        }
        
        .table-container {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            border: 1px solid #e9ecef;
            overflow: hidden;
        }

        .table thead th {
            background-color: #f8f9fa;
            color: #6c757d;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.8px;
            padding: 1.2rem 1rem;
            border-bottom: 2px solid #dee2e6;
        }

        .table tbody tr { transition: background 0.2s ease; }
        .table tbody tr:hover { background-color: var(--danger-soft); }

        .badge-fail {
            background: #ffe3e3;
            color: var(--danger-text);
            border: 1px solid var(--danger-border);
            font-weight: 600;
            padding: 0.4rem 0.7rem;
            border-radius: 8px;
            font-size: 0.75rem;
        }

        .symbol-no {
            font-family: 'Monaco', 'Consolas', monospace;
            background: #f1f3f5;
            padding: 2px 8px;
            border-radius: 6px;
            color: #495057;
            font-size: 0.8rem;
            border: 1px solid #dee2e6;
        }

        .avatar-circle {
            width: 42px;
            height: 42px;
            background: #e9ecef;
            color: #495057;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.1rem;
        }

        .btn-print {
            background: white;
            border: 1px solid #dee2e6;
            color: #495057;
            transition: all 0.2s;
        }
        .btn-print:hover { background: #f8f9fa; border-color: #adb5bd; }

        @media print {
            .btn-back, .btn-print { display: none; }
            body { background: white; }
            .table-container { box-shadow: none; border: 1px solid #000; }
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row align-items-end mb-4">
        <div class="col-md-7">
            <a href="teacher_dashboard.php" class="btn-back text-decoration-none text-muted small mb-2 d-inline-flex align-items-center">
                <i class="bi bi-arrow-left-short fs-5"></i> Back to Dashboard
            </a>
            <h2 class="fw-bold m-0 text-dark d-flex align-items-center">
                At-Risk Students 
                <span class="badge bg-danger rounded-pill ms-3 fs-6 px-3"><?= $result->num_rows ?></span>
            </h2>
            <p class="text-muted mt-2 mb-0">Students failing in Unit Test or Assessment</p>
        </div>
        <div class="col-md-5 text-md-end mt-3 mt-md-0">
            <button onclick="window.print()" class="btn btn-print shadow-sm px-4 py-2 rounded-3 fw-semibold">
                <i class="bi bi-printer me-2"></i> Export PDF / Print
            </button>
        </div>
    </div>

    <div class="table-container">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Student Info</th>
                        <th>Subject & Semester</th>
                        <th>Failure Reason</th>
                        <th class="text-center">Exam Score</th>
                        <th class="text-end pe-4">Risk Level</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if ($result->num_rows > 0):
                        while($row = $result->fetch_assoc()): 
                            
                            $reasons = [];
                            if($row['ut_obtain'] < $row['ut_pass_marks'] && $row['ut_obtain'] > 0) {
                                $reasons[] = "UT: " . $row['ut_obtain'] . " / " . $row['ut_full_marks'];
                            }
                            if($row['assessment_raw'] < 40 && $row['assessment_raw'] > 0) {
                                $reasons[] = "Ass.: " . $row['assessment_raw'] . " / 100";
                            }
                            
                            $name_parts = explode(' ', trim($row['full_name']));
                            $initials = strtoupper(substr($name_parts[0], 0, 1) . (isset($name_parts[1]) ? substr($name_parts[1], 0, 1) : ''));
                    ?>
                    <tr>
                        <td class="ps-4 py-3">
                            <div class="d-flex align-items-center">
                                <div class="avatar-circle me-3 shadow-sm"><?= $initials ?></div>
                                <div>
                                    <div class="fw-bold text-dark mb-1"><?= htmlspecialchars($row['full_name']) ?></div>
                                    <span class="symbol-no">ID: <?= htmlspecialchars($row['symbol_no']) ?></span>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark mb-1"><?= htmlspecialchars($row['subject_name']) ?></div>
                            <div class="text-muted small">
                                <span class="badge bg-secondary-subtle text-secondary border-0 px-2">Sem <?= $row['semester_id'] ?></span>
                                <span class="ms-1">Code: <?= htmlspecialchars($row['subject_code']) ?></span>
                            </div>
                        </td>
                        <td>
                            <?php foreach($reasons as $r): ?>
                                <div class="badge-fail mb-1 d-inline-block shadow-sm"><?= $r ?></div>
                            <?php endforeach; ?>
                        </td>
                        <td class="text-center">
                            <div class="text-danger fw-bold small">FAILED</div>
                            <div class="text-muted" style="font-size: 0.65rem;">Below Pass Marks</div>
                        </td>
                        <td class="text-end pe-4">
                            <span class="badge bg-danger px-3 py-2 rounded-pill shadow-sm" style="font-size: 0.7rem;">
                                <i class="bi bi-exclamation-circle me-1"></i> HIGH RISK
                            </span>
                        </td>
                    </tr>
                    <?php endwhile; 
                    else: ?>
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <div class="py-4">
                                <i class="bi bi-check2-circle text-success" style="font-size: 4rem;"></i>
                                <h4 class="fw-bold text-dark mt-3">All Students are Safe!</h4>
                                <p class="text-muted">Currently, no students are at risk in your assigned subjects.</p>
                                <a href="teacher_dashboard.php" class="btn btn-primary btn-sm rounded-pill px-4 mt-2">Back to Home</a>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>