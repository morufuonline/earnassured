<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Donate extends CI_Controller 
{

	public function __construct() 
	{
		parent::__construct();
		$this->load->model("attendance");
		$this->load->model("Provide_help");
		$this->load->model("Referel_model");
		$this->load->model("Setphdynamic");
		$this->load->model("home_model");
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
		$this->template->loadData("activeTab", 
			array("request" => array("general" => 1)));
	}

	public function admin()
	{
		if($this->input->post('confirm'))
		{
			 	$data['id'] 				= $this->input->post('id');
			 	$data['channel'] 			= $this->input->post('channel');
			 	$data['amount'] 			= $this->input->post('amount');
			 	$data['donation_details'] 	= $this->input->post('donation_details');
			 	$data['type'] 				= 0;
			 	$data['donation_date'] 		= date('Y-m-d h:i:s');
			 	$this->db->insert('donation', $data);
				$this->session->set_flashdata('message', "Thank you!! A donation to admin was made successfully.");
				redirect('donate/admin');
		}
		else
		{
			$user_id = $this->user->info->ID;
			$result = $this->Provide_help->showhelps(array("user_id"=>$user_id)); // checking the request is in progress or not
			$result2 = $this->Provide_help->showhelp($user_id); //check wheather request already in queee or not
			$admindonate = $this->db->get('admindonationsetting');
			$charitydonate = $this->db->get('charitydonationsetting');
			$this->template->loadData("activeLink", 
				array("donate_admin" => array("general" => 1)));
			$this->template->loadContent("donate/admin.php",array("result" => $result,"result2"=>$result2,"admindonate"=>$admindonate->result(),"charitydonate"=>$charitydonate->result()));
		}
	}
	
	public function charity()
	{
		if($this->input->post('confirm'))
		{
			 	$data['id'] 				= $this->input->post('id');
			 	$data['channel'] 			= $this->input->post('channel');
			 	$data['amount'] 			= $this->input->post('amount');
			 	$data['donation_details'] 	= $this->input->post('donation_details');
			 	$data['type'] 				= 1;
			 	$data['donation_date'] 		= date('Y-m-d h:i:s');
			 	$this->db->insert('donation', $data);
				$this->session->set_flashdata('message', "Thank you!! A donation to charity was made successfully.");
				redirect('donate/charity');
		}
		else
		{	$admindonate = $this->db->get('admindonationsetting');
			$charitydonate = $this->db->get('charitydonationsetting');
			$user_id = $this->user->info->ID;
			$result = $this->Provide_help->showhelps(array("user_id"=>$user_id)); // checking the request is in progress or not
			$result2 = $this->Provide_help->showhelp($user_id); //check wheather request already in queee or not
			$this->template->loadData("activeLink", 
				array("donate_charity" => array("general" => 1)));
			$this->template->loadContent("donate/charity.php",array("result" => $result,"result2"=>$result2,"charitydonate"=>$charitydonate->result()));
		}
	}
	
}