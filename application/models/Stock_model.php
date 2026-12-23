<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Mutasi (riwayat) stok. Setiap perubahan stok produk selalu tercatat di sini. */
class Stock_model extends CI_Model {

	private function apply_filters($f)
	{
		if ( ! empty($f['product_id']))
		{
			$this->db->where('sm.product_id', (int) $f['product_id']);
		}
		if ( ! empty($f['type']) && in_array($f['type'], array('masuk', 'keluar', 'koreksi'), TRUE))
		{
			$this->db->where('sm.movement_type', $f['type']);
		}
	}

	public function count_filtered($f)
	{
		$this->db->from('stock_movements sm');
		$this->apply_filters($f);
		return $this->db->count_all_results();
	}

	public function search($f, $limit, $offset)
	{
		$this->db->select('sm.*, p.sku, p.product_name, p.unit, u.name AS user_name')
			->from('stock_movements sm')
			->join('products p', 'p.id = sm.product_id')
			->join('users u', 'u.id = sm.user_id');
		$this->apply_filters($f);
		return $this->db->order_by('sm.created_at', 'DESC')->order_by('sm.id', 'DESC')
			->limit((int) $limit, (int) $offset)->get()->result();
	}

	public function latest($limit = 6)
	{
		return $this->search(array(), $limit, 0);
	}

	/**
	 * Catat mutasi stok secara atomik: kunci baris produk, hitung stok baru,
	 * perbarui products.stock, dan simpan baris riwayat dalam satu transaksi.
	 *
	 * @return array array('ok' => bool, 'message' => string)
	 */
	public function record($product_id, $type, $qty, $note, $user_id)
	{
		$this->db->trans_start();

		$p = $this->db->query('SELECT id, stock FROM products WHERE id = ? FOR UPDATE', array((int) $product_id))->row();
		if ( ! $p)
		{
			$this->db->trans_complete();
			return array('ok' => FALSE, 'message' => 'Produk tidak ditemukan.');
		}

		$before = (int) $p->stock;
		if ($type === 'masuk')
		{
			$after = $before + $qty;
		}
		elseif ($type === 'keluar')
		{
			if ($qty > $before)
			{
				$this->db->trans_complete();
				return array('ok' => FALSE, 'message' => 'Stok tidak cukup. Stok saat ini '.$before.', jumlah keluar '.$qty.'.');
			}
			$after = $before - $qty;
		}
		else // koreksi: $qty adalah stok baru hasil penghitungan fisik
		{
			$after = $qty;
		}

		$this->db->where('id', (int) $product_id)->update('products', array('stock' => $after));
		$this->db->insert('stock_movements', array(
			'product_id'    => (int) $product_id,
			'user_id'       => (int) $user_id,
			'movement_type' => $type,
			'qty_change'    => $after - $before,
			'stock_before'  => $before,
			'stock_after'   => $after,
			'note'          => $note,
			'created_at'    => date('Y-m-d H:i:s'),
		));

		$this->db->trans_complete();
		if ($this->db->trans_status() === FALSE)
		{
			return array('ok' => FALSE, 'message' => 'Gagal menyimpan mutasi stok.');
		}
		return array('ok' => TRUE, 'message' => 'Mutasi stok tersimpan. Stok sekarang '.$after.'.', 'after' => $after);
	}
}
