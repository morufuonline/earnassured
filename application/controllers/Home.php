<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Home extends CI_Controller 
{
	public function __construct() 
	{
		parent::__construct();
		/*$this->load->model("login_model");
		$this->load->model("user_model");
		$this->load->model("home_model");
		$this->load->model("register_model");*/
	}

	public function index()
	{
		
		$this->template->set_page_title("Home");
		$this->template->set_error_view("error/login_error.php");
		$this->template->set_layout("layout/frontend_layout.php");
		
		/*$this->template->loadContent("login/index.php", array("cap"=>$cap));*/
		$this->template->loadContent("frontend/index.php");
		/*$this->load->view('header', false);
		$this->load->view('home', false);
		$this->load->view('footer', false);*/
	}
	public function support()
	{
		redirect(site_url('support'));
	}

}
?>