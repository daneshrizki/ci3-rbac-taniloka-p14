<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Role_model extends CI_Model {

	/** Semua role beserta jumlah user dan jumlah menu yang diizinkan. */
	public function all_with_counts()
	{
		return $this->db
			->select('r.*, (SELECT COUNT(*) FROM users u WHERE u.role_id = r.id) AS user_count, '
				.'(SELECT COUNT(*) FROM role_access_menu ram WHERE ram.role_id = r.id) AS menu_count', FALSE)
			->from('roles r')
			->order_by('r.id', 'ASC')
			->get()->result();
	}

	public function all()
	{
		return $this->db->order_by('id', 'ASC')->get('roles')->result();
	}

	public function find($id)
	{
		return $this->db->where('id', (int) $id)->get('roles')->row();
	}

	public function name_exists($name, $except_id = 0)
	{
		$this->db->where('role_name', $name);
		if ($except_id)
		{
			$this->db->where('id !=', (int) $except_id);
		}
		return $this->db->count_all_results('roles') > 0;
	}

	public function create($data)
	{
		$this->db->insert('roles', $data);
		return $this->db->insert_id();
	}

	public function update($id, $data)
	{
		return $this->db->where('id', (int) $id)->update('roles', $data);
	}

	public function delete($id)
	{
		return $this->db->where('id', (int) $id)->delete('roles');
	}

	public function user_count($id)
	{
		return $this->db->where('role_id', (int) $id)->count_all_results('users');
	}
}
