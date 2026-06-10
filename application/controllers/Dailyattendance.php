<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Dailyattendance extends CI_Controller 
{

	public function __construct() 
	{
		parent::__construct();
		$this->load->model("attendance");

		if(!$this->user->loggedin) $this->template->error(lang("error_1"));
		
		$this->template->loadData("activeLink", 
			array("daily" => array("general" => 1)));
	}

	public function index() 
	{
		$result = $this->attendance->showtodayattendance();
		$this->template->loadContent("attendance/index.php", array("result"=>$result
			)
		);
	}
	public function dailyattendancecheck()
	{
		$date=$this->input->post('date');
		$result = $this->attendance->showbydate($date);
		$this->template->loadContent("attendance/index.php", array("result"=>$result
			)
		);
	}

	

}

?>