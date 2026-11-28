<?php
$dashboardStats = $isManager
    ? [
        ['label'=>'Players','value'=>$stats['players']],
        ['label'=>'Staff','value'=>$stats['staff']],
        ['label'=>'Upcoming matches','value'=>$stats['upcoming']],
        ['label'=>'Completed matches','value'=>$stats['completed']],
        ['label'=>'Training sessions','value'=>$stats['trainings']]
    ]
    : [
        ['label'=>'Players','value'=>$stats['players']],
        ['label'=>'Upcoming matches','value'=>$stats['upcoming']],
        ['label'=>'Completed matches','value'=>$stats['completed']],
        ['label'=>'Upcoming training','value'=>$stats['upcomingTrainings']]
    ];
?>
<?php if(!$isManager): ?>
    <section class="dashboard-intro">
        <div>
            <span class="eyebrow">STAFF WORKSPACE</span>
            <h2>Your team at a glance</h2>
            <p>Keep up with the squad, fixtures and the next training sessions.</p>
        </div>
        <div class="dashboard-date">
            <span class="eyebrow">TODAY</span>
            <strong><?= e(date('D, j M Y')) ?></strong>
        </div>
    </section>
<?php endif; ?>

<nav class="dashboard-actions" aria-label="<?= $isManager ? 'Manager actions' : 'Staff links' ?>">
    <?php if($isManager): ?>
        <a class="dashboard-action" href="index.php?route=users">Staff accounts</a>
        <a class="dashboard-action" href="index.php?route=players/form"><span aria-hidden="true">+</span>Add player</a>
        <a class="dashboard-action" href="index.php?route=matches/form"><span aria-hidden="true">+</span>Schedule match</a>
        <a class="dashboard-action" href="index.php?route=trainings/form"><span aria-hidden="true">+</span>Schedule training</a>
    <?php else: ?>
        <a class="dashboard-action" href="index.php?route=players">Player roster</a>
        <a class="dashboard-action" href="index.php?route=matches">Match schedule</a>
        <a class="dashboard-action" href="index.php?route=trainings">Training schedule</a>
    <?php endif; ?>
</nav>

<section class="stats-grid" aria-label="Club statistics">
    <?php foreach($dashboardStats as $stat): ?>
        <article class="stat-card">
            <span class="stat-label"><?= e($stat['label']) ?></span>
            <strong><?= e($stat['value']) ?></strong>
        </article>
    <?php endforeach; ?>
</section>

<div class="dashboard-columns<?= $isManager ? ' dashboard-columns-manager' : '' ?>">
    <section class="panel">
        <div class="panel-head">
            <div><h2>Upcoming matches</h2></div>
            <a class="text-link" href="index.php?route=matches">View all matches</a>
        </div>
        <?php if(!$upcoming): ?>
            <p class="empty">No upcoming matches scheduled yet.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Opponent</th><th>Date &amp; time</th><th>Venue</th><th>Competition</th></tr></thead>
                    <tbody>
                    <?php foreach($upcoming as $m): ?>
                        <tr>
                            <td><strong><?= e($m['opponent']) ?></strong></td>
                            <td><?= e(date('d M Y, H:i',strtotime($m['match_date']))) ?></td>
                            <td><?= e($m['venue']) ?></td>
                            <td><?= e($m['competition']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <?php if(!$isManager): ?>
        <section class="panel">
            <div class="panel-head">
                <div><h2>Next training sessions</h2></div>
                <a class="text-link" href="index.php?route=trainings">Full schedule</a>
            </div>
            <?php if(!$upcomingTrainings): ?>
                <p class="empty">No upcoming training sessions scheduled.</p>
            <?php else: ?>
                <div class="training-list">
                    <?php foreach($upcomingTrainings as $training): ?>
                        <article class="training-item">
                            <time class="date-tile" datetime="<?= e(date('Y-m-d\TH:i:s',strtotime($training['training_date']))) ?>">
                                <strong><?= e(date('d',strtotime($training['training_date']))) ?></strong>
                                <span><?= e(date('M',strtotime($training['training_date']))) ?></span>
                            </time>
                            <div>
                                <strong><?= e($training['title']) ?></strong>
                                <span><?= e(date('D, H:i',strtotime($training['training_date']))) ?> &middot; <?= e($training['location']) ?></span>
                                <span><?= e($training['focus_area']) ?></span>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</div>