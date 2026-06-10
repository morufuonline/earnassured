<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Donations extends CI_Controller 
{

	public function __construct() 
	{
		parent::__construct();
		$this->load->model("attendance");
		$this->load->model("Provide_help");
		$this->load->model("Referel_model");
		$this->load->model("Login_model");
		$this->load->model("News2");

		if(!$this->user->loggedin) {
			redirect(site_url("Login"));
		}
		
		
	}

	public function index()
	{
		$result = $this->db->get('donation');
		$this->template->loadData("activeLink", 
			array("donations" => array("general" => 1)));
		$this->template->loadContent("donations/index.php", array('result'=>$result->result()));
	}
	public function donationsetting()
	{
		if($this->input->post('admin'))
		{
			$query = "update admindonationsetting set bitcoin='".$this->input->post('bitcoin')."',bankname='".$this->input->post('bankname')."',accountname='".$this->input->post('accountname')."',accountno='".$this->input->post('accountno')."',ifsccode='".$this->input->post('ifsccode')."' where id='".$this->input->post('admin')."'";
			$this->db->query($query);
			redirect('admin/donations/donationsetting');
		}
		if($this->input->post('charity'))
		{
			$query = "update charitydonationsetting set bitcoin='".$this->input->post('bitcoin')."',bankname='".$this->input->post('bankname')."',accountname='".$this->input->post('accountname')."',accountno='".$this->input->post('accountno')."',ifsccode='".$this->input->post('ifsccode')."' where id='".$this->input->post('charity')."'";
			$this->db->query($query);
			redirect('admin/donations/donationsetting');
		}
		else
		{
		
			$result = $this->db->get('admindonationsetting');
			$result2 = $this->db->get('charitydonationsetting');
			$this->template->loadData("activeLink", 
			array("donations" => array("general" => 1)));
		$this->template->loadContent("donations/setting.php", array('result'=>$result->result(),'result2'=>$result2->result()));
		}
	}
		
}