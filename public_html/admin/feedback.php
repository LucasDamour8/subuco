<?php
include '../includes/db.php';
$stmt = $pdo->query("SELECT * FROM interactions WHERE status = 'pending' ORDER BY created_at DESC");
?>
<h2>Interaction Moderation</h2>
<p>Approve or Hide visitor comments/questions here.</p>

<div class="feedback-list">
    <?php while($item = $stmt->fetch()): ?>
    <div style="background:#fff; padding:20px; border-radius:10px; margin-bottom:15px; border-left:5px solid #28a745;">
        <strong><?= $item['visitor_name'] ?></strong> 
        <small style="color:#888"><?= $item['type'] ?> - <?= $item['created_at'] ?></small>
        <p><?= $item['message'] ?></p>
        <button style="color:green; border:none; background:none; cursor:pointer;" onclick="action('approve', <?= $item['id'] ?>)">Approve</button>
        <button style="color:orange; border:none; background:none; cursor:pointer; margin-left:10px;" onclick="action('hide', <?= $item['id'] ?>)">Hide</button>
    </div>
    <?php endwhile; ?>
</div>

<script>
function action(type, id) {
    if(confirm('Change status to ' + type + '?')) {
        fetch('ajax/interaction_actions.php?id=' + id + '&status=' + type)
        .then(() => loadPage('feedback'));
    }
}
</script>