<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Data Produk (master data).
 * Menu ini dibuka untuk Administrator dan Operator (lihat tabel role_access_menu), tetapi
 * tambah / ubah / hapus produk hanya untuk Administrator. Operator hanya melihat daftar
 * dan mencatat perubahan stok lewat menu Mutasi Stok.
 */
class Produk extends Secure_Controller {

	private $units = array('kg', 'liter', 'sak', 'pak', 'botol', 'pcs', 'unit');

	public function __construct()
	{
		parent::__construct();
		$this->load->model(array('Product_model', 'Category_model', 'Stock_model'));
		$this->load->library('pagination');
	}

	public function index()
	{
		$per_page = 10;
		$filters = array(
			'q'           => trim((string) $this->input->get('q', TRUE)),
			'category_id' => (int) $this->input->get('category_id'),
			'status'      => (string) $this->input->get('status', TRUE),
		);
		if ( ! in_array($filters['status'], array('tersedia', 'kritis', 'habis'), TRUE))
		{
			$filters['status'] = '';
		}
		$page = max(1, (int) $this->input->get('page'));
		$total = $this->Product_model->count_filtered($filters);

		$this->pagination->initialize(array(
			'base_url'             => site_url('produk'),
			'total_rows'           => $total,
			'per_page'             => $per_page,
			'page_query_string'    => TRUE,
			'use_page_numbers'     => TRUE,
			'query_string_segment' => 'page',
			'reuse_query_string'   => TRUE,
			'full_tag_open'        => '<ul class="pagination pagination-sm mb-0 justify-content-end">',
			'full_tag_close'       => '</ul>',
			'num_tag_open'         => '<li class="page-item">',
			'num_tag_close'        => '</li>',
			'cur_tag_open'         => '<li class="page-item active"><a class="page-link" href="#">',
			'cur_tag_close'        => '</a></li>',
			'next_tag_open'        => '<li class="page-item">',
			'next_tag_close'       => '</li>',
			'prev_tag_open'        => '<li class="page-item">',
			'prev_tag_close'       => '</li>',
			'first_link'           => FALSE,
			'last_link'            => FALSE,
			'next_link'            => '&raquo;',
			'prev_link'            => '&laquo;',
			'attributes'           => array('class' => 'page-link'),
		));

		$this->render('produk/index', array(
			'page_title' => 'Data Produk',
			'crumb'      => 'Data Produk',
			'products'   => $this->Product_model->search($filters, $per_page, ($page - 1) * $per_page),
			'categories' => $this->Category_model->all(),
			'filters'    => $filters,
			'total'      => $total,
			'pagination' => $this->pagination->create_links(),
			'can_write'  => is_admin(),
		));
	}

	public function create()
	{
		$this->require_admin();
		$this->render('produk/form', array(
			'page_title' => 'Tambah Produk', 'crumb' => 'Data Produk', 'product' => NULL,
			'categories' => $this->Category_model->all(), 'units' => $this->units,
		));
	}

	public function store()
	{
		$this->require_admin();
		$this->require_post();
		if ( ! $this->validate_product(0, TRUE))
		{
			return $this->create();
		}
		$id = $this->Product_model->create(array(
			'category_id'  => (int) $this->input->post('category_id'),
			'sku'          => strtoupper($this->input->post('sku', TRUE)),
			'product_name' => $this->input->post('product_name', TRUE),
			'unit'         => $this->input->post('unit', TRUE),
			'price'        => (float) $this->input->post('price'),
			'stock'        => 0,
			'min_stock'    => (int) $this->input->post('min_stock'),
		));
		$initial = (int) $this->input->post('stock');
		if ($initial > 0)
		{
			$this->Stock_model->record($id, 'masuk', $initial, 'Stok awal produk', $this->me['id']);
		}
		$this->flash('success', 'Produk berhasil ditambahkan.');
		redirect('produk');
	}

	public function edit($id = 0)
	{
		$this->require_admin();
		$product = $this->Product_model->find($id);
		if ( ! $product)
		{
			show_404();
		}
		$this->render('produk/form', array(
			'page_title' => 'Ubah Produk', 'crumb' => 'Data Produk', 'product' => $product,
			'categories' => $this->Category_model->all(), 'units' => $this->units,
		));
	}

	public function update($id = 0)
	{
		$this->require_admin();
		$this->require_post();
		$product = $this->Product_model->find($id);
		if ( ! $product)
		{
			show_404();
		}
		if ( ! $this->validate_product($product->id, FALSE))
		{
			return $this->edit($product->id);
		}
		$this->Product_model->update($product->id, array(
			'category_id'  => (int) $this->input->post('category_id'),
			'sku'          => strtoupper($this->input->post('sku', TRUE)),
			'product_name' => $this->input->post('product_name', TRUE),
			'unit'         => $this->input->post('unit', TRUE),
			'price'        => (float) $this->input->post('price'),
			'min_stock'    => (int) $this->input->post('min_stock'),
		));
		$this->flash('success', 'Produk berhasil diperbarui.');
		redirect('produk');
	}

	public function delete($id = 0)
	{
		$this->require_admin();
		$this->require_post();
		$product = $this->Product_model->find($id);
		if ( ! $product)
		{
			show_404();
		}
		$this->Product_model->delete($product->id);
		$this->flash('success', 'Produk "'.$product->product_name.'" beserta riwayat stoknya berhasil dihapus.');
		redirect('produk');
	}

	private function validate_product($id, $is_new)
	{
		$this->form_validation->set_rules('category_id', 'Kategori', 'required|integer|callback__category_exists');
		$this->form_validation->set_rules('sku', 'Kode produk (SKU)', 'trim|required|max_length[30]|alpha_dash|callback__sku_free['.(int) $id.']');
		$this->form_validation->set_rules('product_name', 'Nama produk', 'trim|required|min_length[3]|max_length[120]');
		$this->form_validation->set_rules('unit', 'Satuan', 'required|in_list['.implode(',', $this->units).']');
		$this->form_validation->set_rules('price', 'Harga', 'required|numeric|greater_than_equal_to[0]|less_than[100000000]');
		$this->form_validation->set_rules('min_stock', 'Stok minimum', 'required|is_natural|less_than[1000000]');
		if ($is_new)
		{
			$this->form_validation->set_rules('stock', 'Stok awal', 'required|is_natural|less_than[1000000]');
		}
		return $this->form_validation->run();
	}

	public function _category_exists($cid)
	{
		if ( ! $this->Category_model->find((int) $cid))
		{
			$this->form_validation->set_message('_category_exists', 'Kategori tidak valid.');
			return FALSE;
		}
		return TRUE;
	}

	public function _sku_free($sku, $id)
	{
		if ($this->Product_model->sku_exists(strtoupper($sku), (int) $id))
		{
			$this->form_validation->set_message('_sku_free', 'Kode produk (SKU) sudah digunakan.');
			return FALSE;
		}
		return TRUE;
	}
}
