<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class News extends CI_Controller 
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
		if($this->input->post('subject'))
		{
			$user_id = $this->user->info->ID;
			$data = array('subject' => $this->input->post('subject'),
				'message' => $this->input->post('message'));
			$this->News2->addnews($data);
			$this->template->loadContent("news/index.php",array("success"=>'News Added Successfully'));
		}
		else
		{			
		$this->template->loadData("activeLink", 
			array("news" => array("general" => 1)));
		$this->template->loadContent("news/index.php");
		}
	}
	public function shownews()
	{
		if($this->input->post('id'))
		{
			$data = array('id'=>$this->input->post('id'));
			$data2 = array('subject' => $this->input->post('subject'),
				'message' => $this->input->post('message'));
			$this->News2->updatenews($data,$data2);
			$result = $this->News2->shownews();
		$this->template->loadData("activeLink", 
			array("shownews" => array("general" => 1)));
		$this->template->loadContent("news/shownews.php",array('result'=>$result->result(),'success'=>'Updated Successfully'));
		}
		else
		{
		$result = $this->News2->shownews();
		$this->template->loadData("activeLink", 
			array("shownews" => array("general" => 1)));
		$this->template->loadContent("news/shownews.php",array('result'=>$result->result()));
		}


	}
	public function deletenews()
	{
		if($this->input->post('id'))
		{
			$data = array('id'=>$this->input->post('id'));
			$this->News2->deletenews($data);
			redirect('admin/news/shownews');

		}
	}
	
	public function search()
	{
		$term = $this->input->post('news');
		if(!empty($term))
		{
			$q = "Select * from news where subject like '%".$term."%'";
			$result = $this->db->query($q);
			$this->template->loadData("activeLink", 
			array("shownews" => array("general" => 1)));
			$this->template->loadContent("news/shownews.php",array('result'=>$result->result(),'success'=>'Updated Successfully'));
		}
		else
		{
			redirect('admin/shownews');
		}
	}
}