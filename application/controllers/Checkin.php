<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Checkin extends CI_Controller 
{

	public function __construct() 
	{
		parent::__construct();
		$this->load->model("attendance");

		if(!$this->user->loggedin) $this->template->error(lang("error_1"));
		
		$this->template->loadData("activeLink", 
			array("checkin" => array("general" => 1)));
	}
	public function index()
	{	$id=$this->user->info->ID;
		$result=$this->attendance->clockincheck($id);
		if($result->num_rows() > 0)
		{	
			$clockin="yes";
		$this->template->loadContent("checkin/index.php",array('clockin'=>$clockin,'result'=>$result));
		}
		else
		{
			$clockin="no";
			$id=$this->user->info->ID;
			$this->template->loadContent("checkin/index.php",array('clockin'=>$clockin,'id'=>$id));
		}

		
	}
	public function clockin()
	{
		if($this->input->post('id'))
		{
			$id=$this->input->post('id');
			$date=date("Y-m-d");
			$time = date('H:i:s');
			$date2 = date('Y-m-d',strtotime($time));
			$data=array("user_id" => $id,
				"date" => $date,
				"clock_in" => date('Y-m-d H:i:s'),
				"clock_out" => NULL,
				"created_at" => date('Y-m-d H:i:s'),
				"updated_at" => date('Y-m-d H:i:s'));
			$result=$this->attendance->checkin($data);
			if($result>0)
			{
				redirect('/checkin');
			}
			else
			{
				echo 'please check the query';
			}




		}
	}
	public function clockout()
	{
		if($this->input->post('id'))
		{
			$id=$this->input->post('id');
			$date=date("Y-m-d");
			$time = date('H:i:s');
			$date2 = date('Y-m-d',strtotime($time));
			$data=array("clock_out" => date('Y-m-d H:i:s'),
				"updated_at" => date('Y-m-d H:i:s'));
			$data2=array("id"=>$id);
			$result=$this->attendance->checkout($data,$data2);
			if($result>0)
			{
				redirect('/checkin');
			}
			else
			{
				echo 'please check the query';
			}




		}
	}
}
?>