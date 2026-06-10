<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Employeeattendance extends CI_Controller 
{

	public function __construct() 
	{
		parent::__construct();
		$this->load->model("attendance");

		if(!$this->user->loggedin) $this->template->error(lang("error_1"));
		
		$this->template->loadData("activeLink", 
			array("employeeattendance" => array("general" => 1)));
	}

	public function index() 
	{
		$result = $this->attendance->showemployee();
		$this->template->loadContent("attendance/employee.php", array("result"=>$result
			)
		);
	}
	public function employeeattendancecheck()
	{
		$id=$this->input->post('employee');
		$result = $this->attendance->showemployee();
		$result2 = $this->attendance->showbyemployee($id);
		$this->template->loadContent("attendance/employee.php", array("result"=>$result,"result2"=>$result2
			)
		);
	}

	

}

?>