<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Privacy_policy extends CI_Controller 
{
	public function __construct() 
	{
		parent::__construct();
	}

	public function index()
	{
		
		$this->template->set_page_title("Home");
		$this->template->set_error_view("error/login_error.php");
		$this->template->set_layout("layout/frontend_layout.php");
		$this->template->loadContent("frontend/privacy.php");
	}
}
?>