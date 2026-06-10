<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Block extends CI_Controller 
{

	public function __construct() 
	{
		parent::__construct();
		$this->load->model("attendance");
		$this->load->model("Provide_help");
		$this->load->model("Referel_model");
		
		if(!$this->user->loggedin) {
			redirect(site_url("Login"));
		}
		
	}
public function index()
{
	$this->template->loadContent("block/block.php");
}
}
?>