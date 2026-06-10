<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Datewiseattendance extends CI_Controller 
{

	public function __construct() 
	{
		parent::__construct();
		$this->load->model("attendance");

		if(!$this->user->loggedin) $this->template->error(lang("error_1"));
		
		$this->template->loadData("activeLink", 
			array("datewise" => array("general" => 1)));
	}

	public function index() 
	{
		$result = $this->attendance->showtodayattendance();
		$this->template->loadContent("attendance/datewise.php", array("result"=>$result
			)
		);
	}
	public function datewiseattendancecheck()
	{
		$date=$this->input->post('date');
		$date2= $this->input->post('date2');
		$result = $this->attendance->showbydatewise($date,$date2);
		$this->template->loadContent("attendance/datewise.php", array("result"=>$result
			)
		);
	}

	

}

?>