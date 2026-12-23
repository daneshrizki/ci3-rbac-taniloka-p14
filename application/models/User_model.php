<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

	public function all_with_role()
	{
		return $this->db
			->select('u.*, r.role_name')
			->from('users u')
			->join('roles r', 'r.id = u.role_id')
			->order_by('u.id', 'ASC')
			->get()->result();
	}

	public function find($id)
	{
		return $this->db->where('id', (int) $id)->get('users')->row();
	}

	public function find_with_role($id)
	{
		return $this->db
			->select('u.*, r.role_name')
			->from('users u')
			->join('roles r', 'r.id = u.role_id')
			->where('u.id', (int) $id)
			->get()->row();
	}

	public function find_by_email($email)
	{
		return $this->db->where('email', $email)->get('users')->row();
	}

	public function email_exists($email, $except_id = 0)
	{
		$this->db->where('email', $email);
		if ($except_id)
		{
			$this->db->where('id !=', (int) $except_id);
		}
		return $this->db->count_all_results('users') > 0;
	}

	public function create($data)
	{
		$data['created_at'] = date('Y-m-d H:i:s');
		$this->db->insert('users', $data);
		return $this->db->insert_id();
	}

	public function update($id, $data)
	{
		return $this->db->where('id', (int) $id)->update('users', $data);
	}

	public function delete($id)
	{
		return $this->db->where('id', (int) $id)->delete('users');
	}

	public function touch_login($id)
	{
		$this->db->where('id', (int) $id)->update('users', array('last_login' => date('Y-m-d H:i:s')));
	}

	public function count_active()
	{
		return $this->db->where('is_active', 1)->count_all_results('users');
	}

	public function movement_count($id)
	{
		return $this->db->where('user_id', (int) $id)->count_all_results('stock_movements');
	}
}
