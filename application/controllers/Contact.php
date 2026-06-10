<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Contact extends CI_Controller 
{
	public function __construct() 
	{
		parent::__construct();
		$this->load->model("user_model");
		/*$this->load->model("login_model");
		$this->load->model("user_model");
		$this->load->model("home_model");
		$this->load->model("register_model");*/
	}

	public function index()
	{
		if($this->input->post('name'))
		{
		 $this->user_model->insertcontact(array("name"=>$this->input->post('name'),"phone_number"=>$this->input->post('phone_number'),"email"=>$this->input->post('email'),"message"=>$this->input->post('message')));
		$this->template->set_page_title("Contact Us");
		$this->template->set_layout("layout/frontend_layout.php");
		$this->template->loadContent("home/contact.php",array("success"=>"We Will Contact You Shortly"));
		}
		else
		{
		$this->template->set_page_title("Contact Us");
		$this->template->set_layout("layout/frontend_layout.php");
		$this->template->loadContent("home/contact.php");
		}
	}
	public function support()
	{
		redirect(site_url('support'));
	}
	public function insertdata()
	{
	    $this->user_model->insertcontact(array("name"=>$this->input->post('name'),"phone_number"=>$this->input->post('phone_number'),"email"=>$this->input->post('email'),"message"=>$this->input->post('message')));
		$this->template->set_page_title("Contact Us");
		$this->template->set_layout("layout/frontend_layout.php");
		$this->template->loadContent("home/contact.php",array("success"=>"We Will Contact You Shortly"));
	}

}
?>