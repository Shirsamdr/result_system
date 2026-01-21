<?php
if (!isset($teacher_id)) { die("Teacher ID not found."); }
?>

<div class="content-card shadow-sm p-4 bg-white rounded-4 border-0 mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h6 class="fw-bold text-dark m-0 text-uppercase small">
                <i class="bi bi-award-fill text-warning me-2"></i> Toppers Hall Of Fame
            </h6>
            <small class="text-muted">Real-time topper insights </small>
        </div>

        <div class="d-flex gap-2">
            <select id="topperExamType" class="form-select form-select-sm shadow-sm" style="width: 130px;">
                <option value="ut">Unit Test</option>
                <option value="assessment">Assessment</option>
            </select>

            <select id="topperSemSelector" class="form-select form-select-sm shadow-sm" style="width: 160px;">
                <option value="assigned">All Semesters</option>
                <?php foreach ($semesters_list as $sem): ?>
                    <option value="<?= $sem ?>">Semester <?= $sem ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <div id="topperResultContainer">
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status"></div>
            <p class="mt-2 text-muted">Loading toppers...</p>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const examSelect = document.getElementById('topperExamType');
    const semSelect = document.getElementById('topperSemSelector');
    const container = document.getElementById('topperResultContainer');

    function loadToppers() {
        const exam = examSelect.value;
        const sem = semSelect.value;
        
        // Loading state
        container.style.opacity = '0.5';

        // Fetch API use garera refresh nagari data tanne
        fetch(`fetch_toppers.php?exam_type=${exam}&semester=${sem}`)
            .then(response => response.text())
            .then(data => {
                container.innerHTML = data;
                container.style.opacity = '1';
            })
            .catch(err => {
                container.innerHTML = '<p class="text-danger text-center">Error loading data.</p>';
            });
    }

    // Event Listeners for Dropdowns
    examSelect.addEventListener('change', loadToppers);
    semSelect.addEventListener('change', loadToppers);

    // Initial Load
    loadToppers();
});
</script>