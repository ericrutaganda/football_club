<?php
$dashboardStats = $isManager
    ? [
        ['label'=>'Squad players','value'=>$stats['players'],'note'=>'Registered players'],
        ['label'=>'Staff members','value'=>$stats['staff'],'note'=>'Staff accounts'],
        ['label'=>'Upcoming matches','value'=>$stats['upcoming'],'note'=>'Scheduled fixtures'],
        ['label'=>'Completed matches','value'=>$stats['completed'],'note'=>'Results recorded'],
        ['label'=>'Training sessions','value'=>$stats['trainings'],'note'=>'All sessions']
    ]
    : [
        ['label'=>'Squad players','value'=>$stats['players'],'note'=>'Players on the roster'],
        ['label'=>'Upcoming matches','value'=>$stats['upcoming'],'note'=>'Next fixtures'],
        ['label'=>'Completed matches','value'=>$stats['completed'],'note'=>'Results recorded'],
        ['label'=>'Upcoming training','value'=>$stats['upcomingTrainings'],'note'=>'Sessions scheduled']
    ];
?>
<section class="dashboard-intro">
    <div>
        <span class="eyebrow"><?= $isManager ? 'MANAGER WORKSPACE' : 'STAFF WORKSPACE' ?></span>
        <h2><?= $isManager ? 'Run the club with clarity' : 'Your team at a glance' ?></h2>
        <p><?= $isManager
            ? 'A clear overview of your squad, staff and upcoming club activity.'
            : 'Keep up with the squad, fixtures and the next training sessions.' ?></p>
    </div>
    <div class="dashboard-date">
        <span class="eyebrow">TODAY</span>
        <strong><?= e(date('D, j M Y')) ?></strong>
    </div>
</section>

<section class="quick-actions" aria-label="<?= $isManager ? 'Manager shortcuts' : 'Staff shortcuts' ?>">
    <?php if($isManager): ?>
        <a class="action-card" href="index.php?route=users">
            <span class="action-label">PEOPLE</span><strong>Manage staff</strong><span>Update staff accounts and access</span>
        </a>
        <a class="action-card" href="index.php?route=players/form">
            <span class="action-label">SQUAD</span><strong>Add a player</strong><span>Keep the player roster up to date</span>
        </a>
        <a class="action-card" href="index.php?route=matches/form">
            <span class="action-label">FIXTURES</span><strong>Schedule a match</strong><span>Plan the club's next fixture</span>
        </a>
        <a class="action-card" href="index.php?route=trainings/form">
            <span class="action-label">DEVELOPMENT</span><strong>Add training</strong><span>Set the next team session</span>
        </a>
    <?php else: ?>
        <a class="action-card" href="index.php?route=players">
            <span class="action-label">SQUAD</span><strong>View players</strong><span>Browse the team roster</span>
        </a>
        <a class="action-card" href="index.php?route=matches">
            <span class="action-label">FIXTURES</span><strong>View matches</strong><span>Check upcoming and past results</span>
        </a>
        <a class="action-card" href="index.php?route=trainings">
            <span class="action-label">DEVELOPMENT</span><strong>Training schedule</strong><span>Review sessions and record attendance</span>
        </a>
    <?php endif; ?>
</section>

<section class="stats-grid" aria-label="Club statistics">
    <?php foreach($dashboardStats as $stat): ?>
        <article class="stat-card">
            <span class="stat-label"><?= e($stat['label']) ?></span>
            <strong><?= e($stat['value']) ?></strong>
            <span class="stat-note"><?= e($stat['note']) ?></span>
        </article>
    <?php endforeach; ?>
</section>

<div class="dashboard-columns">
    <section class="panel">
        <div class="panel-head">
            <div><span class="eyebrow">FIXTURES</span><h2>Upcoming matches</h2></div>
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

    <?php if($isManager): ?>
        <section class="panel">
            <div class="panel-head"><div><span class="eyebrow">RECENT ACTIVITY</span><h2>Club updates</h2></div></div>
            <?php if(!$activity): ?>
                <p class="empty">No recent activity to show.</p>
            <?php else: ?>
                <div class="activity-list">
                    <?php foreach($activity as $item): ?>
                        <div class="activity-item">
                            <span><?= e($item['activity']) ?><small class="muted"> by <?= e($item['actor_username']) ?></small></span>
                            <time><?= e(date('d M Y H:i',strtotime($item['created_at']))) ?></time>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    <?php else: ?>
        <section class="panel">
            <div class="panel-head">
                <div><span class="eyebrow">TEAM DEVELOPMENT</span><h2>Next training sessions</h2></div>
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