<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Profil Saya: lihat data akun, ubah nama, ganti password. */
class Profile extends Secure_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('User_model');
	}

	public function index()
	{
		$this->render('profile/index', array(
			'page_title' => 'Profil Saya',
			'crumb'      => 'Profil Saya',
			'user'       => $this->User_model->find_with_role($this->me['id']),
		));
	}

	public function update()
	{
		$this->require_post();
		$this->form_validation->set_rules('name', 'Nama', 'trim|required|min_length[3]|max_length[100]');
		if ($this->form_validation->run() === FALSE)
		{
			return $this->index();
		}
		$this->User_model->update($this->me['id'], array('name' => $this->input->post('name', TRUE)));
		$this->flash('success', 'Profil berhasil diperbarui.');
		redirect('profile');
	}

	public function password()
	{
		$this->require_post();
		$this->form_validation->set_rules('current_password', 'Password saat ini', 'required');
		$this->form_validation->set_rules('new_password', 'Password baru', 'required|min_length[6]');
		$this->form_validation->set_rules('new_password_confirm', 'Konfirmasi password baru', 'required|matches[new_password]');
		if ($this->form_validation->run() === FALSE)
		{
			return $this->index();
		}
		$user = $this->User_model->find($this->me['id']);
		if ( ! password_verify((string) $this->input->post('current_password'), $user->password))
		{
			$this->flash('error', 'Password saat ini salah.');
			redirect('profile');
		}
		$this->User_model->update($user->id, array('password' => password_hash((string) $this->input->post('new_password'), PASSWORD_BCRYPT)));
		$this->flash('success', 'Password berhasil diganti.');
		redirect('profile');
	}
}
