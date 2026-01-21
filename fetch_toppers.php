<?php
session_start();
require 'db_config.php';

if (!isset($_SESSION['teacher_id'])) {
    exit("<div class='text-center py-3 text-danger'>Session expired. Please login again.</div>");
}

$teacher_id = $_SESSION['teacher_id'];
$exam = $_GET['exam_type'] ?? 'ut';
$sem = $_GET['semester'] ?? 'assigned';

$score_col = ($exam == 'assessment') ? "r.assessment_raw" : "r.ut_obtain";
$full_marks = ($exam == 'assessment') ? "100" : "r.ut_full_marks";

// 1. Filter Logic
if ($sem === 'assigned') {
    $join_type = "JOIN"; // Assigned subjects ko matra topper
    $where_clause = "WHERE ts.teacher_id = ? AND $score_col > 0";
    $param_val = $teacher_id;
} else {
    $join_type = "LEFT JOIN"; // Particular semester ko overall topper
    $where_clause = "WHERE r.semester_id = ? AND $score_col > 0";
    $param_val = (int)$sem;
}

// 2. Query: Overall Top 5 Students matra line
$query = "SELECT 
            s.full_name, 
            s.symbol_no, 
            sm.subject_name, 
            r.subject_code,
            $score_col as score, 
            $full_marks as total
          FROM results r
          JOIN students s ON r.student_id = s.id
          JOIN subjects_master sm ON r.subject_id = sm.id
          $join_type teacher_subjects ts ON ts.subject_map_id = sm.id
          $where_clause
          ORDER BY score DESC 
          LIMIT 5"; // Yasle garda list ma exact 5 jana matra aauchan

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $param_val);
$stmt->execute();
$result = $stmt->get_result();

// 3. Result Table
if ($result->num_rows > 0): ?>
    <div class="table-responsive">
        <table class="table align-middle table-hover border-top">
            <thead class="bg-light">
                <tr class="small text-muted text-uppercase">
                    <th class="ps-3" style="width: 60px;">SN</th>
                    <th style="width: 150px;">Symbol No</th>
                    <th>Student Name</th>
                    <th>Subject</th>
                    <th class="text-end pe-3">Score</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $sn = 1;
                while($row = $result->fetch_assoc()): 
                    $badge_class = ($sn == 1) ? 'bg-warning text-dark' : 'bg-success-subtle text-success';
                ?>
                <tr>
                    <td class="ps-3 fw-bold text-muted"><?= $sn ?></td>
                    <td class="fw-bold text-primary"><?= htmlspecialchars($row['symbol_no']) ?></td>
                    <td>
                        <div class="fw-bold text-dark"><?= htmlspecialchars($row['full_name']) ?></div>
                        <?php if($sn == 1): ?>
                            <span class="badge bg-warning text-dark border-0" style="font-size: 0.6rem;">
                                <i class="bi bi-trophy-fill"></i> OVERALL TOPPER
                            </span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="small fw-semibold"><?= htmlspecialchars($row['subject_name']) ?></div>
                        <code class="text-muted" style="font-size: 0.7rem;"><?= htmlspecialchars($row['subject_code']) ?></code>
                    </td>
                    <td class="text-end pe-3">
                        <span class="badge <?= $badge_class ?> border px-3 py-2 fs-6">
                            <?= number_format((float)$row['score'], 1) ?> / <?= $row['total'] ?>
                        </span>
                    </td>
                </tr>
                <?php $sn++; endwhile; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <div class="text-center py-5">
        <i class="bi bi-emoji-frown fs-2 text-muted"></i>
        <p class="text-muted mt-2">No records found for this selection.</p>
    </div>
<?php endif; ?>