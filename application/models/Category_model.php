<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Category_model extends CI_Model {

	public function all_with_counts()
	{
		return $this->db
			->select('c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) AS product_count', FALSE)
			->from('categories c')
			->order_by('c.category_name', 'ASC')
			->get()->result();
	}

	public function all()
	{
		return $this->db->order_by('category_name', 'ASC')->get('categories')->result();
	}

	public function find($id)
	{
		return $this->db->where('id', (int) $id)->get('categories')->row();
	}

	public function name_exists($name, $except_id = 0)
	{
		$this->db->where('category_name', $name);
		if ($except_id)
		{
			$this->db->where('id !=', (int) $except_id);
		}
		return $this->db->count_all_results('categories') > 0;
	}

	public function create($data)
	{
		$data['created_at'] = date('Y-m-d H:i:s');
		$this->db->insert('categories', $data);
		return $this->db->insert_id();
	}

	public function update($id, $data)
	{
		return $this->db->where('id', (int) $id)->update('categories', $data);
	}

	public function delete($id)
	{
		return $this->db->where('id', (int) $id)->delete('categories');
	}

	public function product_count($id)
	{
		return $this->db->where('category_id', (int) $id)->count_all_results('products');
	}
}
