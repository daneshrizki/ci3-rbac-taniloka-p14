<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Login dan logout. Satu-satunya controller yang tidak dilindungi check_access(). */
class Auth extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model(array('User_model', 'Rbac_model'));
	}

	public function index()
	{
		if (is_logged_in() && current_user() !== NULL)
		{
			redirect(first_menu_url());
		}
		$this->load->view('auth/login');
	}

	public function login()
	{
		if ($this->input->method() !== 'post')
		{
			redirect('auth');
		}

		$this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
		$this->form_validation->set_rules('password', 'Password', 'required');
		if ($this->form_validation->run() === FALSE)
		{
			$this->load->view('auth/login');
			return;
		}

		$email = strtolower($this->input->post('email', TRUE));
		$user = $this->User_model->find_by_email($email);

		// Pesan sengaja sama untuk email tidak terdaftar dan password salah.
		if ( ! $user || ! password_verify((string) $this->input->post('password'), $user->password))
		{
			$this->flash('error', 'Email atau password salah.');
			redirect('auth');
		}
		if ((int) $user->is_active !== 1)
		{
			$this->flash('error', 'Akun Anda nonaktif. Hubungi Administrator.');
			redirect('auth');
		}
		if ( ! $this->Rbac_model->menus_for_role($user->role_id))
		{
			$this->flash('error', 'Role Anda belum memiliki akses menu apa pun. Hubungi Administrator.');
			redirect('auth');
		}

		$this->session->sess_regenerate(TRUE);
		$this->session->set_userdata('user_id', (int) $user->id);
		$this->User_model->touch_login($user->id);
		redirect(first_menu_url($user->role_id));
	}

	public function logout()
	{
		$this->session->sess_destroy();
		redirect('auth');
	}
}
