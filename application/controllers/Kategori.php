<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Master data kategori produk (hanya Administrator lewat hak akses menu). */
class Kategori extends Secure_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Category_model');
	}

	public function index()
	{
		$this->render('kategori/index', array(
			'page_title' => 'Kategori Produk', 'crumb' => 'Kategori Produk',
			'categories' => $this->Category_model->all_with_counts(),
		));
	}

	public function create()
	{
		$this->render('kategori/form', array('page_title' => 'Tambah Kategori', 'crumb' => 'Kategori Produk', 'category' => NULL));
	}

	public function store()
	{
		$this->require_post();
		if ( ! $this->validate_category(0))
		{
			return $this->create();
		}
		$this->Category_model->create(array(
			'category_name' => $this->input->post('category_name', TRUE),
			'description'   => $this->input->post('description', TRUE),
		));
		$this->flash('success', 'Kategori berhasil ditambahkan.');
		redirect('kategori');
	}

	public function edit($id = 0)
	{
		$category = $this->Category_model->find($id);
		if ( ! $category)
		{
			show_404();
		}
		$this->render('kategori/form', array('page_title' => 'Ubah Kategori', 'crumb' => 'Kategori Produk', 'category' => $category));
	}

	public function update($id = 0)
	{
		$this->require_post();
		$category = $this->Category_model->find($id);
		if ( ! $category)
		{
			show_404();
		}
		if ( ! $this->validate_category($category->id))
		{
			return $this->edit($category->id);
		}
		$this->Category_model->update($category->id, array(
			'category_name' => $this->input->post('category_name', TRUE),
			'description'   => $this->input->post('description', TRUE),
		));
		$this->flash('success', 'Kategori berhasil diperbarui.');
		redirect('kategori');
	}

	public function delete($id = 0)
	{
		$this->require_post();
		$category = $this->Category_model->find($id);
		if ( ! $category)
		{
			show_404();
		}
		$n = $this->Category_model->product_count($category->id);
		if ($n > 0)
		{
			$this->flash('error', 'Kategori "'.$category->category_name.'" masih dipakai oleh '.$n.' produk sehingga tidak dapat dihapus.');
		}
		else
		{
			$this->Category_model->delete($category->id);
			$this->flash('success', 'Kategori berhasil dihapus.');
		}
		redirect('kategori');
	}

	private function validate_category($id)
	{
		$this->form_validation->set_rules('category_name', 'Nama kategori', 'trim|required|min_length[3]|max_length[80]|callback__name_free['.(int) $id.']');
		$this->form_validation->set_rules('description', 'Deskripsi', 'trim|max_length[255]');
		return $this->form_validation->run();
	}

	public function _name_free($name, $id)
	{
		if ($this->Category_model->name_exists($name, (int) $id))
		{
			$this->form_validation->set_message('_name_free', 'Nama kategori sudah digunakan.');
			return FALSE;
		}
		return TRUE;
	}
}
