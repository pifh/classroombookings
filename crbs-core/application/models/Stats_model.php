<?php
defined('BASEPATH') OR exit('No direct script access allowed');


/**
 * Room occupancy statistics.
 *
 * "Occupancy" for a room over a period = booked slots / available slots, where
 * an available slot is one bookable period on one non-holiday date inside a
 * session, according to the schedule applied to the room's group for that session.
 *
 */
class Stats_model extends CI_Model
{


	public function __construct()
	{
		parent::__construct();
		$this->load->model('bookings_model');
	}


	/**
	 * Years that have either bookings or session dates, newest first.
	 *
	 */
	public function get_years(): array
	{
		$sql = "SELECT y FROM (
					SELECT DISTINCT YEAR(`date`) AS y FROM bookings WHERE status = ?
					UNION
					SELECT DISTINCT YEAR(`date`) AS y FROM dates WHERE session_id IS NOT NULL
				) years
				WHERE y IS NOT NULL
				ORDER BY y DESC";

		$query = $this->db->query($sql, [Bookings_model::STATUS_BOOKED]);

		return array_map(fn($row) => (int) $row->y, $query->result());
	}


	/**
	 * Count of (non-cancelled) bookings per room per month.
	 *
	 * @return array [room_id => ['YYYY-MM' => count]]
	 */
	public function booked(array $room_ids, string $date_from, string $date_to): array
	{
		if (empty($room_ids)) return [];

		$this->db->reset_query();
		$this->db->select("b.room_id, DATE_FORMAT(b.date, '%Y-%m') AS ym, COUNT(*) AS n", FALSE);
		$this->db->from('bookings b');
		$this->db->where('b.status', Bookings_model::STATUS_BOOKED);
		$this->db->where('b.date >=', $date_from);
		$this->db->where('b.date <=', $date_to);
		$this->db->where_in('b.room_id', $room_ids);
		$this->db->group_by('b.room_id, ym', FALSE);

		$out = [];
		foreach ($this->db->get()->result() as $row) {
			$out[(int) $row->room_id][$row->ym] = (int) $row->n;
		}

		return $out;
	}


	/**
	 * Number of bookable slots per room per month.
	 *
	 * @param array $rooms Room rows (must have room_id and room_group_id)
	 * @return array [room_id => ['YYYY-MM' => slots]]
	 */
	public function available(array $rooms, string $date_from, string $date_to): array
	{
		if (empty($rooms)) return [];

		// Non-holiday dates in a session, counted per month and weekday.
		$this->db->reset_query();
		$this->db->select("d.session_id, DATE_FORMAT(d.date, '%Y-%m') AS ym, d.weekday, COUNT(*) AS n", FALSE);
		$this->db->from('dates d');
		$this->db->where('d.session_id IS NOT NULL', NULL, FALSE);
		$this->db->where('d.holiday_id IS NULL', NULL, FALSE);
		$this->db->where('d.date >=', $date_from);
		$this->db->where('d.date <=', $date_to);
		$this->db->group_by('d.session_id, ym, d.weekday', FALSE);

		$day_counts = [];
		foreach ($this->db->get()->result() as $row) {
			$day_counts[(int) $row->session_id][$row->ym][(int) $row->weekday] = (int) $row->n;
		}

		// Which schedule applies to each room group, per session.
		$schedule_for = [];
		foreach ($this->db->get('session_schedules')->result() as $row) {
			$schedule_for[(int) $row->session_id][(int) $row->room_group_id] = (int) $row->schedule_id;
		}

		// Bookable periods per schedule per weekday.
		$periods_per_day = [];
		$this->db->reset_query();
		$this->db->where('bookable', 1);
		foreach ($this->db->get('periods')->result() as $row) {
			foreach (range(1, 7) as $weekday) {
				if ( ! empty($row->{"day_{$weekday}"})) {
					$schedule_id = (int) $row->schedule_id;
					$periods_per_day[$schedule_id][$weekday] = ($periods_per_day[$schedule_id][$weekday] ?? 0) + 1;
				}
			}
		}

		$out = [];

		foreach ($rooms as $room) {
			$room_id = (int) $room->room_id;
			$group_id = (int) $room->room_group_id;
			$out[$room_id] = [];

			foreach ($day_counts as $session_id => $months) {
				$schedule_id = $schedule_for[$session_id][$group_id] ?? null;
				if ($schedule_id === null) continue;

				foreach ($months as $ym => $weekdays) {
					foreach ($weekdays as $weekday => $days) {
						$slots = $days * ($periods_per_day[$schedule_id][$weekday] ?? 0);
						if ($slots > 0) {
							$out[$room_id][$ym] = ($out[$room_id][$ym] ?? 0) + $slots;
						}
					}
				}
			}
		}

		return $out;
	}


}
