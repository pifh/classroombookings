<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Room occupancy statistics, comparable by room, month and year.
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

		// Filters (defaults: every room, the 3 most recent years).
		$metric = ($this->input->get('metric') === 'count') ? 'count' : 'rate';

		$years = array_values(array_intersect(
			array_map('intval', (array) $this->input->get('years')),
			$all_years
		));
		if (empty($years)) $years = array_slice($all_years, 0, 3);
		sort($years);

		$rooms_by_id = [];
		foreach ($all_rooms as $room) $rooms_by_id[(int) $room->room_id] = $room;

		$room_ids = array_values(array_intersect(
			array_map('intval', (array) $this->input->get('room_ids')),
			array_keys($rooms_by_id)
		));
		if (empty($room_ids) && ! $this->input->get('room_ids')) {
			$room_ids = array_keys($rooms_by_id);
		}

		$detail_year = (int) $this->input->get('detail_year');
		if ( ! in_array($detail_year, $years, true)) $detail_year = end($years) ?: 0;

		// Per room, per month cells: [room_id]['YYYY-MM'] => ['booked' => n, 'avail' => n]
		$cells = [];

		if ( ! empty($years) && ! empty($room_ids)) {
			$selected_rooms = array_map(fn($id) => $rooms_by_id[$id], $room_ids);
			$from = min($years) . '-01-01';
			$to = max($years) . '-12-31';

			$booked = $this->stats_model->booked($room_ids, $from, $to);
			$avail = $this->stats_model->available($selected_rooms, $from, $to);

			foreach ($room_ids as $room_id) {
				foreach ($years as $year) {
					foreach (range(1, 12) as $month) {
						$ym = sprintf('%04d-%02d', $year, $month);
						$cells[$room_id][$ym] = [
							'booked' => $booked[$room_id][$ym] ?? 0,
							'avail' => $avail[$room_id][$ym] ?? 0,
						];
					}
				}
			}
		}

		$sum = function (array $room_list, array $years_list, array $months_list) use ($cells) {
			$booked = 0;
			$avail = 0;
			foreach ($room_list as $room_id) {
				foreach ($years_list as $year) {
					foreach ($months_list as $month) {
						$cell = $cells[$room_id][sprintf('%04d-%02d', $year, $month)] ?? null;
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
		$by_room_year = [];
		foreach ($room_ids as $room_id) {
			$by_room[$room_id] = $sum([$room_id], $years, $all_months);
			foreach ($years as $year) {
				$by_room_year[$room_id][$year] = $sum([$room_id], [$year], $all_months);
			}
		}

		$by_year = [];
		foreach ($years as $year) {
			$by_year[$year] = $sum($room_ids, [$year], $all_months);
		}

		$by_month_year = [];
		$by_month = [];
		foreach ($all_months as $month) {
			$by_month[$month] = $sum($room_ids, $years, [$month]);
			foreach ($years as $year) {
				$by_month_year[$month][$year] = $sum($room_ids, [$year], [$month]);
			}
		}

		$by_room_month = [];
		foreach ($room_ids as $room_id) {
			foreach ($all_months as $month) {
				$by_room_month[$room_id][$month] = $sum([$room_id], [$detail_year], [$month]);
			}
		}

		$this->data += [
			'metric' => $metric,
			'all_years' => $all_years,
			'years' => $years,
			'detail_year' => $detail_year,
			'rooms_by_group' => $this->rooms_model->get_all_grouped(),
			'room_groups' => $this->room_groups_model->get_all(),
			'rooms_by_id' => $rooms_by_id,
			'room_ids' => $room_ids,
			'total' => $sum($room_ids, $years, $all_months),
			'by_room' => $by_room,
			'by_room_year' => $by_room_year,
			'by_year' => $by_year,
			'by_month' => $by_month,
			'by_month_year' => $by_month_year,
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
