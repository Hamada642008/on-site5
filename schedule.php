<?php 
include('./configration/db.php');
include('./layouts/header.php');


    $stmt_sel = $pdo->query('SELECT m.*, t1.class_name AS team1, t2.class_name AS team2  FROM matches m JOIN teams t1 ON m.team1_id = t1.id
    JOIN teams t2 ON m.team2_id = t2.id
    ORDER BY m.match_date DESC');
    $data = $stmt_sel->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h2 >Tournament Schedule</h2>
    </div>
    <div class="card-body container">

        <ul class="nav nav-tabs justify-content-center mb-5" role="tablist">
            <li class="nav-item" role="presentation">
                <a href="#upcoming" class="nav-link text-dark active" data-bs-toggle="tab" role="tab">Upcoming Matches</a>
            </li>
            <li class="nav-item" role="presentation">
                <a href="#recent" class="nav-link text-primary" data-bs-toggle="tab" role="tab">Recent results</a>
            </li>
        </ul>
        <div class="tab-content mt-5 mb-5">
            <div class="tab-pane active" id="upcoming">
                <div class=" alert-primary alert"><p>No upcoming matches scheduled.</p></div>
            </div>
            <div class="tab-pane" id="recent">
                <div class="row card">
                    <?php 
                        foreach($data as $match){
                    ?>
                    <div class="col-lg-6">
                    
                    <span><?= htmlspecialchars($match['team1']) ?></span>
                    <span class="bg-primary badge"><?= htmlspecialchars($match['team1_goals']) ?></span>
                    -
                    <span class="bg-primary badge"><?= htmlspecialchars($match['team2_goals']) ?></span>
                    <span><?= htmlspecialchars($match['team2']) ?></span>
                    </div>
                    <div class="col-lg-6 ms-auto">
                        <div>
                            <p><?= htmlspecialchars(date('D, M j', strtotime($match['match_date']))) ?></p>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
        <!-- <table class="table table-striped my-3">
            <tr class="table-dark">
                <th>#</th>
                <th>Team 1</th>
                <th>Score</th>
                <th>Team 2</th>
                <th>Date</th>
            </tr>
            
            <tr>
                <td><?= $match['id'] ?></td>
                <td><?= htmlspecialchars($match['team1']) ?></td>
                <td><?= htmlspecialchars($match['team1_goals']) ?> - <?= htmlspecialchars($match['team2_goals']) ?></td>
                <td><?= htmlspecialchars($match['team2']) ?></td>
                <td><?= date('Y-m-d H:i', strtotime($match['match_date'])) ?></td>
            </tr>
            
        </table> -->
    </div>
    <div class=" card-footer">
        <h4>Note:</h4>
        <p>The schedule is subject to change based on team availability and other factors. Please check back regularly for updates.</p>
</div>



<?php include('./layouts/footer.php'); ?>