<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Dashboard extends CI_Controller 
{

	public function __construct() 
	{
		parent::__construct();
		
		$this->template->loadData("activeLink", 
			array("dashboard" => array("general" => 1)));
		$this->load->model("user_model");
		$this->load->model("home_model");
		$this->load->model("Provide_help");
		$this->load->model("dashboard/Dashboardshow");
		if(!$this->user->loggedin) {
			redirect(site_url("Login"));
		}
		/*if(!$this->user->loggedin) {
			redirect(site_url("login"));
		}*/
	}

	public function index()
	{
			/*if($this->user->info->ID=='1')
			{
				redirect(site_url('admin/member/member'));
			}
			else
			{*/
				$user_id = $this->user->info->ID;
				$cred_score = $this->Dashboardshow->showscore(array("user_id"=>$user_id));
				$offered = $this->Dashboardshow->showhelps();
				//$received = $this->Dashboardshow->showreceived();
				$received = $this->Provide_help->receivehelpmatching2(array('payment_confirm'=>'Confirmed'));
				$totalOffered = $this->Dashboardshow->totalOffered();
				$totalReceived = $this->Dashboardshow->totalReceived();
				$mymaturing = $this->Dashboardshow->mymaturing($user_id);
				$testimonial = $this->Dashboardshow->showtestimony(array("status"=>"YES"));
				$recentmember = $this->Dashboardshow->recentmembers(array("active"=>"1","status"=>"1"));
				if($this->user->info->ID=='1')
				{
					$pendingprovide = $this->Dashboardshow->pendingprovide2();
				}
				else
				{
					$pendingprovide = $this->Dashboardshow->pendingprovide($user_id);
				}
				if($this->user->info->ID=='1')
				{	
					$pendingget = $this->Dashboardshow->pendingget2();
				}
				else
				{
					$pendingget = $this->Dashboardshow->pendingget($user_id);
				}
				$confirmed = $this->Dashboardshow->lastten();
				$users = $this->Dashboardshow->showusers();

			
			//$session_data = $this->session->userdata('logged_in');
			//$data['username'] = $session_data['username'];
			//$this->load->helper('form');
			$this->template->loadContent('dashboard/index.php',array("cred_score"=>$cred_score,"offered"=>$offered,"received"=>$received,"mymaturing"=>$mymaturing,"pendingprovide"=>$pendingprovide,"pendingget"=>$pendingget,"confirmed"=>$confirmed,"users"=>$users,"testimonial" => $testimonial->result(), 'totalOffered' => $totalOffered->result(), 
				'totalReceived' => $totalReceived->result(),'recentmember'=>$recentmember->result()));
		/*}*/
			
		
	}
	
	public function logout($hash) 
	{
		$this->template->set_error_view("error/login_error.php");
		$config = $this->config->item("cookieprefix");
		$this->load->helper("cookie");
		if ($hash != $this->security->get_csrf_hash() ) {
			$this->template->error(lang("error_6"));
		}
		delete_cookie($config. "un");
		delete_cookie($config. "tkn");
		delete_cookie($config. "provider");
		delete_cookie($config. "oauthid");
		delete_cookie($config. "oauthtoken");
		delete_cookie($config. "oauthsecret");
		$this->session->sess_destroy();
		redirect(base_url());
	}
	
}

?>