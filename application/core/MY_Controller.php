<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller dasar. Menyediakan render() yang membungkus view dengan layout Argon Dashboard
 * (header + sidebar + navbar, lalu footer).
 */
class MY_Controller extends CI_Controller {

	/** Data layout yang dibagikan ke semua view. */
	protected $layout = array();

	public function __construct()
	{
		parent::__construct();
	}

	protected function render($view, $data = array())
	{
		$data = array_merge($this->layout, $data);
		$this->load->view('layout/header', $data);
		$this->load->view($view, $data);
		$this->load->view('layout/footer', $data);
	}

	/** Pesan sekali tampil (berhasil / gagal) yang ditampilkan oleh layout/header. */
	protected function flash($type, $message)
	{
		$this->session->set_flashdata($type, $message);
	}
}

/**
 * Controller untuk semua halaman yang dilindungi RBAC.
 *
 * Setiap controller turunan otomatis:
 *   1. wajib login (require_login),
 *   2. diperiksa hak aksesnya oleh check_access() berdasarkan segmen URL pertama,
 *   3. mendapat data layout (pengguna, menu sidebar, menu aktif).
 *
 * Modul baru cukup `extends Secure_Controller` lalu didaftarkan di tabel menus + role_access_menu.
 */
class Secure_Controller extends MY_Controller {

	/** @var array data pengguna login (id, name, email, role_id, role_name, is_active) */
	protected $me;

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Rbac_model');
		require_login();
		check_access();

		$this->me = current_user();
		$this->layout = array(
			'me'     => $this->me,
			'menus'  => $this->Rbac_model->menus_for_role($this->me['role_id']),
			'active' => $this->uri->segment(1),
		);
	}

	/** Operasi yang hanya boleh dilakukan Administrator di dalam modul yang menunya dibagi dengan role lain. */
	protected function require_admin()
	{
		if ( ! is_admin())
		{
			show_403();
		}
	}

	/** Operasi tulis hanya lewat POST. */
	protected function require_post()
	{
		if ($this->input->method() !== 'post')
		{
			show_error('Metode permintaan tidak diizinkan.', 405, 'Metode tidak diizinkan');
		}
	}
}
