<?php 
include('./configration/db.php');
include('./layouts/header.php');

$success_msg = null;


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();

        $team1_id = $_POST['team1_id'];
        $team2_id = $_POST['team2_id'];
        $score1 = $_POST['score1'];
        $score2 = $_POST['score2'];
        $match_date = $_POST['match_date'];

        
        $stmt = $pdo->prepare('INSERT INTO matches (team1_id, team2_id, team1_goals, team2_goals, match_date) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$team1_id, $team2_id, $score1, $score2, $match_date]);

        
        $stmt2 = $pdo->prepare('UPDATE teams SET points = points + ?, goals_scored = goals_scored + ?, goals_conceded = goals_conceded + ? WHERE id = ?');
        if ($score1 > $score2) {
            $stmt2->execute([3, $score1, $score2, $team1_id]);
            $stmt2->execute([0, $score2, $score1, $team2_id]);
        } elseif ($score1 < $score2) {
            $stmt2->execute([0, $score1, $score2, $team1_id]);
            $stmt2->execute([3, $score2, $score1, $team2_id]);
        } else {
            $stmt2->execute([1, $score1, $score2, $team1_id]);
            $stmt2->execute([1, $score2, $score1, $team2_id]);
        }

        $pdo->commit();

        $success_msg = "Match result added successfully!";
    } catch (\Throwable $th) {
        $pdo->rollBack();
        throw $th;
    }
}


$sql_sel_1 = 'SELECT * FROM teams';
$stmt_sel_1 = $pdo->query($sql_sel_1);
$teams = $stmt_sel_1->fetchAll(PDO::FETCH_ASSOC);

$sql_sel_2 = 'SELECT m.*, t1.class_name AS team1, t2.class_name AS team2  FROM matches m JOIN teams t1 ON m.team1_id = t1.id JOIN teams t2 ON m.team2_id = t2.id ORDER BY m.match_date DESC';
$stmt_sel_2 = $pdo->query($sql_sel_2);
$matches = $stmt_sel_2->fetchAll();
?>

<div class="container">
    <div class="card-header bg-primary text-white mb-2">
        <h2>Add Match Result</h2>
    </div>

    
    <?php if($success_msg): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $success_msg ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    
    <div class="card mb-3">
        <div class="card-body">
            <form method="post">
                <div class="d-flex flex-lg-row flex-column gap-2 container">
                    <select class="form-select" required name="team1_id">
                        <option value="">Select Team 1</option>
                        <?php foreach($teams as $team): ?>
                            <option value="<?= $team['id'] ?>"><?= htmlspecialchars($team['class_name']) ?></option>
                        <?php endforeach; ?>
                    </select>

                    <input required class="form-control" min="0" value="0" type="number" name="score1">
                    <input required class="form-control" min="0" value="0" type="number" name="score2">

                    <select required class="form-select" name="team2_id">
                        <option value="">Select Team 2</option>
                        <?php foreach($teams as $team): ?>
                            <option value="<?= $team['id'] ?>"><?= htmlspecialchars($team['class_name']) ?></option>
                        <?php endforeach; ?>
                    </select>

                    <input required class="form-control" type="datetime-local" name="match_date">
                    <button type="submit" class="btn btn-success">Save</button>
                </div>
            </form>
        </div>
    </div>

    
    <div class="card-body">
        <table class="table table-striped">
            <tr>
                <th>Team 1</th>
                <th>Score 1</th>
                <th>Score 2</th>
                <th>Team 2</th>
                <th>Date</th>
            </tr>
            <?php foreach($matches as $match): ?>
                <tr>
                    <td><?= htmlspecialchars($match['team1']) ?></td>
                    <td><?= htmlspecialchars($match['team1_goals']) ?></td>
                    <td><?= htmlspecialchars($match['team2_goals']) ?></td>
                    <td><?= htmlspecialchars($match['team2']) ?></td>
                    <td><?= htmlspecialchars($match['match_date']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>


<script>
setTimeout(() => {
    const alert = document.querySelector('.alert');
    if(alert) alert.remove();
}, 2000);
</script>

<?php include('./layouts/footer.php'); ?>