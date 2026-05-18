<?php
session_start();

include("includes/db.php");
include("includes/header.php");

// ================================
// CREATE TABLE
// ================================

$conn->exec("
CREATE TABLE IF NOT EXISTS diet_schedule (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER,
    meal TEXT,
    notes TEXT,
    scheduled_time DATETIME,
    status TEXT DEFAULT 'Scheduled'
)
");

$msg = "";

// ================================
// GENERATE DIET PLAN
// ================================

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['action'])
    && $_POST['action'] === 'generate'
) {

    $height  = floatval($_POST['height'] ?? 0);
    $weight  = floatval($_POST['weight'] ?? 0);
    $activity = intval($_POST['activity_minutes'] ?? 0);

    $start_date = $_POST['start_date'] ?? date('Y-m-d');

    $break_time = $_POST['breakfast_time'] ?? '08:00';
    $lunch_time = $_POST['lunch_time'] ?? '13:00';
    $dinner_time = $_POST['dinner_time'] ?? '19:00';

    $days = 1;

    if ($height <= 0 || $weight <= 0) {

        $msg = "❌ Please enter valid details.";

    } else {

        // BMI
        $bmi = $weight / (($height / 100) * ($height / 100));

        // Calories
        $base_calories = $weight * 24;

        $activity_bonus = floor($activity / 30) * 200;

        $calories = $base_calories + $activity_bonus;

        if ($bmi >= 25) {
            $calories -= 500;
        }

        if ($bmi < 18.5) {
            $calories += 300;
        }

        $calories = max(1200, round($calories));

        // Meal Split
        $breakfast_cal = round($calories * 0.30);
        $lunch_cal     = round($calories * 0.40);
        $dinner_cal    = $calories - $breakfast_cal - $lunch_cal;

        $user_id = $_SESSION['user']['id'] ?? null;

        $insert = $conn->prepare("
            INSERT INTO diet_schedule
            (user_id, meal, notes, scheduled_time)
            VALUES (?, ?, ?, ?)
        ");

        $baseDate = new DateTime($start_date);

        for ($d = 0; $d < $days; $d++) {

            $currentDay = clone $baseDate;

            if ($d > 0) {
                $currentDay->modify("+{$d} days");
            }

            // Breakfast
            $bt = DateTime::createFromFormat(
                'Y-m-d H:i',
                $currentDay->format('Y-m-d') . ' ' . $break_time
            );

            $insert->execute([
                $user_id,
                'Breakfast',
                "{$breakfast_cal} kcal — Oats, Almonds, Fruits, Protein Shake",
                $bt->format('Y-m-d H:i:s')
            ]);

            // Lunch
            $lt = DateTime::createFromFormat(
                'Y-m-d H:i',
                $currentDay->format('Y-m-d') . ' ' . $lunch_time
            );

            $insert->execute([
                $user_id,
                'Lunch',
                "{$lunch_cal} kcal — Rice, Vegetables, Salad, Protein",
                $lt->format('Y-m-d H:i:s')
            ]);

            // Dinner
            $dt = DateTime::createFromFormat(
                'Y-m-d H:i',
                $currentDay->format('Y-m-d') . ' ' . $dinner_time
            );

            $insert->execute([
                $user_id,
                'Dinner',
                "{$dinner_cal} kcal — Soup, Tea, Light Meal",
                $dt->format('Y-m-d H:i:s')
            ]);
        }

        $msg = "✅ Diet Plan Generated Successfully | BMI: "
            . round($bmi, 1)
            . " | {$calories} kcal/day";
    }
}

// ================================
// UPDATE STATUS
// ================================

if (
    isset($_GET['action']) &&
    $_GET['action'] === 'update' &&
    isset($_GET['id']) &&
    isset($_GET['status'])
) {

    $id = (int) $_GET['id'];

    $status = in_array(
        $_GET['status'],
        ['Scheduled', 'Completed', 'Cancelled']
    )
        ? $_GET['status']
        : 'Scheduled';

    $stmt = $conn->prepare("
        UPDATE diet_schedule
        SET status = ?
        WHERE id = ?
    ");

    $stmt->execute([$status, $id]);

    header("Location: diet.php");

    exit;
}

// ================================
// FETCH SCHEDULES
// ================================

$show_all = isset($_GET['all']) && $_GET['all'] === '1';

if ($show_all) {

    $stmt = $conn->query("
        SELECT *
        FROM diet_schedule
        ORDER BY scheduled_time ASC
    ");

} else {

    $stmt = $conn->prepare("
        SELECT *
        FROM diet_schedule
        WHERE scheduled_time BETWEEN
        datetime('now')
        AND datetime('now', '+24 hours')
        ORDER BY scheduled_time ASC
    ");

    $stmt->execute();
}

$schedules = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ================================
// DAILY CALORIES
// ================================

$daily_totals = [];

foreach ($schedules as $row) {

    $date = substr($row['scheduled_time'], 0, 10);

    $cal = 0;

    if (preg_match('/(\d+)\s*kcal/i', $row['notes'], $m)) {
        $cal = intval($m[1]);
    }

    if (!isset($daily_totals[$date])) {
        $daily_totals[$date] = 0;
    }

    $daily_totals[$date] += $cal;
}

?>

<style>

body{
    background:#f3f6fb;
    font-family:Arial,sans-serif;
}

/* ============================= */
/* MAIN WRAPPER */
/* ============================= */

.diet-wrapper{
    width:95%;
    max-width:1400px;
    margin:40px auto;
}

.diet-title{
    text-align:center;
    font-size:42px;
    color:#1f2937;
    margin-bottom:30px;
}

/* ============================= */
/* MESSAGE */
/* ============================= */

.info-msg{
    background:#d1fae5;
    color:#065f46;
    padding:16px;
    border-radius:12px;
    margin-bottom:25px;
    font-weight:bold;
}

/* ============================= */
/* GRID */
/* ============================= */

.diet-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:30px;
}

/* ============================= */
/* CARD */
/* ============================= */

.diet-card{
    background:white;
    padding:28px;
    border-radius:20px;
    box-shadow:0 5px 18px rgba(0,0,0,0.08);
}

.diet-card h3{
    margin-bottom:22px;
    color:#111827;
}

/* ============================= */
/* FORM */
/* ============================= */

.form-group{
    margin-bottom:18px;
}

.form-group label{
    display:block;
    margin-bottom:8px;
    font-weight:bold;
    color:#374151;
}

.form-group input{
    width:100%;
    padding:14px;
    border-radius:12px;
    border:1px solid #d1d5db;
    font-size:15px;
}

.form-group input:focus{
    outline:none;
    border-color:#16a34a;
}

/* ============================= */
/* BUTTON */
/* ============================= */

.generate-btn{
    width:100%;
    padding:15px;
    border:none;
    border-radius:12px;
    background:linear-gradient(135deg,#16a34a,#22c55e);
    color:white;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

.generate-btn:hover{
    transform:translateY(-2px);
    background:linear-gradient(135deg,#15803d,#16a34a);
}

/* ============================= */
/* TOTAL BOX */
/* ============================= */

.total-box{
    background:#ecfdf5;
    padding:16px;
    border-radius:12px;
    margin-bottom:18px;
    color:#065f46;
    font-weight:bold;
}

/* ============================= */
/* MEAL CARD */
/* ============================= */

.meal-card{
    background:#f9fafb;
    padding:20px;
    border-radius:16px;
    margin-bottom:18px;
    border-left:6px solid #16a34a;
}

.meal-card h4{
    margin-bottom:10px;
    color:#111827;
}

.meal-card p{
    margin:8px 0;
    color:#4b5563;
    line-height:1.5;
}

/* ============================= */
/* STATUS */
/* ============================= */

.status{
    font-weight:bold;
}

.completed{
    color:#16a34a;
}

.cancelled{
    color:#dc2626;
}

.scheduled{
    color:#d97706;
}

/* ============================= */
/* ACTION BUTTONS */
/* ============================= */

.action-btn{
    display:inline-block;
    padding:10px 14px;
    border-radius:10px;
    text-decoration:none;
    color:white;
    margin-top:12px;
    margin-right:10px;
    font-size:14px;
    transition:0.3s;
}

.complete-btn{
    background:#16a34a;
}

.complete-btn:hover{
    background:#15803d;
}

.cancel-btn{
    background:#dc2626;
}

.cancel-btn:hover{
    background:#b91c1c;
}

/* ============================= */
/* LINK */
/* ============================= */

.show-link{
    text-decoration:none;
    color:#2563eb;
    font-weight:bold;
}

.show-link:hover{
    text-decoration:underline;
}

/* ============================= */
/* RESPONSIVE */
/* ============================= */

@media(max-width:900px){

    .diet-grid{
        grid-template-columns:1fr;
    }

    .diet-title{
        font-size:32px;
    }
}

</style>

<div class="diet-wrapper">

    <h1 class="diet-title">
        🥗 Smart Diet Planner
    </h1>

    <?php if ($msg): ?>

        <div class="info-msg">
            <?php echo htmlspecialchars($msg); ?>
        </div>

    <?php endif; ?>

    <div class="diet-grid">

        <!-- LEFT -->
        <div class="diet-card">

            <h3>Generate Your Diet Plan</h3>

            <form method="post">

                <input type="hidden" name="action" value="generate">

                <div class="form-group">
                    <label>Height (cm)</label>
                    <input type="number" name="height" step="0.1" required>
                </div>

                <div class="form-group">
                    <label>Weight (kg)</label>
                    <input type="number" name="weight" step="0.1" required>
                </div>

                <div class="form-group">
                    <label>Activity Minutes / Day</label>
                    <input type="number" name="activity_minutes" value="30">
                </div>

                <div class="form-group">
                    <label>Start Date</label>
                    <input type="date" name="start_date"
                        value="<?php echo date('Y-m-d'); ?>">
                </div>

                <div class="form-group">
                    <label>Breakfast Time</label>
                    <input type="time" name="breakfast_time" value="08:00">
                </div>

                <div class="form-group">
                    <label>Lunch Time</label>
                    <input type="time" name="lunch_time" value="13:00">
                </div>

                <div class="form-group">
                    <label>Dinner Time</label>
                    <input type="time" name="dinner_time" value="19:00">
                </div>

                <button class="generate-btn" type="submit">
                    🚀 Generate Plan
                </button>

            </form>

        </div>

        <!-- RIGHT -->
        <div class="diet-card">

            <h3>
                📅 Scheduled Meals
                <?php echo $show_all ? '(All)' : '(Next 24 Hours)'; ?>
            </h3>

            <p>
                <a href="diet.php?all=1" class="show-link">
                    Show All Meals
                </a>
            </p>

            <br>

            <?php if (!empty($daily_totals)): ?>

                <?php foreach ($daily_totals as $date => $total): ?>

                    <div class="total-box">
                        📆 <?php echo htmlspecialchars($date); ?>
                        — Total Calories:
                        <?php echo intval($total); ?> kcal
                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

            <?php if (empty($schedules)): ?>

                <p>❌ No meals scheduled.</p>

            <?php else: ?>

                <?php foreach ($schedules as $row): ?>

                    <div class="meal-card">

                        <h4>
                            🍽 <?php echo htmlspecialchars($row['meal']); ?>
                        </h4>

                        <p>
                            ⏰
                            <?php
                            $dt = new DateTime($row['scheduled_time']);
                            echo $dt->format('Y-m-d h:i A');
                            ?>
                        </p>

                        <p>
                            📝 <?php echo htmlspecialchars($row['notes']); ?>
                        </p>

                        <p class="status <?php echo strtolower($row['status']); ?>">
                            Status:
                            <?php echo htmlspecialchars($row['status']); ?>
                        </p>

                        <?php if ($row['status'] !== 'Completed'): ?>

                            <a
                                href="diet.php?action=update&id=<?php echo $row['id']; ?>&status=Completed"
                                class="action-btn complete-btn"
                            >
                                ✅ Complete
                            </a>

                        <?php endif; ?>

                        <?php if ($row['status'] !== 'Cancelled'): ?>

                            <a
                                href="diet.php?action=update&id=<?php echo $row['id']; ?>&status=Cancelled"
                                class="action-btn cancel-btn"
                            >
                                ❌ Cancel
                            </a>

                        <?php endif; ?>

                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>

    </div>

</div>

<?php include("includes/footer.php"); ?>