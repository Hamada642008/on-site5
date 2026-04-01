<?php 
    include('./configration/db.php');
    include('./layouts/header.php');

    $stmt_sel = $pdo->query('SELECT t.*,
    (t.goals_scored - t.goals_conceded) AS goal_difference,
    (SELECT COUNT(*) FROM matches m WHERE (m.team1_id = t.id OR m.team2_id = t.id)) AS matches_played,
    (SELECT COUNT(*) FROM matches m WHERE ((m.team1_id = t.id AND m.team1_goals > m.team2_goals) OR (m.team2_id = t.id AND m.team2_goals > m.team1_goals))) AS wins,
    (SELECT COUNT(*) FROM matches m WHERE ((m.team1_id = t.id OR m.team2_id = t.id) AND m.team1_goals = m.team2_goals)) AS draws FROM teams t ORDER BY t.points DESC, goal_difference DESC, t.goals_scored DESC');
    $data = $stmt_sel->fetchAll(PDO::FETCH_ASSOC);

    

?>
<div class="card">
    <div class="card-header bg-primary text-white">
        <h2 >Tournament Standings</h2>
    </div>
    <div class="card-body container">
        <table class="table table-striped my-3">
            <tr class="table-dark">
                <th>#</th>
                <th>Team</th>
                <th>P</th>
                <th>W</th>
                <th>D</th>
                <th>L</th>
                <th>GF</th>
                <th>GA</th>
                <th>GD</th>
                <th>Pts</th>
            </tr>
            <?php 
                
                foreach($data as $team){

            ?>
            <tr>
                <td><?= $team['id'] ?></td>
                <td><?= $team['class_name'] ?></td>
                <td><?= $team['matches_played'] ?></td>
                <td><?= $team['wins'] ?></td>
                <td><?= $team['draws'] ?></td>
                <td><?= $team['matches_played'] - $team['wins'] - $team['draws'] ?></td>
                <td><?= $team['goals_scored'] ?></td>
                <td><?= $team['goals_conceded'] ?></td>
                <td><?= $team['goal_difference'] ?></td>
                <td><?= $team['points'] ?></td>
            </tr>
            <?php } ?>

        </table>
    </div>
    <div class=" card-footer">
        <h4>Legend:</h4>
        <span><strong>P</strong>: Played</span>
        <span><strong>W</strong>: Won</span>
        <span><strong>D</strong>: Drawn</span>
        <span><strong>L</strong>: Lost</span>
        <span><strong>GF</strong>: Goals For</span>
        <span><strong>GA</strong>: Goals Against</span>
        <span><strong>GD</strong>: Goal Difference</span>
        <span><strong>Pts</strong>: Points</span>
    </div>
</div>

<?php include('./layouts/footer.php'); ?>