<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class View_referal extends CI_Controller 
{

	public function __construct() 
	{
		parent::__construct();
		$this->load->model("attendance");
		$this->load->model("Provide_help");

		if(!$this->user->loggedin) {
			redirect(site_url("Login"));
		}
		$block = $this->Provide_help->getuser2(array('id'=>$this->user->info->ID));
		foreach($block as $blocks)
		{
			if($blocks->status == '0')
			{
				redirect(site_url('Block'));
			}
		}
		$this->load->model('referel_model');
		$this->template->loadData("activeTab", 
			array("view_referal" => array("general" => 1)));
	}

	public function index()
	{
		$this->template->loadData("activeLink", 
			array("viewreferal" => array("general" => 1)));
		$result = $this->Provide_help->getuser();
		$username = $this->user->info->username;
		$my_referals = $this->referel_model->showreferels(array("referer"=>$username));
		//$helps = $this->Provide_help->showhelp2(array("status"=>"inprogress"));
		$helps = array();
		$this->template->loadContent("referral/index.php", array("my_referals" => $my_referals,"helps"=>$helps,"getuser"=>$result));

	}
	public function referalbonus()
	{	
		$help=0;
		$this->template->loadData("activeLink", 
			array("referalbonus" => array("general" => 1)));
		$bonus = $this->referel_model->showbonus(array("user_id" => $this->user->info->ID));
		foreach ($bonus->result() as $phid) {
			$help = $this->Provide_help->showhelp2(array('pair_id'=>$phid->pair_id));
		}
		$user = $this->Provide_help->getuser();
		$this->template->loadContent("referral/bonus.php",array("bonus" => $bonus->result(),"help"=>$help,"user"=>$user));
	}
	public function bannerpromotion()
	{
	    	$this->template->loadData("activeLink", 
			array("bannerpromotion" => array("general" => 1)));
	    	$this->template->loadContent("referral/bannerpromotion.php");
	}

}