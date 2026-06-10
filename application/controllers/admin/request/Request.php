<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Request extends CI_Controller 
{

	public function __construct() 
	{
		parent::__construct();
		$this->load->model("attendance");
		$this->load->model("Provide_help");
		$this->load->model("Referel_model");
    	$this->load->model("home_model");
		if(!$this->user->loggedin) {
			redirect(site_url("Login"));
		}
		$this->template->loadData("activeTab", 
			array("request" => array("general" => 1)));
	}

	public function index()
	{
	    if($this->input->post('provide_id'))
		{
			$query="delete from provide where provide_id='".$this->input->post('provide_id')."'";
			$this->db->query($query);
			$query2 = "delete from pair where provide_id='".$this->input->post('provide_id')."'";
			$this->db->query($query2);
			redirect(site_url('admin/request/request'));
		}
		else
		{
	    	$user_id = $this->user->info->ID;
		    $data = array("outstanding!=" => '0');				
	        $result = $this->Provide_help->showhelps($data);
	    	$result2 = $this->Provide_help->getuser();
	    	$this->template->loadData("activeLink", 
		    	array("makerequest" => array("general" => 1)));
	    	$this->template->loadContent("helps/index.php",array("result" => $result,"users"=>$result2));
		}
	}

	
	public function payment()
	{
		$user_id = $this->user->info->ID;
		$data = array("outstanding"=>'0');				
		$result = $this->Provide_help->showhelps($data);
		$result2 = $this->Provide_help->getuser();
		$this->template->loadData("activeLink", 
			array("paymentrequestconfirmation" => array("general" => 1)));
		$this->template->loadContent("helps/completed.php",array("result" => $result,"users"=>$result2));
		
	}
	public function requesthistory()
	{     $user_id = $this->user->info->ID;
			$this->template->loadData("activeLink", 
			array("requesthistory" => array("general" => 1)));
		$result = $this->Provide_help->showhelps(array("paired_with"=>$user_id));

	
		$this->template->loadContent("request/requesthistory.php",array("result"=>$result));
	}
	public function paymenthistory()
	{	
		$this->template->loadData("activeLink", 
			array("paymentrequesthistory" => array("general" => 1)));
		$this->template->loadContent("request/paymenthistory.php");
	}
	/*public function writetestrequest()
	{
		$this->template->loadData("activeLink", 
			array("writetestrequest" => array("general" => 1)));
		$this->template->loadContent("request/writetestrequest.php");
	}*/
	public function unpairedgethelp()
	{
		$this->template->loadData("activeLink", 
			array("unpaired" => array("general" => 1)));
		$result = $this->Provide_help->unpairedgethelp(array('outstanding!='=>'0'));
		$result2 = $this->Provide_help->getuser();
		$this->template->loadContent("request/unpaired.php",array("result"=>$result,"user"=>$result2));
	}
	public function unpairedprovidehelp()
	{
		$this->template->loadData("activeLink", 
			array("unpairedp" => array("general" => 1)));
		$result = $this->Provide_help->unpairedgethelp(array('outstanding'=>'0'));
		$result3 = $this->Provide_help->receivehelpmatching(array("byy"=>"GH","payment_confirm"=>"Confirmed"));
		$result2 = $this->Provide_help->getuser();
		$this->template->loadContent("request/unpairedp.php",array("result"=>$result,"users"=>$result2,"result3"=>$result3));
	}
	public function expireddate()
	{
		$this->template->loadData("activeLink", 
			array("expireddate" => array("general" => 1)));
		
		$result = $this->Provide_help->showhelps(array('req_status'=>''));
		$result2 = $this->Provide_help->getuser();
		$this->template->loadContent("request/expired.php",array("result"=>$result,"user"=>$result2));
		

		
	}
	public function pairedlendhelp()
	{
		$this->template->loadData("activeLink", 
			array("pairedlendhelp" => array("general" => 1)));
		
		$result = $this->Provide_help->showhelps(array('req_status'=>''));
		$result2 = $this->Provide_help->getuser();
		$this->template->loadContent("request/pairedlendhelp.php",array("result"=>$result,"user"=>$result2));
		

		
	}
}