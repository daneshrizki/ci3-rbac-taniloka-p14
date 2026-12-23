<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Manajemen akun pengguna: tambah, ubah, hapus, penetapan role, status aktif. */
class Users extends Secure_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model(array('User_model', 'Role_model'));
	}

	public function index()
	{
		$this->render('users/index', array(
			'page_title' => 'Manajemen User',
			'crumb'      => 'Manajemen User',
			'users'      => $this->User_model->all_with_role(),
		));
	}

	public function create()
	{
		$this->render('users/form', array(
			'page_title' => 'Tambah User', 'crumb' => 'Manajemen User',
			'user' => NULL, 'roles' => $this->Role_model->all(),
		));
	}

	public function store()
	{
		$this->require_post();
		if ( ! $this->validate_user(0))
		{
			return $this->create();
		}
		$this->User_model->create(array(
			'role_id'   => (int) $this->input->post('role_id'),
			'name'      => $this->input->post('name', TRUE),
			'email'     => strtolower($this->input->post('email', TRUE)),
			'password'  => password_hash((string) $this->input->post('password'), PASSWORD_BCRYPT),
			'is_active' => $this->input->post('is_active') ? 1 : 0,
		));
		$this->flash('success', 'User baru berhasil ditambahkan.');
		redirect('users');
	}

	public function edit($id = 0)
	{
		$user = $this->User_model->find($id);
		if ( ! $user)
		{
			show_404();
		}
		$this->render('users/form', array(
			'page_title' => 'Ubah User', 'crumb' => 'Manajemen User',
			'user' => $user, 'roles' => $this->Role_model->all(),
		));
	}

	public function update($id = 0)
	{
		$this->require_post();
		$user = $this->User_model->find($id);
		if ( ! $user)
		{
			show_404();
		}
		if ( ! $this->validate_user($user->id))
		{
			return $this->edit($user->id);
		}

		$data = array(
			'name'  => $this->input->post('name', TRUE),
			'email' => strtolower($this->input->post('email', TRUE)),
		);
		if ((int) $user->id === $this->me['id'])
		{
			// Anda tidak dapat mengubah role atau menonaktifkan akun Anda sendiri (mencegah terkunci).
		}
		else
		{
			$data['role_id']   = (int) $this->input->post('role_id');
			$data['is_active'] = $this->input->post('is_active') ? 1 : 0;
		}
		$pass = (string) $this->input->post('password');
		if ($pass !== '')
		{
			$data['password'] = password_hash($pass, PASSWORD_BCRYPT);
		}
		$this->User_model->update($user->id, $data);
		$this->flash('success', 'Data user berhasil diperbarui.');
		redirect('users');
	}

	public function delete($id = 0)
	{
		$this->require_post();
		$user = $this->User_model->find($id);
		if ( ! $user)
		{
			show_404();
		}
		if ((int) $user->id === $this->me['id'])
		{
			$this->flash('error', 'Anda tidak dapat menghapus akun yang sedang Anda pakai.');
		}
		elseif ($this->User_model->movement_count($user->id) > 0)
		{
			$this->flash('error', 'User "'.$user->name.'" sudah tercatat pada riwayat stok sehingga tidak dapat dihapus. Nonaktifkan saja akunnya.');
		}
		else
		{
			$this->User_model->delete($user->id);
			$this->flash('success', 'User "'.$user->name.'" berhasil dihapus.');
		}
		redirect('users');
	}

	private function validate_user($id)
	{
		$this->form_validation->set_rules('name', 'Nama', 'trim|required|min_length[3]|max_length[100]');
		$this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|max_length[100]|callback__email_free['.(int) $id.']');
		$this->form_validation->set_rules('role_id', 'Role', 'required|integer|callback__role_exists');
		if ($id === 0)
		{
			$this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
			$this->form_validation->set_rules('password_confirm', 'Konfirmasi password', 'required|matches[password]');
		}
		else
		{
			$this->form_validation->set_rules('password', 'Password', 'min_length[6]');
			$this->form_validation->set_rules('password_confirm', 'Konfirmasi password', 'matches[password]');
		}
		return $this->form_validation->run();
	}

	public function _email_free($email, $id)
	{
		if ($this->User_model->email_exists(strtolower($email), (int) $id))
		{
			$this->form_validation->set_message('_email_free', 'Email sudah terdaftar.');
			return FALSE;
		}
		return TRUE;
	}

	public function _role_exists($role_id)
	{
		if ( ! $this->Role_model->find((int) $role_id))
		{
			$this->form_validation->set_message('_role_exists', 'Role tidak valid.');
			return FALSE;
		}
		return TRUE;
	}
}
