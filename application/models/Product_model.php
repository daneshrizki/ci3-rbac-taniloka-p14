<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product_model extends CI_Model {

	/** Terapkan filter pencarian: q (nama/SKU), category_id, status (tersedia|kritis|habis). */
	private function apply_filters($f)
	{
		if ( ! empty($f['q']))
		{
			$this->db->group_start()
				->like('p.product_name', $f['q'])
				->or_like('p.sku', $f['q'])
				->group_end();
		}
		if ( ! empty($f['category_id']))
		{
			$this->db->where('p.category_id', (int) $f['category_id']);
		}
		if ( ! empty($f['status']))
		{
			if ($f['status'] === 'habis')
			{
				$this->db->where('p.stock <=', 0);
			}
			elseif ($f['status'] === 'kritis')
			{
				$this->db->where('p.stock >', 0)->where('p.stock <= p.min_stock', NULL, FALSE);
			}
			elseif ($f['status'] === 'tersedia')
			{
				$this->db->where('p.stock > p.min_stock', NULL, FALSE);
			}
		}
	}

	public function count_filtered($f)
	{
		$this->db->from('products p');
		$this->apply_filters($f);
		return $this->db->count_all_results();
	}

	public function search($f, $limit, $offset)
	{
		$this->db->select('p.*, c.category_name')
			->from('products p')
			->join('categories c', 'c.id = p.category_id');
		$this->apply_filters($f);
		return $this->db->order_by('p.product_name', 'ASC')->limit((int) $limit, (int) $offset)->get()->result();
	}

	public function all_simple()
	{
		return $this->db->select('id, sku, product_name, unit, stock')->order_by('product_name', 'ASC')->get('products')->result();
	}

	public function find($id)
	{
		return $this->db->select('p.*, c.category_name')
			->from('products p')
			->join('categories c', 'c.id = p.category_id')
			->where('p.id', (int) $id)->get()->row();
	}

	public function sku_exists($sku, $except_id = 0)
	{
		$this->db->where('sku', $sku);
		if ($except_id)
		{
			$this->db->where('id !=', (int) $except_id);
		}
		return $this->db->count_all_results('products') > 0;
	}

	public function create($data)
	{
		$data['created_at'] = date('Y-m-d H:i:s');
		$this->db->insert('products', $data);
		return $this->db->insert_id();
	}

	public function update($id, $data)
	{
		return $this->db->where('id', (int) $id)->update('products', $data);
	}

	public function delete($id)
	{
		return $this->db->where('id', (int) $id)->delete('products');
	}

	/** Ringkasan untuk dashboard. */
	public function summary()
	{
		$row = $this->db->query(
			'SELECT COUNT(*) AS total,
			        COALESCE(SUM(CASE WHEN stock <= 0 THEN 1 ELSE 0 END), 0) AS habis,
			        COALESCE(SUM(CASE WHEN stock > 0 AND stock <= min_stock THEN 1 ELSE 0 END), 0) AS kritis,
			        COALESCE(SUM(price * stock), 0) AS nilai
			   FROM products'
		)->row();
		return array(
			'total' => (int) $row->total,
			'habis' => (int) $row->habis,
			'kritis' => (int) $row->kritis,
			'nilai' => (float) $row->nilai,
		);
	}

	/** Produk yang perlu restok (stok <= minimum), paling sedikit lebih dulu. */
	public function restock_list($limit = 8)
	{
		return $this->db->select('p.*, c.category_name')
			->from('products p')
			->join('categories c', 'c.id = p.category_id')
			->where('p.stock <= p.min_stock', NULL, FALSE)
			->order_by('p.stock', 'ASC')->order_by('p.product_name', 'ASC')
			->limit((int) $limit)->get()->result();
	}

	/** Total stok per kategori untuk grafik. */
	public function stock_by_category()
	{
		return $this->db->query(
			'SELECT c.category_name, COALESCE(SUM(p.stock), 0) AS total_stock
			   FROM categories c LEFT JOIN products p ON p.category_id = c.id
			  GROUP BY c.id, c.category_name ORDER BY c.category_name'
		)->result();
	}
}
