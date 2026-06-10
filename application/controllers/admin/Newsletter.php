<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Newsletter extends CI_Controller 
{

	public function __construct() 
	{
		parent::__construct();
		$this->load->model("attendance");
		$this->load->model("Provide_help");
		$this->load->model("Referel_model");
		$this->load->model("Login_model");
		$this->load->model("News2");
		$this->load->model("home_model");
		if(!$this->user->loggedin) {
			redirect(site_url("Login"));
		}
		
		
	}

	public function index()
	{

		if (!empty($_POST))
		{
		
			if($this->input->post('sentto')=='')
			{
				$this->session->set_flashdata("globalmsg", "Please Select Option");
				redirect(site_url('admin/newsletter'));
			}
			else
			{
				if($this->input->post('sentto')=='one')
				{
					if($this->input->post('email')=='')
					{
						$this->session->set_flashdata("globalmsg", "Please Enter Email");
						redirect(site_url('admin/newsletter'));
					}
					if($this->input->post('subject')=='')
					{
						$this->session->set_flashdata("globalmsg", "Please Enter Subject");
						redirect(site_url('admin/newsletter'));
					}
					if($this->input->post('message')=='')
					{
						$this->session->set_flashdata("globalmsg", "Please Enter Message");
						redirect(site_url('admin/newsletter'));
					}
					else
					{
						$text = nl2br($this->input->post('message'));

						$this->common->send_email($this->input->post('subject'),
						$text, $this->input->post('email'));
						$this->session->set_flashdata("globalmsg2", "News Letter Has Been Sended To User Email");
						redirect(site_url('admin/newsletter'));
					}
				}
				else
				{
					if($this->input->post('subject')=='')
					{
						$this->session->set_flashdata("globalmsg", "Please Enter Subject");
						redirect(site_url('admin/newsletter'));
					}
					if($this->input->post('message')=='')
					{
						$this->session->set_flashdata("globalmsg", "Please Enter Message");
						redirect(site_url('admin/newsletter'));
					}
					else
					{
						$text = nl2br($this->input->post('message'));
						$query="select * from users";
						$result = $this->db->query($query);
						$result = $result->result();
						foreach ($result as $emailusers) 
						{
							$this->common->send_email($this->input->post('subject'),
						$text, $emailusers->email);
						
						}
						$this->session->set_flashdata("globalmsg2", "News Letter Has Been Sended To All Users");
						redirect(site_url('admin/newsletter'));

					// mail sending code goes here for all users 
					}
				}
			}
		}
		else
		{
		$this->template->loadData("activeLink", 
			array("newsletter" => array("general" => 1)));
		$this->template->loadContent("news/newsletter.php");
	
		}
	}
	
}