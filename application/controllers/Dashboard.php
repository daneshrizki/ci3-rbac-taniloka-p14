<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends Secure_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model(array('Product_model', 'Stock_model', 'User_model', 'Role_model'));
	}

	public function index()
	{
		$chart = $this->Product_model->stock_by_category();
		$labels = array();
		$values = array();
		foreach ($chart as $c)
		{
			$labels[] = $c->category_name;
			$values[] = (int) $c->total_stock;
		}

		$this->render('dashboard/index', array(
			'page_title' => 'Dashboard',
			'crumb'      => 'Dashboard',
			'summary'    => $this->Product_model->summary(),
			'restock'    => $this->Product_model->restock_list(8),
			'latest'     => $this->Stock_model->latest(6),
			'users_active'  => is_admin() ? $this->User_model->count_active() : NULL,
			'roles_summary' => is_admin() ? $this->Role_model->all_with_counts() : array(),
			'chart_labels' => $labels,
			'chart_values' => $values,
		));
	}
}
