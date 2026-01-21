<?php
// teacher_dashboard.php ko mathillo bhag ma yo code rakhnuhos

if (!isset($conn)) { 
    // Yadi connection variable xaina bhane database connect garne
    require 'db_config.php'; 
}

// Session bata teacher_id linu hos
if (!isset($_SESSION['teacher_id'])) {
    header("Location: login.php");
    exit();
}
$teacher_id = $_SESSION['teacher_id'];

/* ======================================================
   DATABASE QUERIES FOR DASHBOARD CARDS
====================================================== */

// 1. Total Students (Total Enrollments in all assigned subjects)
$sql_total_std = "SELECT COUNT(r.student_id) as total_enroll 
                  FROM results r 
                  JOIN teacher_subjects ts ON r.subject_id = ts.subject_map_id 
                  WHERE ts.teacher_id = ?";
$stmt1 = $conn->prepare($sql_total_std);
$stmt1->bind_param("i", $teacher_id);
$stmt1->execute();
$total_students = $stmt1->get_result()->fetch_assoc()['total_enroll'] ?? 0;

// 2. Avg. Class Score (Teacher ko assigned subjects ko overall average percentage)
$sql_avg = "SELECT AVG((r.ut_obtain / r.ut_full_marks) * 100) as avg_perc 
            FROM results r 
            JOIN teacher_subjects ts ON r.subject_id = ts.subject_map_id 
            WHERE ts.teacher_id = ? AND r.ut_obtain > 0";
$stmt2 = $conn->prepare($sql_avg);
$stmt2->bind_param("i", $teacher_id);
$stmt2->execute();
$avg_score = $stmt2->get_result()->fetch_assoc()['avg_perc'] ?? 0;

// 3. At-Risk Students (Pass marks bhanda kam lyaune total enrollment count)
$sql_risk = "SELECT COUNT(DISTINCT r.student_id) as at_risk 
             FROM results r 
             JOIN teacher_subjects ts ON r.subject_id = ts.subject_map_id 
             WHERE ts.teacher_id = ? 
             AND (
                (r.ut_obtain < r.ut_pass_marks AND r.ut_obtain > 0) 
                OR 
                (r.assessment_raw < 40 AND r.assessment_raw > 0)
             )";

$stmt3 = $conn->prepare($sql_risk);
$stmt3->bind_param("i", $teacher_id);
$stmt3->execute();
$at_risk = $stmt3->get_result()->fetch_assoc()['at_risk'] ?? 0;

// 4. Subjects Handled (Teacher lai assigned gareko subjects ko count)
$sql_sub = "SELECT COUNT(*) as total_sub FROM teacher_subjects WHERE teacher_id = ?";
$stmt4 = $conn->prepare($sql_sub);
$stmt4->bind_param("i", $teacher_id);
$stmt4->execute();
$total_subjects = $stmt4->get_result()->fetch_assoc()['total_sub'] ?? 0;

$stmt1->close();
$stmt2->close();
$stmt3->close();
$stmt4->close();
?>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="p-3 bg-white rounded-4 shadow-sm border-0 d-flex align-items-center h-100 transition-hover">
            <div class="icon-box bg-primary-subtle text-primary p-3 rounded-3 me-3">
                <i class="bi bi-people-fill fs-4"></i>
            </div>
            <div>
                <small class="text-muted d-block fw-semibold text-uppercase" style="font-size: 0.7rem;">Total Students</small>
                <h5 class="fw-bold m-0 text-dark"><?= $total_students ?></h5>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="p-3 bg-white rounded-4 shadow-sm border-0 d-flex align-items-center h-100">
            <div class="icon-box bg-success-subtle text-success p-3 rounded-3 me-3">
                <i class="bi bi-graph-up-arrow fs-4"></i>
            </div>
            <div>
                <small class="text-muted d-block fw-semibold text-uppercase" style="font-size: 0.7rem;">Avg. Class Score</small>
                <h5 class="fw-bold m-0 text-dark"><?= number_format($avg_score, 1) ?>%</h5>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="p-3 bg-white rounded-4 shadow-sm border-0 d-flex align-items-center h-100">
            
              <div class="col-md-3">
    <a href="at_risk_details.php" class="text-decoration-none d-block h-100">
        <div class="p-3 bg-white rounded-4 shadow-sm border-0 d-flex align-items-center h-100 border-start border-danger border-4 transition-card">
            <div class="icon-box bg-danger-subtle text-danger p-3 rounded-3 me-3 d-flex align-items-center justify-content-center" style="width: 54px; height: 54px;">
                <i class="bi bi-exclamation-octagon fs-4"></i>
            </div>
            <div>
                <small class="text-muted d-block fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.5px;">
                    At-Risk Students
                </small>
                <h5 class="fw-bold m-0 text-dark"><?= $at_risk ?></h5>
                
            </div>
        </div>
    </a>
</div>

<style>
.transition-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.transition-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(220, 53, 69, 0.1) !important;
}
</style>
        </div>
    </div>

    <div class="col-md-3">
        <div class="p-3 bg-white rounded-4 shadow-sm border-0 d-flex align-items-center h-100">
            <div class="icon-box bg-warning-subtle text-warning p-3 rounded-3 me-3">
                <i class="bi bi-journal-text fs-4"></i>
            </div>
            <div>
                <small class="text-muted d-block fw-semibold text-uppercase" style="font-size: 0.7rem;">Subjects Handled</small>
                <h5 class="fw-bold m-0 text-dark"><?= $total_subjects ?></h5>
            </div>
        </div>
    </div>
</div>