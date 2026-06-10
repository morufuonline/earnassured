<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Addtestimonies extends CI_Controller 
{

	public function __construct() 
	{
		parent::__construct();
		$this->load->model("attendance");
		$this->load->model("Provide_help");
		if(!$this->user->loggedin) $this->template->error(lang("error_1"));
		
		
	}
	public function index()
	{
		$this->template->loadData("activeLink", 
			array("addtestimonies" => array("general" => 1)));
		$this->template->loadContent("testimonial/index.php");
	}
	public function viewtestimonies()
	{
		$this->template->loadData("activeLink", 
			array("viewtestimonies" => array("general" => 1)));
	}

	
}