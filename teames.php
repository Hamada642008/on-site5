<?php 
include('./configration/db.php');
include('./layouts/header.php');


$edit_team = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM teams WHERE id = ?");
    $stmt->execute([$id]);
    $edit_team = $stmt->fetch(PDO::FETCH_ASSOC);
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $team_name = htmlspecialchars($_POST['team_name']);

    if (isset($_GET['edit'])) {
        $id = $_GET['edit'];
        $stmt = $pdo->prepare("UPDATE teams SET class_name = ? WHERE id = ?");
        $stmt->execute([$team_name, $id]);
        header('Location: teames.php?success=updated');
    } else {
        $stmt = $pdo->prepare('INSERT INTO teams (class_name) VALUES (?)');
        $stmt->execute([$team_name]);
        header('Location: teames.php?success=added');
    }
    exit;
}


if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM teams WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: teames.php?success=deleted');
    exit;
}

?>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h2>Teams Management</h2>
    </div>
    <div class="card-body container">

        <!-- SUCCESS ALERT -->
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php
                    if ($_GET['success'] == 'added') echo "Team added successfully!";
                    if ($_GET['success'] == 'updated') echo "Team updated successfully!";
                    if ($_GET['success'] == 'deleted') echo "Team deleted successfully!";
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- FORM -->
        <form method="post" class="d-flex gap-2 mb-3">
            <input type="text" required name="team_name" class="form-control w-50" placeholder="Class Name" value="<?= $edit_team ? htmlspecialchars($edit_team['class_name']) : '' ?>">
            <button type="submit" class="btn btn-success">
                <?= isset($_GET['edit']) ? 'Update Team' : 'Add Team' ?>
            </button>
            <?php if(isset($_GET['edit'])): ?>
                <a href="teames.php" class="btn btn-secondary">Cancel</a>
            <?php endif; ?>
        </form>

        <!-- TEAMS TABLE -->
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Class</th>
                    <th>Points</th>
                    <th>Goals For</th>
                    <th>Goals Against</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    $stmt_sel = $pdo->query('SELECT * FROM teams');
                    $data = $stmt_sel->fetchAll(PDO::FETCH_ASSOC);
                    foreach($data as $team):
                ?>
                <tr>
                    <td><?= htmlspecialchars($team['class_name']) ?></td>
                    <td><?= htmlspecialchars($team['points']) ?></td>
                    <td><?= htmlspecialchars($team['goals_scored']) ?></td>
                    <td><?= htmlspecialchars($team['goals_conceded']) ?></td>
                    <td>
                        <a href="?edit=<?= $team['id'] ?>" class="btn btn-warning">Edit</a>
                        <a href="?delete=<?= $team['id'] ?>" onclick="return confirm('Are you sure?')" class="btn btn-danger">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>


<script>
setTimeout(() => {
    const alert = document.querySelector('.alert');
    if (alert) alert.remove();
}, 2000);
</script>

<?php include('./layouts/footer.php'); ?>