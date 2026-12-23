<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Akses data menu dan hak akses (tabel menus dan role_access_menu). */
class Rbac_model extends CI_Model {

	/** Menu sidebar yang boleh dibuka sebuah role, berurutan sesuai sort_order. */
	public function menus_for_role($role_id)
	{
		return $this->db
			->select('m.id, m.menu_name, m.url, m.icon, m.sort_order')
			->from('menus m')
			->join('role_access_menu ram', 'ram.menu_id = m.id')
			->where('ram.role_id', (int) $role_id)
			->where('m.is_active', 1)
			->order_by('m.sort_order', 'ASC')
			->get()->result();
	}

	/** Inti RBAC: apakah role boleh membuka segmen URL pertama ini? */
	public function has_access($role_id, $segment)
	{
		if ($segment === NULL || $segment === '')
		{
			$segment = 'dashboard';
		}
		$n = $this->db
			->from('menus m')
			->join('role_access_menu ram', 'ram.menu_id = m.id')
			->where('ram.role_id', (int) $role_id)
			->where('m.url', $segment)
			->where('m.is_active', 1)
			->count_all_results();
		return $n > 0;
	}

	public function all_menus()
	{
		return $this->db->order_by('sort_order', 'ASC')->get('menus')->result();
	}

	/** Daftar id menu yang dimiliki sebuah role. */
	public function menu_ids_for_role($role_id)
	{
		$rows = $this->db->select('menu_id')->where('role_id', (int) $role_id)->get('role_access_menu')->result();
		$ids = array();
		foreach ($rows as $r)
		{
			$ids[] = (int) $r->menu_id;
		}
		return $ids;
	}

	/** Matriks lengkap: array[role_id][menu_id] = TRUE. */
	public function matrix()
	{
		$m = array();
		foreach ($this->db->get('role_access_menu')->result() as $r)
		{
			$m[(int) $r->role_id][(int) $r->menu_id] = TRUE;
		}
		return $m;
	}

	/** Simpan hak akses sebuah role (ganti seluruhnya dalam satu transaksi). */
	public function save_access($role_id, $menu_ids)
	{
		$this->db->trans_start();
		$this->db->where('role_id', (int) $role_id)->delete('role_access_menu');
		foreach (array_unique($menu_ids) as $mid)
		{
			$this->db->insert('role_access_menu', array('role_id' => (int) $role_id, 'menu_id' => (int) $mid));
		}
		$this->db->trans_complete();
		return $this->db->trans_status();
	}
}
