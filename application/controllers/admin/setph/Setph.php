<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Setph extends CI_Controller 
{

	public function __construct() 
	{
		parent::__construct();
		$this->load->model("attendance");
		$this->load->model("accountupdate");
		$this->load->model("user_model"); 
		$this->load->model("Setphdynamic");
		$this->load->model("home_model");
		$this->load->model("Provide_help");
		$this->load->model("Setreferralmodel");
		if(!$this->user->loggedin) {
			redirect(site_url("Login"));
		}
		$this->template->loadData("activeTab", 
			array("setph" => array("general" => 1)));
	}

	public function index()
	{
		if($this->input->post('add'))
		{ 
			
			$data = array("from"=>$this->input->post('startamount'),
				"to" => $this->input->post('endamount'),
				"per" => $this->input->post('per'));
			$result = $this->Setphdynamic->setbonus($data);
			redirect('admin/setph/setph');
		}
		if($this->input->post('id'))
		{
			
			$data = array("from"=>$this->input->post('startamount'),
				"to" => $this->input->post('endamount'),
				"per" => $this->input->post('per'));
			$data2 = array("reg_bon_id" => $this->input->post('id'));
			$result = $this->Setphdynamic->updatebonus($data,$data2);
			redirect('admin/setph/setph');	
		}
		if($this->input->post('deleteid'))
		{
			
			
			$data = array("reg_bon_id" => $this->input->post('deleteid'));
			$result = $this->Setphdynamic->deletebonus($data);
			redirect('admin/setph/setph');	
		}
		$result = $this->Setphdynamic->showbonus();
		$this->template->loadData("activeLink", 
				array("registerbonus" => array("general" => 1)));
			$this->template->loadContent("setph/regbonus.php",array("result"=>$result->result()));

	}
	public function setphlocal()
	{
		if($this->input->post('add'))
		{ 
			
			$data = array("from"=>$this->input->post('startamount'),
				"to" => $this->input->post('endamount'),
				"per" => $this->input->post('per'));
			$result = $this->Setphdynamic->setbonuslocal($data);
			redirect('admin/setph/setph/setphlocal');
		}
		if($this->input->post('id'))
		{
			
			$data = array("from"=>$this->input->post('startamount'),
				"to" => $this->input->post('endamount'),
				"per" => $this->input->post('per'));
			$data2 = array("reg_bon_id" => $this->input->post('id'));
			$result = $this->Setphdynamic->updatebonuslocal($data,$data2);
			redirect('admin/setph/setph/setphlocal');	
		}
		if($this->input->post('deleteid'))
		{
			
			
			$data = array("reg_bon_id" => $this->input->post('deleteid'));
			$result = $this->Setphdynamic->deletebonuslocal($data);
			redirect('admin/setph/setph/setphlocal');	
		}
		$result = $this->Setphdynamic->showbonuslocal();
		$this->template->loadData("activeLink", 
				array("registerbonuslocal" => array("general" => 1)));
			$this->template->loadContent("setph/regbonuslocal.php",array("result"=>$result->result()));
	}
	public function setphlocal2()
	{
		if($this->input->post('add'))
		{ 
			
			$data = array("from"=>$this->input->post('startamount'),
				"to" => $this->input->post('endamount'),
				"per" => $this->input->post('per'));
			$result = $this->Setphdynamic->setbonuslocal2($data);
			redirect('admin/setph/setph/setphlocal');
		}
		if($this->input->post('id'))
		{
			
			$data = array("from"=>$this->input->post('startamount'),
				"to" => $this->input->post('endamount'),
				"per" => $this->input->post('per'));
			$data2 = array("reg_bon_id" => $this->input->post('id'));
			$result = $this->Setphdynamic->updatebonuslocal2($data,$data2);
			redirect('admin/setph/setph/setphlocal');	
		}
		if($this->input->post('deleteid'))
		{
			
			
			$data = array("reg_bon_id" => $this->input->post('deleteid'));
			$result = $this->Setphdynamic->deletebonuslocal($data);
			redirect('admin/setph/setph/setphlocal');	
		}
		$result = $this->Setphdynamic->showbonuslocal();
		$this->template->loadData("activeLink", 
				array("registerbonuslocal2" => array("general" => 1)));
			$this->template->loadContent("setph/regbonuslocal2.php",array("result"=>$result->result()));
	}
	public function profit()
	{

		if($this->input->post("id"))
		{
			$data = array("ph_profit_id" => $this->input->post("id"));
			$data2 = array("per"=>$this->input->post("per"));
			$result = $this->Setphdynamic->updateph($data,$data2);
			redirect(site_url('admin/setph/setph/profit'));
		}
		$result = $this->Setphdynamic->showph();
		$this->template->loadData("activeLink", 
				array("phprofit" => array("general" => 1)));
			$this->template->loadContent("setph/profit.php",array("result"=>$result->result()));
	}
	public function referalbonus()
	{
		if($this->input->post("id"))
		{
			$data = array("ref_bonus_id" => $this->input->post("id"));
			$data2 = array("bonus" => $this->input->post("per"));
			$result = $this->Setphdynamic->updatephbonus($data,$data2);
			redirect('admin/setph/setph/referalbonus');
		}
		$result = $this->Setphdynamic->showphbonus();
		$this->template->loadData("activeLink", 
				array("referalbonus" => array("general" => 1)));
			$this->template->loadContent("setph/referalbonus.php",array("result"=>$result->result()));

	}
	public function releasedays()
	{
		if($this->input->post("id"))
		{
			$data = array("release_id" => $this->input->post("id"));
			$data2 = array("days" => $this->input->post("days"));
			$result = $this->Setphdynamic->updaterelease($data,$data2);
			redirect('admin/setph/setph/releasedays');
		}
		$result = $this->Setphdynamic->showrelease();
		$this->template->loadData("activeLink", 
				array("releasedate" => array("general" => 1)));
			$this->template->loadContent("setph/releasedays.php",array("result"=>$result->result()));
	}
	public function matchdays()
	{
		if($this->input->post("match_id"))
		{
			$data = array("match_id" => $this->input->post("match_id"));
			$data2 = array("days" => $this->input->post("days"));
			$result = $this->Setphdynamic->updatematch($data,$data2);
			redirect('admin/setph/setph/matchdays');
		}
		$result = $this->Setphdynamic->showmatch(array("match_id"=>"1"));
		$result2 = $this->Setphdynamic->showmatch(array("match_id"=>"2"));
		$this->template->loadData("activeLink", 
				array("matchdays" => array("general" => 1)));
			$this->template->loadContent("setph/matchdays.php",array("result"=>$result->result(),"result2"=>$result2->result()));
	}
	public function expiredph()
	{
		if($this->input->post("id"))
		{
			$data = array("expired_id" => $this->input->post("id"));
			$data2 = array("days" => $this->input->post("days"));
			$result = $this->Setphdynamic->updateexpiry($data,$data2);
			redirect('admin/setph/setph/expiredph');
		}
		$result = $this->Setphdynamic->showexpiry();
		$this->template->loadData("activeLink", 
				array("expiredph" => array("general" => 1)));
			$this->template->loadContent("setph/expireddays.php",array("result"=>$result->result()));
	}
	public function minimumph()
	{
		if($this->input->post("id"))
		{
			$data = array("minimum_ph_id" => $this->input->post("id"));
			$data2 = array("ph_amount" => $this->input->post("amount"));
			$result = $this->Setphdynamic->updateminimumph($data,$data2);
			redirect('admin/setph/setph/minimumph');
		}
		$result = $this->Setphdynamic->showminimumph();
		$this->template->loadData("activeLink", 
				array("expiredph" => array("general" => 1)));
			$this->template->loadContent("setph/minimumph.php",array("result"=>$result->result()));
	}
	public function setreferral()
	{
		if($this->input->post("rangefrom") && !$this->input->post("referralbonus_id"))
		{
			$data = array("rangefrom"=>$this->input->post("rangefrom"),
				"rangeto"=>$this->input->post("rangeto"),
				"per"=>$this->input->post("per"));
			$this->Setreferralmodel->insertreferralbonus($data);
			redirect('admin/setph/setph/setreferral');
		}
		if($this->input->post("referralbonus_id"))
		{
			$data = array("rangefrom"=>$this->input->post("rangefrom"),
				"rangeto"=>$this->input->post("rangeto"),
				"per"=>$this->input->post("per"));
			$data2 = array("referralbonus_id"=>$this->input->post("referralbonus_id"));
			$this->Setreferralmodel->updatereferralbonus($data,$data2);
			redirect('admin/setph/setph/setreferral');
		}
		else
		{
		$this->template->loadData("activeLink", 
				array("setreferral" => array("general" => 1)));
		$result = $this->Setreferralmodel->showreferralbonus();
			$this->template->loadContent("setph/setreferral.php",array("result"=>$result->result()));
		}
	}
	public function deletereferral()
	{
		if($this->input->post("referralbonus_id"))
		{
			$data = array("referralbonus_id" => $this->input->post("referralbonus_id"));
			$this->Setreferralmodel->deletereferralbonus($data);
			redirect('admin/setph/setph/setreferral');
		}
	}
	public function minimumphlocal()
	{
		if($this->input->post("id"))
		{
			$data = array("minimum_ph_id" => $this->input->post("id"));
			$data2 = array("ph_amount" => $this->input->post("amount"));
			$result = $this->Setphdynamic->updateminimumphlocal($data,$data2);
			redirect('admin/setph/setph/minimumphlocal');
		}
		$result = $this->Setphdynamic->showminimumphlocal();
		$this->template->loadData("activeLink", 
				array("minimumphlocal" => array("general" => 1)));
			$this->template->loadContent("setph/minimumphlocal.php",array("result"=>$result->result()));
	}

	
}