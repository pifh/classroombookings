<?php
// Metric helpers. A "cell" is ['booked' => n, 'avail' => n].
$is_rate = ($metric === 'rate');

$value = function (array $c) use ($is_rate) {
	if ($is_rate) return ($c['avail'] > 0) ? ($c['booked'] / $c['avail'] * 100) : null;
	return $c['booked'];
};

$label = function (array $c) use ($is_rate, $value) {
	$v = $value($c);
	if ($v === null) return '–';
	return $is_rate ? number_format($v, 1, ',', '') . ' %' : (string) (int) $v;
};

$max_of = function (array $cells) use ($value) {
	$max = 0;
	foreach ($cells as $c) {
		$v = $value($c);
		if ($v !== null && $v > $max) $max = $v;
	}
	return $max;
};

// <td> with a heat-map background proportional to $max.
$heat_td = function (array $c, $max) use ($value, $label) {
	$v = $value($c);
	$alpha = ($v !== null && $max > 0) ? max(0.04, min(1, $v / $max)) : 0;
	$style = $alpha > 0
		? sprintf('background-color: rgba(43,62,80,%.2f); color: %s;', $alpha, $alpha > 0.5 ? '#fff' : '#222')
		: 'color: #999;';
	$title = sprintf('%d / %d', $c['booked'], $c['avail']);
	return sprintf('<td class="stats-num" style="%s" title="%s">%s</td>', $style, html_escape($title), html_escape($label($c)));
};

$room_name = fn($id) => html_escape($rooms_by_id[$id]->name ?? ('#' . $id));
?>

<style>
	.stats-filters fieldset { margin-bottom: 12px; }
	.stats-filters label.ni { margin-right: 14px; display: inline-block; }
	.stats-summary { display: flex; gap: 16px; margin: 16px 0; flex-wrap: wrap; }
	.stats-card { background: #f4f6f8; border-radius: 4px; padding: 12px 18px; min-width: 150px; }
	.stats-card .big { font-size: 24px; font-weight: bold; color: #2b3e50; }
	.stats-card .small { font-size: 12px; color: #666; }
	table.stats-table { border-collapse: collapse; margin-bottom: 24px; }
	table.stats-table th, table.stats-table td { padding: 5px 10px; border: 1px solid #e3e3e3; }
	table.stats-table th { background: #f4f6f8; text-align: left; }
	table.stats-table td.stats-num, table.stats-table th.stats-num { text-align: right; white-space: nowrap; }
	.stats-bar-track { background: #eceff2; width: 260px; height: 14px; border-radius: 2px; }
	.stats-bar { background: #2b3e50; height: 14px; border-radius: 2px; }
	.stats-help { color: #666; font-size: 12px; }
</style>

<p><?= lang('settings.stats.intro') ?></p>

<?php echo form_open(current_url(), ['method' => 'get', 'class' => 'stats-filters']); ?>

	<fieldset>
		<legend><?= lang('settings.stats.filter.group_by') ?></legend>
		<label class="ni"><input type="radio" name="group_by" value="season" <?= $by_season ? 'checked' : '' ?> onchange="this.form.submit()"> <?= lang('settings.stats.group_by.season') ?></label>
		<label class="ni"><input type="radio" name="group_by" value="year" <?= $by_season ? '' : 'checked' ?> onchange="this.form.submit()"> <?= lang('settings.stats.group_by.year') ?></label>
	</fieldset>

	<fieldset>
		<legend><?= lang($by_season ? 'settings.stats.filter.seasons' : 'settings.stats.filter.years') ?></legend>
		<?php foreach ($all_periods as $pkey => $plabel): ?>
			<label class="ni"><input type="checkbox" name="<?= $by_season ? 'sessions' : 'years' ?>[]" value="<?= (int) $pkey ?>" <?= in_array($pkey, $periods, true) ? 'checked' : '' ?>> <?= html_escape($plabel) ?></label>
		<?php endforeach; ?>
	</fieldset>

	<fieldset>
		<legend><?= lang('settings.stats.filter.metric') ?></legend>
		<label class="ni"><input type="radio" name="metric" value="rate" <?= $is_rate ? 'checked' : '' ?>> <?= lang('settings.stats.metric.rate') ?></label>
		<label class="ni"><input type="radio" name="metric" value="count" <?= $is_rate ? '' : 'checked' ?>> <?= lang('settings.stats.metric.count') ?></label>
	</fieldset>

	<fieldset>
		<legend>
			<?= lang('settings.stats.filter.rooms') ?>
			&nbsp;<a href="#" onclick="document.querySelectorAll('.stats-room').forEach(function(c){c.checked=true});return false;"><?= lang('settings.stats.select_all') ?></a>
			&nbsp;<a href="#" onclick="document.querySelectorAll('.stats-room').forEach(function(c){c.checked=false});return false;"><?= lang('settings.stats.select_none') ?></a>
		</legend>
		<?php foreach ($rooms_by_group as $group_key => $rooms): ?>
			<p>
				<strong><?= html_escape(($group_key !== 'ungrouped' && isset($room_groups[$group_key])) ? $room_groups[$group_key]->name : lang('room_group.rooms.ungrouped')) ?></strong><br>
				<?php foreach ($rooms as $room): ?>
					<label class="ni"><input type="checkbox" class="stats-room" name="room_ids[]" value="<?= (int) $room->room_id ?>" <?= in_array((int) $room->room_id, $room_ids, true) ? 'checked' : '' ?>> <?= html_escape($room->name) ?></label>
				<?php endforeach; ?>
			</p>
		<?php endforeach; ?>
	</fieldset>

	<?php if (count($periods) > 1): ?>
	<fieldset>
		<legend><?= lang('settings.stats.filter.detail_period') ?></legend>
		<select name="detail_period">
			<?php foreach ($periods as $pkey): ?>
				<option value="<?= (int) $pkey ?>" <?= ($pkey === $detail_period) ? 'selected' : '' ?>><?= html_escape($all_periods[$pkey]) ?></option>
			<?php endforeach; ?>
		</select>
	</fieldset>
	<?php endif; ?>

	<p><input type="submit" value="<?= html_escape(lang('settings.stats.apply')) ?>"></p>

<?php echo form_close(); ?>

<?php if (empty($room_ids) || empty($periods)): ?>

	<p class="hint"><?= lang('settings.stats.no_data') ?></p>

<?php else: ?>

	<div class="stats-summary">
		<div class="stats-card">
			<div class="big"><?= (int) $total['booked'] ?></div>
			<div class="small"><?= lang('settings.stats.summary.bookings') ?></div>
		</div>
		<div class="stats-card">
			<div class="big"><?= (int) $total['avail'] ?></div>
			<div class="small"><?= lang('settings.stats.summary.slots') ?></div>
		</div>
		<div class="stats-card">
			<div class="big"><?= html_escape($total['avail'] > 0 ? number_format($total['booked'] / $total['avail'] * 100, 1, ',', '') . ' %' : '–') ?></div>
			<div class="small"><?= lang('settings.stats.summary.rate') ?></div>
		</div>
	</div>

	<p class="stats-help"><?= lang('settings.stats.help') ?></p>

	<?php
	// ---- By room ---------------------------------------------------------
	$sorted_rooms = $room_ids;
	usort($sorted_rooms, function ($a, $b) use ($by_room, $value) {
		return ($value($by_room[$b]) ?? -1) <=> ($value($by_room[$a]) ?? -1);
	});
	$room_max = $max_of($by_room);
	?>
	<h3><?= lang('settings.stats.by_room') ?></h3>
	<table class="stats-table">
		<tr>
			<th><?= lang('settings.stats.col.room') ?></th>
			<th></th>
			<th class="stats-num"><?= lang('settings.stats.col.bookings') ?></th>
			<th class="stats-num"><?= lang('settings.stats.col.slots') ?></th>
			<th class="stats-num"><?= lang('settings.stats.col.rate') ?></th>
		</tr>
		<?php foreach ($sorted_rooms as $room_id): ?>
			<?php
			$c = $by_room[$room_id];
			$v = $value($c);
			$width = ($v !== null && $room_max > 0) ? round($v / $room_max * 100) : 0;
			$rate = $c['avail'] > 0 ? number_format($c['booked'] / $c['avail'] * 100, 1, ',', '') . ' %' : '–';
			?>
			<tr>
				<td><?= $room_name($room_id) ?></td>
				<td><div class="stats-bar-track"><div class="stats-bar" style="width: <?= $width ?>%"></div></div></td>
				<td class="stats-num"><?= (int) $c['booked'] ?></td>
				<td class="stats-num"><?= (int) $c['avail'] ?></td>
				<td class="stats-num"><?= html_escape($rate) ?></td>
			</tr>
		<?php endforeach; ?>
	</table>

	<?php
	// ---- By year (rooms x years) ----------------------------------------
	$year_cells = [];
	foreach ($by_room_period as $per_period) foreach ($per_period as $c) $year_cells[] = $c;
	$year_max = $max_of($year_cells);
	?>
	<h3><?= lang($by_season ? 'settings.stats.by_season' : 'settings.stats.by_year') ?></h3>
	<table class="stats-table">
		<tr>
			<th><?= lang('settings.stats.col.room') ?></th>
			<?php foreach ($periods as $pkey): ?><th class="stats-num"><?= html_escape($all_periods[$pkey]) ?></th><?php endforeach; ?>
			<th class="stats-num"><?= lang('settings.stats.col.total') ?></th>
		</tr>
		<?php foreach ($room_ids as $room_id): ?>
			<tr>
				<td><?= $room_name($room_id) ?></td>
				<?php foreach ($periods as $pkey): ?>
					<?= $heat_td($by_room_period[$room_id][$pkey], $year_max) ?>
				<?php endforeach; ?>
				<?= $heat_td($by_room[$room_id], $max_of($by_room)) ?>
			</tr>
		<?php endforeach; ?>
		<tr>
			<th><?= lang('settings.stats.col.total') ?></th>
			<?php foreach ($periods as $pkey): ?>
				<?= $heat_td($by_period[$pkey], $max_of($by_period)) ?>
			<?php endforeach; ?>
			<?= $heat_td($total, $max_of([$total])) ?>
		</tr>
	</table>

	<?php
	// ---- By month (months x years, all selected rooms) -------------------
	$month_cells = [];
	foreach ($by_month_period as $per_period) foreach ($per_period as $c) $month_cells[] = $c;
	$month_max = $max_of($month_cells);
	?>
	<h3><?= lang('settings.stats.by_month') ?></h3>
	<table class="stats-table">
		<tr>
			<th><?= lang('settings.stats.col.month') ?></th>
			<?php foreach ($periods as $pkey): ?><th class="stats-num"><?= html_escape($all_periods[$pkey]) ?></th><?php endforeach; ?>
			<?php if (count($periods) > 1): ?><th class="stats-num"><?= lang('settings.stats.col.total') ?></th><?php endif; ?>
		</tr>
		<?php foreach ($month_order as $month): ?>
			<tr>
				<td><?= html_escape($month_names[$month]) ?></td>
				<?php foreach ($periods as $pkey): ?>
					<?= $heat_td($by_month_period[$month][$pkey], $month_max) ?>
				<?php endforeach; ?>
				<?php if (count($periods) > 1): ?>
					<?= $heat_td($by_month[$month], $max_of($by_month)) ?>
				<?php endif; ?>
			</tr>
		<?php endforeach; ?>
	</table>

	<?php
	// ---- Room x month for the detail year ---------------------------------
	$rm_cells = [];
	foreach ($by_room_month as $per_month) foreach ($per_month as $c) $rm_cells[] = $c;
	$rm_max = $max_of($rm_cells);
	?>
	<h3><?= sprintf(lang('settings.stats.by_room_month'), html_escape($all_periods[$detail_period] ?? '')) ?></h3>
	<table class="stats-table">
		<tr>
			<th><?= lang('settings.stats.col.room') ?></th>
			<?php foreach ($month_order as $month): ?><th class="stats-num"><?= html_escape($month_names[$month]) ?></th><?php endforeach; ?>
		</tr>
		<?php foreach ($room_ids as $room_id): ?>
			<tr>
				<td><?= $room_name($room_id) ?></td>
				<?php foreach ($month_order as $month): ?>
					<?= $heat_td($by_room_month[$room_id][$month], $rm_max) ?>
				<?php endforeach; ?>
			</tr>
		<?php endforeach; ?>
	</table>

<?php endif; ?>
