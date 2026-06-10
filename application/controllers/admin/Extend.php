<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Extend extends CI_Controller 
{

	public function __construct() 
	{
		parent::__construct();
		$this->load->model("attendance");
		$this->load->model("accountupdate");
		$this->load->model("user_model"); 
		$this->load->model("Provide_help");

		if(!$this->user->loggedin) {
			redirect(site_url("Login"));
		}
		
		
	}

	public function index()
	{
		$user_id = $this->user->info->ID;
		if($this->input->post('ph_id'))
		{
			$result = $this->Provide_help->updatehelp(array('ph_id'=>$this->input->post('ph_id')),array('expire_date'=>$this->input->post('date')));
			$result2 = $this->Provide_help->deductscore($this->input->post('user_id'),'25');
			$result3 = $this->Provide_help->updateextend(array('extend_id'=>$this->input->post('extend_id')),array('status'=>'1'));
			redirect('admin/extend');
		}
		$result = $this->Provide_help->checkextend();
		$result2 = $this->Provide_help->getuser();
		$result3 = $this->Provide_help->showhelp3();
		$this->template->loadData("activeLink", 
			array("extend" => array("general" => 1)));
		$this->template->loadContent("extend/index.php",array("result" => $result,"user"=>$result2,"help"=>$result3));

	}
	
	
	
}