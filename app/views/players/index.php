<section class="panel">
    <div class="panel-head">
        <div><span class="eyebrow">SQUAD</span><h2>Player directory</h2></div>
        <?php if(is_manager()): ?><a class="btn" href="index.php?route=players/form">Add player</a><?php endif; ?>
    </div>
    <form class="filter-form" method="get" action="index.php">
        <input type="hidden" name="route" value="players">
        <label>Search players<input name="search" value="<?= e($search) ?>" placeholder="Player name"></label>
        <label>Position
            <select name="position">
                <option value="">All positions</option>
                <?php foreach(player_positions() as $option): ?>
                    <option value="<?= e($option) ?>" <?= $position === $option ? 'selected' : '' ?>><?= e($option) ?></option>
                <?php endforeach; ?>
                <optgroup label="Existing entries">
                    <?php foreach(legacy_player_positions() as $option): ?>
                        <option value="<?= e($option) ?>" <?= $position === $option ? 'selected' : '' ?>><?= e($option) ?></option>
                    <?php endforeach; ?>
                </optgroup>
            </select>
        </label>
        <button class="btn">Filter</button>
        <a class="text-link" href="index.php?route=players">Clear</a>
    </form>
    <?php if(!$players): ?>
        <p class="empty">No players match your search.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Player</th><th>Position</th><th>Jersey</th><th>Date of birth</th><th>Phone</th><th>Status</th><?php if(is_manager()): ?><th>Actions</th><?php endif; ?></tr>
                </thead>
                <tbody>
                    <?php foreach($players as $p): ?>
                        <tr>
                            <td><b><?= e($p['full_name']) ?></b></td>
                            <td><?= e($p['position']) ?></td>
                            <td>#<?= e($p['jersey_no']) ?></td>
                            <td><?= e($p['dob']) ?></td>
                            <td><?= e($p['phone']) ?></td>
                            <td><span class="status <?= e($p['status']) ?>"><?= e(ucfirst($p['status'])) ?></span></td>
                            <?php if(is_manager()): ?>
                                <td class="actions">
                                    <a href="index.php?route=players/form&id=<?= e($p['id']) ?>">Edit</a>
                                    <form method="post" action="index.php?route=players/delete" data-confirm="Delete this player?">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id" value="<?= e($p['id']) ?>">
                                        <button class="danger-link">Delete</button>
                                    </form>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>