<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Mutasi Stok: pencatatan stok masuk / keluar / koreksi dan riwayatnya. */
class Stok extends Secure_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model(array('Stock_model', 'Product_model'));
		$this->load->library('pagination');
	}

	public function index()
	{
		$per_page = 10;
		$filters = array(
			'product_id' => (int) $this->input->get('product_id'),
			'type'       => (string) $this->input->get('type', TRUE),
		);
		$page = max(1, (int) $this->input->get('page'));
		$total = $this->Stock_model->count_filtered($filters);

		$this->pagination->initialize(array(
			'base_url' => site_url('stok'), 'total_rows' => $total, 'per_page' => $per_page,
			'page_query_string' => TRUE, 'use_page_numbers' => TRUE, 'query_string_segment' => 'page',
			'reuse_query_string' => TRUE,
			'full_tag_open' => '<ul class="pagination pagination-sm mb-0 justify-content-end">', 'full_tag_close' => '</ul>',
			'num_tag_open' => '<li class="page-item">', 'num_tag_close' => '</li>',
			'cur_tag_open' => '<li class="page-item active"><a class="page-link" href="#">', 'cur_tag_close' => '</a></li>',
			'next_tag_open' => '<li class="page-item">', 'next_tag_close' => '</li>',
			'prev_tag_open' => '<li class="page-item">', 'prev_tag_close' => '</li>',
			'first_link' => FALSE, 'last_link' => FALSE, 'next_link' => '&raquo;', 'prev_link' => '&laquo;',
			'attributes' => array('class' => 'page-link'),
		));

		$this->render('stok/index', array(
			'page_title' => 'Mutasi Stok',
			'crumb'      => 'Mutasi Stok',
			'movements'  => $this->Stock_model->search($filters, $per_page, ($page - 1) * $per_page),
			'products'   => $this->Product_model->all_simple(),
			'filters'    => $filters,
			'total'      => $total,
			'pagination' => $this->pagination->create_links(),
		));
	}

	public function create($product_id = 0)
	{
		$this->render('stok/form', array(
			'page_title'  => 'Catat Mutasi Stok',
			'crumb'       => 'Mutasi Stok',
			'products'    => $this->Product_model->all_simple(),
			'selected_id' => (int) $product_id,
		));
	}

	public function store()
	{
		$this->require_post();
		$type = (string) $this->input->post('movement_type', TRUE);
		$this->form_validation->set_rules('product_id', 'Produk', 'required|integer');
		$this->form_validation->set_rules('movement_type', 'Jenis mutasi', 'required|in_list[masuk,keluar,koreksi]');
		if ($type === 'koreksi')
		{
			$this->form_validation->set_rules('quantity', 'Stok hasil penghitungan', 'required|is_natural|less_than[1000000]');
		}
		else
		{
			$this->form_validation->set_rules('quantity', 'Jumlah', 'required|is_natural_no_zero|less_than[1000000]');
		}
		$this->form_validation->set_rules('note', 'Catatan', 'trim|max_length[255]');
		if ($this->form_validation->run() === FALSE)
		{
			return $this->create((int) $this->input->post('product_id'));
		}

		$result = $this->Stock_model->record(
			(int) $this->input->post('product_id'),
			$type,
			(int) $this->input->post('quantity'),
			$this->input->post('note', TRUE),
			$this->me['id']
		);
		if ($result['ok'])
		{
			$this->flash('success', $result['message']);
			redirect('stok');
		}
		$this->flash('error', $result['message']);
		redirect('stok/create/'.(int) $this->input->post('product_id'));
	}
}
