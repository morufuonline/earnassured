<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Testimony extends CI_Controller 
{

	public function __construct() 
	{
		parent::__construct();
		$this->load->model("attendance");
		$this->load->model("Provide_help");
		$this->load->model("home_model");
		if(!$this->user->loggedin) {
			redirect(site_url("Login"));
		}
		$this->template->loadData("activeTab", 
			array("testimony" => array("general" => 1)));
	}

	public function index()
	{
		if($this->input->post('yes'))
		{
			$result = $this->Provide_help->updatetestimony(array("test_id"=>$this->input->post('id')),array("status" => 'YES'));
			redirect('admin/testimony/testimony');
		}
		if($this->input->post('no'))
		{
			$result = $this->Provide_help->deletetestimony(array("test_id"=>$this->input->post('id')));
			redirect('admin/testimony/testimony');
		}
		else
		{
			$this->template->loadData("activeLink", 
				array("testimony" => array("general" => 1)));
			$result = $this->Provide_help->showtestimony(array("status" => "NO"));
			$this->template->loadContent("testimonial/testimony.php",array("result"=>$result->result()));
		}	
	}
	public function show()
	{
		if($this->input->post('test_id'))
		{
			$query="delete from testimony where test_id='".$this->input->post('test_id')."'";
			$this->db->query($query);
			redirect('admin/testimony/testimony/show');
		}
		else
		{
			$this->template->loadData("activeLink", 
				array("showtestimony" => array("general" => 1)));
			$result = $this->Provide_help->showtestimony(array("status" => "YES"));
			$this->template->loadContent("testimonial/show.php",array("result"=>$result->result()));
		}
	}
	
	
}