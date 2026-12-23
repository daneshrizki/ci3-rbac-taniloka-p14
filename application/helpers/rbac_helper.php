<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * RBAC helper — inti proteksi akses starterkit.
 *
 * Alur setiap request ke controller yang dilindungi (lihat Secure_Controller):
 *   1. require_login()  -> pastikan ada sesi login dan akun masih aktif
 *   2. check_access()   -> bandingkan segmen URL pertama dengan menu yang diizinkan
 *                          untuk role pengguna (tabel menus + role_access_menu);
 *                          bila tidak diizinkan -> HTTP 403 (show_403)
 */

if ( ! function_exists('is_logged_in'))
{
	function is_logged_in()
	{
		$CI =& get_instance();
		return (bool) $CI->session->userdata('user_id');
	}
}

if ( ! function_exists('current_user'))
{
	/**
	 * Data pengguna yang sedang login, selalu dibaca ulang dari database
	 * (bukan dari sesi) agar perubahan role/status oleh Administrator langsung berlaku.
	 * Mengembalikan array atau NULL.
	 */
	function current_user()
	{
		static $cache = FALSE;
		$CI =& get_instance();
		$id = (int) $CI->session->userdata('user_id');
		if ($id < 1)
		{
			return NULL;
		}
		if ($cache === FALSE || $cache['id'] !== $id)
		{
			$CI->load->model('User_model');
			$row = $CI->User_model->find_with_role($id);
			$cache = $row ? array(
				'id'        => (int) $row->id,
				'name'      => $row->name,
				'email'     => $row->email,
				'role_id'   => (int) $row->role_id,
				'role_name' => $row->role_name,
				'is_active' => (int) $row->is_active,
			) : NULL;
		}
		return $cache;
	}
}

if ( ! function_exists('require_login'))
{
	function require_login()
	{
		$CI =& get_instance();
		$user = current_user();
		if ($user === NULL || $user['is_active'] !== 1)
		{
			$msg = ($user !== NULL) ? 'Akun Anda dinonaktifkan oleh Administrator.' : 'Silakan login terlebih dahulu.';
			$CI->session->unset_userdata('user_id');
			$CI->session->set_flashdata('error', $msg);
			redirect('auth');
		}
	}
}

if ( ! function_exists('check_access'))
{
	/**
	 * "Middleware" RBAC. Memeriksa apakah role pengguna boleh membuka segmen URL pertama.
	 * Panggil dari constructor controller (sudah otomatis lewat Secure_Controller).
	 */
	function check_access($segment = NULL)
	{
		$CI =& get_instance();
		$user = current_user();
		if ($user === NULL)
		{
			redirect('auth');
		}
		if ($segment === NULL)
		{
			$segment = $CI->uri->segment(1);
		}
		$CI->load->model('Rbac_model');
		if ( ! $CI->Rbac_model->has_access($user['role_id'], $segment))
		{
			show_403();
		}
	}
}

if ( ! function_exists('has_access'))
{
	/** Untuk view: apakah role saat ini boleh membuka menu dengan segmen $segment? */
	function has_access($segment)
	{
		$user = current_user();
		if ($user === NULL)
		{
			return FALSE;
		}
		$CI =& get_instance();
		$CI->load->model('Rbac_model');
		return $CI->Rbac_model->has_access($user['role_id'], $segment);
	}
}

if ( ! function_exists('is_admin'))
{
	function is_admin()
	{
		$user = current_user();
		return ($user !== NULL && $user['role_name'] === 'Administrator');
	}
}

if ( ! function_exists('first_menu_url'))
{
	/** Tujuan setelah login: menu pertama yang diizinkan untuk role ini. */
	function first_menu_url($role_id = NULL)
	{
		$CI =& get_instance();
		if ($role_id === NULL)
		{
			$user = current_user();
			$role_id = $user ? $user['role_id'] : 0;
		}
		$CI->load->model('Rbac_model');
		$menus = $CI->Rbac_model->menus_for_role($role_id);
		return $menus ? $menus[0]->url : 'auth';
	}
}

if ( ! function_exists('show_403'))
{
	/** Halaman "Akses Ditolak" dengan status HTTP 403, lalu hentikan eksekusi. */
	function show_403()
	{
		$CI =& get_instance();
		$CI->load->model('Rbac_model');
		$user = current_user();
		$data = array(
			'page_title' => 'Akses Ditolak',
			'crumb'      => 'Akses Ditolak',
			'me'         => $user,
			'menus'      => $user ? $CI->Rbac_model->menus_for_role($user['role_id']) : array(),
			'active'     => '',
			'segment'    => $CI->uri->segment(1),
		);
		$CI->output->set_status_header(403);
		$CI->output->set_content_type('text/html', 'UTF-8');
		echo $CI->load->view('layout/header', $data, TRUE);
		echo $CI->load->view('errors/forbidden', $data, TRUE);
		echo $CI->load->view('layout/footer', $data, TRUE);
		exit;
	}
}

if ( ! function_exists('rupiah'))
{
	function rupiah($n)
	{
		return 'Rp '.number_format((float) $n, 0, ',', '.');
	}
}

if ( ! function_exists('stock_status'))
{
	/** Status stok: habis, kritis (<= stok minimum), atau tersedia. Mengembalikan array(label, kelas badge). */
	function stock_status($stock, $min_stock)
	{
		$stock = (int) $stock;
		if ($stock <= 0)
		{
			return array('Habis', 'bg-gradient-danger');
		}
		if ($stock <= (int) $min_stock)
		{
			return array('Kritis', 'bg-gradient-warning');
		}
		return array('Tersedia', 'bg-gradient-success');
	}
}

if ( ! function_exists('tgl_indo'))
{
	function tgl_indo($datetime, $with_time = TRUE)
	{
		if (empty($datetime))
		{
			return '-';
		}
		$ts = strtotime($datetime);
		$bulan = array('', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des');
		$out = date('j', $ts).' '.$bulan[(int) date('n', $ts)].' '.date('Y', $ts);
		return $with_time ? $out.' '.date('H:i', $ts) : $out;
	}
}
