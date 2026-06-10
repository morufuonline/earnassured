<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class View_referal extends CI_Controller 
{

	public function __construct() 
	{
		parent::__construct();
		$this->load->model("admin/attendance");

		if(!$this->user->loggedin) {
			redirect(site_url("Login"));
		}
		$this->load->model('admin/referel_model');
		$this->load->model('Provide_help');
		$this->load->model("home_model");
		$this->template->loadData("activeTab", 
			array("referal" => array("general" => 1)));
	}

	public function index()
	{
		$this->template->loadData("activeLink", 
			array("viewreferal" => array("general" => 1)));
		$my_referals = $this->referel_model->showreferels();
		$users = $this->referel_model->getuser();
		$this->template->loadContent("referral/index.php", array("my_referals" => $my_referals,"users"=>$users));

	}
	public function referalbonus()
	{
		
		$this->template->loadData("activeLink", 
			array("referalbonus" => array("general" => 1)));
		$bonus = $this->referel_model->showbonus2();
			$help = $this->Provide_help->showhelp3();
		$user = $this->Provide_help->getuser();
		$this->template->loadContent("referral/bonus.php",array("bonus" => $bonus->result(),"help"=>$help,"user"=>$user));
	}
	
}