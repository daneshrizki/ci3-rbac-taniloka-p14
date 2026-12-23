<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Manajemen role dan matriks hak akses menu. */
class Roles extends Secure_Controller {

	/** Menu yang tidak boleh dicabut dari Administrator agar tidak terkunci dari sistem. */
	private $protected_urls = array('dashboard', 'roles', 'users');

	public function __construct()
	{
		parent::__construct();
		$this->load->model(array('Role_model', 'Rbac_model'));
	}

	public function index()
	{
		$this->render('roles/index', array(
			'page_title' => 'Manajemen Role',
			'crumb'      => 'Manajemen Role',
			'roles'      => $this->Role_model->all_with_counts(),
			'menus_all'  => $this->Rbac_model->all_menus(),
			'matrix'     => $this->Rbac_model->matrix(),
		));
	}

	public function create()
	{
		$this->render('roles/form', array(
			'page_title' => 'Tambah Role', 'crumb' => 'Manajemen Role', 'role' => NULL,
		));
	}

	public function store()
	{
		$this->require_post();
		if ( ! $this->validate_role(0))
		{
			return $this->create();
		}
		$id = $this->Role_model->create(array(
			'role_name'   => $this->input->post('role_name', TRUE),
			'description' => $this->input->post('description', TRUE),
			'created_at'  => date('Y-m-d H:i:s'),
		));
		$this->flash('success', 'Role berhasil ditambahkan. Atur menu yang boleh diakses di bawah ini.');
		redirect('roles/access/'.$id);
	}

	public function edit($id = 0)
	{
		$role = $this->Role_model->find($id);
		if ( ! $role)
		{
			show_404();
		}
		$this->render('roles/form', array(
			'page_title' => 'Ubah Role', 'crumb' => 'Manajemen Role', 'role' => $role,
		));
	}

	public function update($id = 0)
	{
		$this->require_post();
		$role = $this->Role_model->find($id);
		if ( ! $role)
		{
			show_404();
		}
		if ( ! $this->validate_role($role->id))
		{
			return $this->edit($role->id);
		}
		$name = $this->input->post('role_name', TRUE);
		if ($role->role_name === 'Administrator')
		{
			$name = 'Administrator'; // nama role Administrator dipakai kode dan tidak boleh diubah
		}
		$this->Role_model->update($role->id, array(
			'role_name'   => $name,
			'description' => $this->input->post('description', TRUE),
		));
		$this->flash('success', 'Role berhasil diperbarui.');
		redirect('roles');
	}

	public function delete($id = 0)
	{
		$this->require_post();
		$role = $this->Role_model->find($id);
		if ( ! $role)
		{
			show_404();
		}
		if ($role->role_name === 'Administrator')
		{
			$this->flash('error', 'Role Administrator tidak dapat dihapus.');
		}
		elseif ($this->Role_model->user_count($role->id) > 0)
		{
			$this->flash('error', 'Role "'.$role->role_name.'" masih dipakai oleh '.$this->Role_model->user_count($role->id).' pengguna. Pindahkan penggunanya terlebih dahulu.');
		}
		else
		{
			$this->Role_model->delete($role->id);
			$this->flash('success', 'Role "'.$role->role_name.'" berhasil dihapus.');
		}
		redirect('roles');
	}

	/** Form pengaturan menu yang boleh diakses oleh satu role. */
	public function access($id = 0)
	{
		$role = $this->Role_model->find($id);
		if ( ! $role)
		{
			show_404();
		}
		$this->render('roles/access', array(
			'page_title' => 'Atur Hak Akses',
			'crumb'      => 'Manajemen Role',
			'role'       => $role,
			'menus_all'  => $this->Rbac_model->all_menus(),
			'granted'    => $this->Rbac_model->menu_ids_for_role($role->id),
			'locked'     => ($role->role_name === 'Administrator') ? $this->protected_urls : array(),
		));
	}

	public function save_access($id = 0)
	{
		$this->require_post();
		$role = $this->Role_model->find($id);
		if ( ! $role)
		{
			show_404();
		}

		$valid = array();
		foreach ($this->Rbac_model->all_menus() as $m)
		{
			$valid[(int) $m->id] = $m->url;
		}
		$chosen = array();
		foreach ((array) $this->input->post('menu_ids') as $mid)
		{
			if (isset($valid[(int) $mid]))
			{
				$chosen[] = (int) $mid;
			}
		}
		if ($role->role_name === 'Administrator')
		{
			foreach ($valid as $mid => $url)
			{
				if (in_array($url, $this->protected_urls, TRUE))
				{
					$chosen[] = $mid;
				}
			}
		}

		if ($this->Rbac_model->save_access($role->id, $chosen))
		{
			$this->flash('success', 'Hak akses role "'.$role->role_name.'" berhasil disimpan. Menu sidebar langsung menyesuaikan.');
		}
		else
		{
			$this->flash('error', 'Hak akses gagal disimpan.');
		}
		redirect('roles');
	}

	private function validate_role($id)
	{
		$this->form_validation->set_rules('role_name', 'Nama role', 'trim|required|min_length[3]|max_length[50]|callback__role_name_free['.(int) $id.']');
		$this->form_validation->set_rules('description', 'Deskripsi', 'trim|max_length[255]');
		return $this->form_validation->run();
	}

	public function _role_name_free($name, $id)
	{
		if ($this->Role_model->name_exists($name, (int) $id))
		{
			$this->form_validation->set_message('_role_name_free', 'Nama role sudah digunakan.');
			return FALSE;
		}
		return TRUE;
	}
}
