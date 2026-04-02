<?php 
$pageTitle = "Home - School Tournament";
include 'includes/header.php'; 

$teamCount = $pdo->query("SELECT COUNT(*) FROM teams")->fetchColumn();
$matchCount = $pdo->query("SELECT COUNT(*) FROM matches")->fetchColumn();
$totalGoals = $pdo->query("SELECT SUM(goals_scored) FROM teams")->fetchColumn();
?>

<div class="row">
    <div class="col-md-12 mb-4">
        <div class="p-5 text-white bg-dark rounded-3 shadow">
            <h2>Welcome to School Tournament 2026</h2>
            <p>Track your class performance, check upcoming matches, and stay updated with the latest standings.</p>
            <a href="standings.php" class="btn btn-outline-light">View Leaderboard</a>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card text-center p-3 border-start border-primary border-5">
            <div class="card-body">
                <i class="fas fa-users fa-3x text-primary mb-3"></i>
                <h5 class="card-title">Participating Teams</h5>
                <h2 class="display-6 font-weight-bold"><?= $teamCount ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card text-center p-3 border-start border-success border-5">
            <div class="card-body">
                <i class="fas fa-handshake fa-3x text-success mb-3"></i>
                <h5 class="card-title">Matches Played</h5>
                <h2 class="display-6 font-weight-bold"><?= $matchCount ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card text-center p-3 border-start border-warning border-5">
            <div class="card-body">
                <i class="fas fa-futbol fa-3x text-warning mb-3"></i>
                <h5 class="card-title">Total Goals</h5>
                <h2 class="display-6 font-weight-bold"><?= $totalGoals ?: 0 ?></h2>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12 text-center">
        <h3>Quick Actions</h3>
        <hr class="w-25 mx-auto">
        <div class="mt-3">
            <a href="teams.php" class="btn btn-primary m-1">Manage Teams</a>
            <a href="matches.php" class="btn btn-success m-1">Record Match Result</a>
            <a href="schedule.php" class="btn btn-info m-1">Match Schedule</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>