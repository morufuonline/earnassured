<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Member extends CI_Controller 
{

	public function __construct() 
	{
		parent::__construct();
		
		$this->load->model("user_model");
		$this->load->model("home_model");
		$this->load->model("Provide_help");
		$this->load->model("dashboard/Dashboardshow");
		if(!$this->user->loggedin) {
			redirect(site_url("login"));
		}
		$this->template->loadData("activeTab", 
			array("member" => array("general" => 1)));
	}
	public function index()
	{
		
		if($this->input->post("id"))
		{	$result2 = $this->Dashboardshow->activeuser(array("status"=>"1"));
			$result = $this->user_model->update_user($this->input->post('id'),array("status"=>"0"));
			redirect('admin/member/member');
		}
		if($this->input->post("userid"))
		{
			$result2 = $this->Dashboardshow->activeuser(array("status"=>"1"));
			$result = $this->user_model->update_user($this->input->post('userid'),array("email"=>$this->input->post("email"),"password"=>$this->input->post("password"),"phone"=>$this->input->post("phone"),"bitcoin"=>$this->input->post("bitcoin"),"bankname"=>$this->input->post("bankname"),"accountname" =>$this->input->post("accountname"),"bankname2"=>$this->input->post("bankname2"),"accountname2"=>$this->input->post("accountname2"),"accountno2"=>$this->input->post("accountno2")));
			redirect('admin/member/member');	
		}
		else
		{
			$this->template->loadData("activeLink", 
				array("activemember" => array("general" => 1)));
			$result = $this->Dashboardshow->activeuser(array("status"=>"1","active"=>"1"));
			$this->template->loadContent("member/index.php",array("result" => $result));
		}
		
	}
	public function suspendedmembers()
	{
		if($this->input->post("id"))
		{	
			$result = $this->user_model->update_user($this->input->post('id'),array("status"=>"1", "active"=>"1"));
			$result2 = $this->Dashboardshow->activeuser(array("status"=>"0"));
			redirect('admin/member/member/suspendedmembers');
		}
		else
		{
			$result = $this->Dashboardshow->activeuser(array("status"=>"0"));
			$result2 = $this->Dashboardshow->activeuser(array("active"=>"0"));
			$this->template->loadData("activeLink", 
				array("suspendmember" => array("general" => 1)));
			$this->template->loadContent("member/suspendmembers.php",array("result" => $result,"result2"=>$result2));
		}
	}
	public function deletemember()
	{
		if($this->input->post("id"))
		{
			$this->db->where(array("id"=>$this->input->post("id")));
			$this->db->delete("users");
			redirect('admin/member/member');
		}
	}
}