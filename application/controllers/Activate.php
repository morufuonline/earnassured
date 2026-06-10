<?php
 if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Activate extends CI_Controller 
{

	public function __construct() 
	{
		parent::__construct();
		$this->load->model("register_model");
		$this->load->model("user_model");
		$this->load->model("home_model");
	}
	public function index()
	{
		
		
	}
	public function activate_account($code, $username) 
	{
		
		$code = $this->common->nohtml($code);
		$username = $this->common->nohtml($username);

		$code = $this->user_model->get_verify_user($code, $username);
		if($code->num_rows() == 0) {
			$this->session->set_flashdata("globalmsg", 
			"Either Your Account Is Already Activated Or Invalid Acitvation Link");
			redirect(site_url("login"));
		}
		$code = $code->row();
		/*if($code->active) {
			$this->template->error(lang("error_69"));
		}
		*/
		$this->user_model->update_user($code->id, array(
			"active" => 1, 
			"activate_code" => ""
			)
		);
		

		$this->session->set_flashdata("globalmsg", 
			lang("success_34"));
		redirect(site_url("login"));
	}
	
}
?>