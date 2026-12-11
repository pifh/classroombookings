<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Room occupancy statistics, comparable by room, month and period, where a
 * period is either a calendar year or a season (session).
 * Filters are passed in the query string so a given view can be bookmarked.
 *
 */
class Stats extends MY_Controller
{


	public function __construct()
	{
		parent::__construct();

		$this->require_logged_in();
		$this->require_permission(Permission::SETUP_SETTINGS);

		$this->load->model(['rooms_model', 'room_groups_model', 'stats_model']);

		$this->data['showtitle'] = lang('settings.stats');
	}


	public function index()
	{
		$this->data['title'] = lang('settings.stats');

		$all_rooms = $this->rooms_model->get_all() ?: [];
		$all_years = $this->stats_model->get_years();
		$sessions = $this->stats_model->get_sessions();

		// Filters (defaults: every room, seasons if any exist, the 3 most recent periods).
		$metric = ($this->input->get('metric') === 'count') ? 'count' : 'rate';

		$group_by = $this->input->get('group_by');
		if ( ! in_array($group_by, ['season', 'year'], true)) {
			$group_by = ! empty($sessions) ? 'season' : 'year';
		}
		$by_season = ($group_by === 'season');

		// Selectable periods: pkey => label (newest first).
		$all_periods = [];
		if ($by_season) {
			foreach ($sessions as $session_id => $session) $all_periods[$session_id] = $session['name'];
		} else {
			foreach ($all_years as $year) $all_periods[$year] = (string) $year;
		}

		$requested = array_map('intval', (array) $this->input->get($by_season ? 'sessions' : 'years'));
		$periods = array_values(array_intersect($requested, array_keys($all_periods)));
		if (empty($periods)) $periods = array_slice(array_keys($all_periods), 0, 3);

		// Chronological order (oldest first).
		if ($by_season) {
			usort($periods, fn($a, $b) => strcmp($sessions[$a]['date_start'], $sessions[$b]['date_start']));
		} else {
			sort($periods);
		}

		$rooms_by_id = [];
		foreach ($all_rooms as $room) $rooms_by_id[(int) $room->room_id] = $room;

		$room_ids = array_values(array_intersect(
			array_map('intval', (array) $this->input->get('room_ids')),
			array_keys($rooms_by_id)
		));
		if (empty($room_ids) && ! $this->input->get('room_ids')) {
			$room_ids = array_keys($rooms_by_id);
		}

		$detail_period = (int) $this->input->get('detail_period');
		if ( ! in_array($detail_period, $periods, true)) $detail_period = end($periods) ?: 0;

		// Calendar month rows, starting at the first month of the latest season so
		// that seasons read in their natural order (e.g. Sept to Aug).
		$first_month = 1;
		if ($by_season && ! empty($periods)) {
			$first_month = (int) substr($sessions[end($periods)]['date_start'], 5, 2);
		}
		$month_order = [];
		for ($i = 0; $i < 12; $i++) $month_order[] = (($first_month - 1 + $i) % 12) + 1;

		// cells[room_id][pkey][month number] => ['booked' => n, 'avail' => n]
		$cells = [];

		if ( ! empty($periods) && ! empty($room_ids)) {
			$selected_rooms = array_map(fn($id) => $rooms_by_id[$id], $room_ids);

			if ($by_season) {
				$from = min(array_map(fn($id) => $sessions[$id]['date_start'], $periods));
				$to = max(array_map(fn($id) => $sessions[$id]['date_end'], $periods));
			} else {
				$from = min($periods) . '-01-01';
				$to = max($periods) . '-12-31';
			}

			$booked = $this->stats_model->booked($room_ids, $from, $to);
			$avail = $this->stats_model->available($selected_rooms, $from, $to);

			// Map a (session, month) pair to the period it belongs to (or null).
			$pkey_for = function (int $session_id, string $ym) use ($by_season, $periods) {
				$pkey = $by_season ? $session_id : (int) substr($ym, 0, 4);
				return in_array($pkey, $periods, true) ? $pkey : null;
			};

			foreach ($room_ids as $room_id) {
				foreach ($periods as $pkey) {
					foreach (range(1, 12) as $month) {
						$cells[$room_id][$pkey][$month] = ['booked' => 0, 'avail' => 0];
					}
				}

				foreach (['booked' => $booked, 'avail' => $avail] as $field => $data) {
					foreach ($data[$room_id] ?? [] as $session_id => $months) {
						foreach ($months as $ym => $n) {
							$pkey = $pkey_for((int) $session_id, $ym);
							if ($pkey === null) continue;
							$cells[$room_id][$pkey][(int) substr($ym, 5, 2)][$field] += $n;
						}
					}
				}
			}
		}

		$sum = function (array $room_list, array $period_list, array $months_list) use ($cells) {
			$booked = 0;
			$avail = 0;
			foreach ($room_list as $room_id) {
				foreach ($period_list as $pkey) {
					foreach ($months_list as $month) {
						$cell = $cells[$room_id][$pkey][$month] ?? null;
						if ($cell) {
							$booked += $cell['booked'];
							$avail += $cell['avail'];
						}
					}
				}
			}
			return ['booked' => $booked, 'avail' => $avail];
		};

		$all_months = range(1, 12);

		$by_room = [];
		$by_room_period = [];
		foreach ($room_ids as $room_id) {
			$by_room[$room_id] = $sum([$room_id], $periods, $all_months);
			foreach ($periods as $pkey) {
				$by_room_period[$room_id][$pkey] = $sum([$room_id], [$pkey], $all_months);
			}
		}

		$by_period = [];
		foreach ($periods as $pkey) {
			$by_period[$pkey] = $sum($room_ids, [$pkey], $all_months);
		}

		$by_month_period = [];
		$by_month = [];
		foreach ($all_months as $month) {
			$by_month[$month] = $sum($room_ids, $periods, [$month]);
			foreach ($periods as $pkey) {
				$by_month_period[$month][$pkey] = $sum($room_ids, [$pkey], [$month]);
			}
		}

		$by_room_month = [];
		foreach ($room_ids as $room_id) {
			foreach ($all_months as $month) {
				$by_room_month[$room_id][$month] = $sum([$room_id], [$detail_period], [$month]);
			}
		}

		$this->data += [
			'metric' => $metric,
			'group_by' => $group_by,
			'by_season' => $by_season,
			'all_periods' => $all_periods,
			'periods' => $periods,
			'detail_period' => $detail_period,
			'month_order' => $month_order,
			'rooms_by_group' => $this->rooms_model->get_all_grouped(),
			'room_groups' => $this->room_groups_model->get_all(),
			'rooms_by_id' => $rooms_by_id,
			'room_ids' => $room_ids,
			'total' => $sum($room_ids, $periods, $all_months),
			'by_room' => $by_room,
			'by_room_period' => $by_room_period,
			'by_period' => $by_period,
			'by_month' => $by_month,
			'by_month_period' => $by_month_period,
			'by_room_month' => $by_room_month,
			'month_names' => $this->month_names(),
		];

		$this->data['body'] = $this->load->view('settings/stats', $this->data, TRUE);

		return $this->render();
	}


	/**
	 * Short localised month names, 1-12.
	 *
	 */
	private function month_names(): array
	{
		$formatter = new IntlDateFormatter($this->dates->get_locale(), IntlDateFormatter::NONE, IntlDateFormatter::NONE, null, null, 'LLL');

		$names = [];
		foreach (range(1, 12) as $month) {
			$names[$month] = $formatter->format(mktime(12, 0, 0, $month, 1, 2025));
		}

		return $names;
	}


}
