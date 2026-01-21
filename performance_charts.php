<?php
// performance_insights.php

if (!isset($conn)) { die("Database connection failed."); }
if (!isset($teacher_id)) { die("Teacher ID not found."); }

/* ======================================================
   1. DATA FETCHING
====================================================== */
$query = "
    SELECT 
        r.semester_id,
        sm.subject_name,
        SUM(CASE WHEN r.ut_obtain >= r.ut_pass_marks THEN 1 ELSE 0 END) AS ut_pass,
        SUM(CASE WHEN r.ut_obtain < r.ut_pass_marks THEN 1 ELSE 0 END) AS ut_fail,
        SUM(CASE WHEN r.assessment_raw >= 8 THEN 1 ELSE 0 END) AS ass_pass,
        SUM(CASE WHEN r.assessment_raw < 8 THEN 1 ELSE 0 END) AS ass_fail,
        AVG(r.ut_obtain) AS avg_ut,
        AVG(r.assessment_raw) AS avg_ass
    FROM results r
    JOIN subjects_master sm ON r.subject_id = sm.id
    JOIN teacher_subjects ts ON ts.subject_map_id = sm.id
    WHERE ts.teacher_id = ?
    GROUP BY r.semester_id, sm.subject_name
    ORDER BY r.semester_id ASC, sm.subject_name ASC
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$result = $stmt->get_result();

$raw_data = [];
$semesters_list = [];
while ($row = $result->fetch_assoc()) {
    $raw_data[] = $row;
    if (!in_array($row['semester_id'], $semesters_list)) {
        $semesters_list[] = $row['semester_id'];
    }
}
$stmt->close();
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div class="d-flex align-items-center gap-3">
        <div id="dropdownContainer">
            <select id="typeSelector" class="form-select shadow-sm" style="width: 180px; border-radius: 8px;">
                <option value="ut">Unit Test (UT)</option>
                <option value="ass">Assessment</option>
            </select>
        </div>
        <div id="semFilterContainer" style="display: none;">
            <select id="semSelector" class="form-select shadow-sm border-primary" style="width: 180px; border-radius: 8px;">
                <option value="all">All Semesters</option>
                <?php foreach ($semesters_list as $sem): ?>
                    <option value="<?= $sem ?>">Semester <?= $sem ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    
    <button id="modeBtn" class="btn btn-primary shadow-sm px-4" style="border-radius: 8px;">
        <i id="modeIcon" class="bi bi-bar-chart-steps me-2"></i> 
        <span id="modeText">Compare Both Results</span>
    </button>
</div>

<div id="singleView" class="row g-4 mb-4">
    <div class="col-lg-5">
        <div class="content-card h-100 shadow-sm border-0" style="border-radius: 12px; background: #fff; padding: 20px;">
            <h6 class="fw-bold mb-4 text-primary text-uppercase small">Status Distribution</h6>
            <div style="height:230px;"><canvas id="pieChart"></canvas></div>
            <div class="d-flex justify-content-center gap-2 mt-3">
                <span class="badge bg-success px-3 py-2" id="passBadge">Pass: 0</span>
                <span class="badge bg-danger px-3 py-2" id="failBadge">Fail: 0</span>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="content-card h-100 shadow-sm border-0" style="border-radius: 12px; background: #fff; padding: 20px;">
            <h6 class="fw-bold mb-4 text-primary text-uppercase small">Semester Performance</h6>
            <div style="height:280px;"><canvas id="barChart"></canvas></div>
        </div>
    </div>
</div>

<div id="compareView" class="row g-4 mb-4" style="display: none;">
    <div class="col-12">
        <div class="content-card shadow-sm border-0" style="border-radius: 12px; background: #fff; padding: 25px;">
            <h6 class="fw-bold mb-4 text-primary small text-uppercase">Subject Comparison Breakdown</h6>
            <div style="height:320px;"><canvas id="subjectCompareChart"></canvas></div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="content-card shadow-sm border-0 text-center py-4" style="border-radius: 15px; background: #fff; border-left: 6px solid #3B82F6 !important;">
            <p class="text-muted mb-1 text-uppercase small fw-bold">UT Pass Rate</p>
            <h2 class="fw-bold mb-0" id="compUtPerc" style="color: #3B82F6;">0%</h2>
        </div>
    </div>
    <div class="col-md-6">
        <div class="content-card shadow-sm border-0 text-center py-4" style="border-radius: 15px; background: #fff; border-left: 6px solid #6366F1 !important;">
            <p class="text-muted mb-1 text-uppercase small fw-bold">Assessment Pass Rate</p>
            <h2 class="fw-bold mb-0" id="compAssPerc" style="color: #6366F1;">0%</h2>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const rawData = <?= json_encode($raw_data) ?>;
    let isComparison = false;
    let pieChart, barChart, subjectChart;

    function updateSingleView() {
        const type = document.getElementById('typeSelector').value;
        let semMap = {};
        let totalP = 0, totalF = 0;

        rawData.forEach(d => {
            let s = "Sem " + d.semester_id;
            if(!semMap[s]) semMap[s] = [];
            semMap[s].push(parseFloat(d['avg_' + type]));
            totalP += parseInt(d[type + '_pass']);
            totalF += parseInt(d[type + '_fail']);
        });

        const labels = Object.keys(semMap);
        const avgs = Object.keys(semMap).map(k => (semMap[k].reduce((a,b)=>a+b,0) / semMap[k].length).toFixed(2));

        if(pieChart) pieChart.destroy();
        pieChart = new Chart(document.getElementById('pieChart'), {
            type: 'doughnut',
            data: {
                labels: ['Pass', 'Fail'],
                datasets: [{ data: [totalP, totalF], backgroundColor: type==='ut'?['#22C55E','#EF4444']:['#3B82F6','#F59E0B'], borderWidth: 0 }]
            },
            options: { responsive: true, maintainAspectRatio: false, cutout: '75%' }
        });

        if(barChart) barChart.destroy();
        barChart = new Chart(document.getElementById('barChart'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{ label: 'Avg Score', data: avgs, backgroundColor: type==='ut'?'#3B82F6':'#6366F1', borderRadius: 6 }]
            },
            options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true, max: 100 } } }
        });

        document.getElementById('passBadge').innerText = `Pass: ${totalP}`;
        document.getElementById('failBadge').innerText = `Fail: ${totalF}`;
    }

    function updateComparisonMode() {
        const sem = document.getElementById('semSelector').value;
        let filtered = sem === 'all' ? rawData : rawData.filter(d => d.semester_id == sem);

        // Update Chart
        if(subjectChart) subjectChart.destroy();
        subjectChart = new Chart(document.getElementById('subjectCompareChart'), {
            type: 'bar',
            data: {
                labels: filtered.map(d => d.subject_name),
                datasets: [
                    { label: 'UT', data: filtered.map(d => d.avg_ut), backgroundColor: '#3B82F6', borderRadius: 4 },
                    { label: 'Assessment', data: filtered.map(d => d.avg_ass), backgroundColor: '#6366F1', borderRadius: 4 }
                ]
            },
            options: { 
                responsive: true, maintainAspectRatio: false,
                scales: { x: { ticks: { autoSkip: false, font: { size: 11 } } }, y: { beginAtZero: true, max: 100 } }
            }
        });

        // Update Percentages Dynamically
        let utP = 0, utF = 0, assP = 0, assF = 0;
        filtered.forEach(d => {
            utP += parseInt(d.ut_pass); utF += parseInt(d.ut_fail);
            assP += parseInt(d.ass_pass); assF += parseInt(d.ass_fail);
        });

        const utPerc = (utP + utF) > 0 ? ((utP / (utP + utF)) * 100).toFixed(1) : 0;
        const assPerc = (assP + assF) > 0 ? ((assP / (assP + assF)) * 100).toFixed(1) : 0;

        document.getElementById('compUtPerc').innerText = utPerc + '%';
        document.getElementById('compAssPerc').innerText = assPerc + '%';
    }

    const modeBtn = document.getElementById('modeBtn');
    modeBtn.addEventListener('click', () => {
        isComparison = !isComparison;
        document.getElementById('singleView').style.display = isComparison ? 'none' : 'flex';
        document.getElementById('compareView').style.display = isComparison ? 'flex' : 'none';
        document.getElementById('dropdownContainer').style.display = isComparison ? 'none' : 'block';
        document.getElementById('semFilterContainer').style.display = isComparison ? 'block' : 'none';
        
        if (isComparison) {
            modeBtn.classList.replace('btn-primary', 'btn-secondary');
            document.getElementById('modeText').innerText = "Exit Comparison";
            updateComparisonMode();
        } else {
            modeBtn.classList.replace('btn-secondary', 'btn-primary');
            document.getElementById('modeText').innerText = "Compare Both Results";
            updateSingleView();
        }
    });

    document.getElementById('typeSelector').addEventListener('change', updateSingleView);
    document.getElementById('semSelector').addEventListener('change', updateComparisonMode);
    updateSingleView();
});
</script>