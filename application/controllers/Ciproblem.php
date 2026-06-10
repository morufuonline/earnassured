<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Ciproblem extends CI_Controller 
{

	public function __construct() 
	{
		parent::__construct();
		$this->load->model("attendance");
		$this->load->model("Provide_help");
		$this->load->model("Referel_model");
		$this->load->model("Setphdynamic");
		$this->load->model("home_model");
		$this->load->helper('common');
		if(!$this->user->loggedin) {
			redirect(site_url("Login"));
		}
		$block = $this->Provide_help->getuser2(array('id'=>$this->user->info->ID));
		foreach($block as $blocks)
		{
			if($blocks->status == '0')
			{
				redirect(site_url('Block'));
			}
		}
		
		
	}
	public function index()
	{
		
		$result = $this->Provide_help->showhelps(array("payment_confirm"=>"","ciproblem"=>"yes"));
		$result2 = $this->Provide_help->getuser();
		$this->template->loadData("activeLink", 
				array("ciproblem" => array("general" => 1)));
			$this->template->loadContent("ciproblem/index.php",array("result"=>$result,"result2"=>$result2));
	}
	public function confirm()
	{
		if($this->input->post("ph_id"))
		{
			$this->Provide_help->updatehelp(array("ph_id"=>$this->input->post("ph_id")),array("payment_confirm"=>"Confirmed"));
			$checkciproblem = $this->Provide_help->showciproblem(array("user_id"=>$this->input->post("paired_with")));

				$this->Provide_help->addciproblem(array("ph_id"=>$this->input->post("ph_id"),"user_id"=>$this->input->post("paired_with")));
								$this->Provide_help->deductscore($this->input->post("paired_with"),20);
				$count = $checkciproblem->num_rows();
				if($count%2 == 0)
				{
					 $date = date("Y-m-d");
					 $query = "select * from provide_help where payment_confirm='Payment Failed' and paired_with!='' and ciproblem='yes'";
					$result = $this->db->query($query);
					$result = $result->result();
					foreach($result as $row)
						{
					
					
					
							$paired_with_ph = $row->paired_with_ph;
							$yield = $row->amount_off;
							$query3 = "update provide_help set payment_confirm='Payment Failed',paired_with='0' where ph_id='".$row->ph_id."'";
							$result3 = $this->db->query($query3);
							$query5 = "update provide_help set outstanding=outstanding+'".$yield."' where ph_id='".$paired_with_ph."'";
							$result5 = $this->db->query($query5);
					
					// Pairing Code Start Here

							$match_date = date("Y-m-d");
							$time = strtotime($match_date);
							$expiry = $this->Setphdynamic->showexpiry();
							foreach($expiry->result() as $expirydate)
							{
								$day = $expirydate->days;
							}
							$expiry_date = date("Y-m-d", strtotime($match_date. ' + '.$day.' days'));
							$user_id = $row->paired_with;
							$result = $this->Provide_help->showhelps(array("ph_id" => $paired_with_ph));
							$row = $helpSeekerData = $result[0];
							$request =  $row->outstanding; 
							$date = date("Y-m-d");
							$result2 = $this->Provide_help->showhelps3(array("amount_off<="=>$request,"paired_with"=>'0',"end_date>"=>$date,"user_id!="=>$user_id,"type"=>$row->type,"payment_confirm"=>''));
							$providerData =  array();
							foreach($result2 as $p)
							{
							 $providerData[$p->ph_id."||".$p->user_id] = $p->amount_off ;
							 $providerData2[$p->ph_id] = $p->amount_off ;
							 $providerData1[] = $p->amount_off ;
							}
							$array = $providerData1;
							$list = array();
							$sum = (int)$request ; //SUM

							subset_sum($providerData2, $sum, $list );

							sort($list);

							$pairingEle = array_slice($list, 0, 1);

							$pairingEle = array_values($pairingEle[0]);//die;

							$f = array();

							foreach($pairingEle as $k => $b)
							{
							/*$key = array_search ($b, $providerData);
							$f[$key] = $b;*/
							$key = $providerData2[$b];
							$f[$b] = $key;
							}
							if(!empty($f))
							{
								$updatedoutstanding = $request;
									foreach($f as $k => $b)
									{
										$temp = explode('||', $k);
										$phID = $temp[0];
										//$user_id = $temp[1];
										$amount = $b;
										$data = array("ph_id"=>$phID);
										$data2 = array("paired_with"=>$user_id,"match_date"=>$match_date,"request_date" => $match_date,"expire_date"=>$expiry_date,"payment_confirm"=>'awaiting',"type"=>$row->type,"paired_with_ph"=>$paired_with_ph);
										$updatedoutstanding = $updatedoutstanding - $b;
										$this->Provide_help->updateoutstanding(array('ph_id' => $paired_with_ph),array("outstanding"=>$updatedoutstanding));
										$this->Provide_help->updatehelp($data,$data2);
									}
									//redirect('request/request/requesthistory');

							}
							else
							{
								//$this->session->set_flashdata("globalmsg2", "No One Is Available To Cashin For This Amount");
												//redirect('request/request/');
							}


					
								// Pairing Code Ends Here 
		 					
							}
							$this->Provide_help->updateuser(array("id"=>$this->input->post("paired_with")),array("status"=>"0"));
							$this->Provide_help->updatescore2(array("user_id"=>$this->input->post("user_id")),'0');
							redirect('admin/ciproblem');
							}
							else
							{
								$date = date("Y-m-d");
							 $query = "select * from provide_help where payment_confirm='Payment Failed' and paired_with!='' and ciproblem='yes'";
							$result = $this->db->query($query);
							$result = $result->result();
							foreach($result as $row)
							{
							$paired_with_ph = $row->paired_with_ph;
							$yield = $row->amount_off;
							$query3 = "update provide_help set payment_confirm='Payment Failed',paired_with='0' where ph_id='".$row->ph_id."'";
							$result3 = $this->db->query($query3);
							$query5 = "update provide_help set outstanding=outstanding+'".$yield."' where ph_id='".$paired_with_ph."'";
							$result5 = $this->db->query($query5);
					
					// Pairing Code Start Here

							$match_date = date("Y-m-d");
							$time = strtotime($match_date);
							$expiry = $this->Setphdynamic->showexpiry();
							foreach($expiry->result() as $expirydate)
							{
								$day = $expirydate->days;
							}
							$expiry_date = date("Y-m-d", strtotime($match_date. ' + '.$day.' days'));
							$user_id = $row->paired_with;
							$result = $this->Provide_help->showhelps(array("ph_id" => $paired_with_ph));
							$row = $helpSeekerData = $result[0];
							$request =  $row->outstanding; 
							$date = date("Y-m-d");
							$result2 = $this->Provide_help->showhelps3(array("amount_off<="=>$request,"paired_with"=>'0',"end_date>"=>$date,"user_id!="=>$user_id,"type"=>$row->type,"payment_confirm"=>''));
							$providerData =  array();
							foreach($result2 as $p)
							{
							 $providerData[$p->ph_id."||".$p->user_id] = $p->amount_off ;
							 $providerData2[$p->ph_id] = $p->amount_off ;
							 $providerData1[] = $p->amount_off ;
							}
							$array = $providerData1;
							$list = array();
							$sum = (int)$request ; //SUM

							subset_sum($providerData2, $sum, $list );

							sort($list);

							$pairingEle = array_slice($list, 0, 1);

							$pairingEle = array_values($pairingEle[0]);//die;

							$f = array();

							foreach($pairingEle as $k => $b)
							{
							/*$key = array_search ($b, $providerData);
							$f[$key] = $b;*/
							$key = $providerData2[$b];
							$f[$b] = $key;
							}
							if(!empty($f))
							{
								$updatedoutstanding = $request;
									foreach($f as $k => $b)
									{
										$temp = explode('||', $k);
										$phID = $temp[0];
										//$user_id = $temp[1];
										$amount = $b;
										$data = array("ph_id"=>$phID);
										$data2 = array("paired_with"=>$user_id,"match_date"=>$match_date,"request_date" => $match_date,"expire_date"=>$expiry_date,"payment_confirm"=>'awaiting',"type"=>$row->type,"paired_with_ph"=>$paired_with_ph);
										$updatedoutstanding = $updatedoutstanding - $b;
										$this->Provide_help->updateoutstanding(array('ph_id' => $paired_with_ph),array("outstanding"=>$updatedoutstanding));
										$this->Provide_help->updatehelp($data,$data2);
									}
									//redirect('request/request/requesthistory');

							}
							else
							{
								//$this->session->set_flashdata("globalmsg2", "No One Is Available To Cashin For This Amount");
												//redirect('request/request/');
							}


					
								// Pairing Code Ends Here 
		 					
							}
								
								redirect('admin/ciproblem');
							}
			
		}
	}
	public function decline()
	{
		if($this->input->post("ph_id"))
		{
			$this->Provide_help->updatehelp(array("ph_id"=>$this->input->post("ph_id")),array("payment_confirm"=>"Payment Failed"));
			$checkciproblem = $this->Provide_help->showciproblem(array("user_id"=>$this->input->post("user_id")));
			$this->Provide_help->addciproblem(array("ph_id"=>$this->input->post("ph_id"),"user_id"=>$this->input->post("paired_with")));
								$this->Provide_help->deductscore($this->input->post("paired_with"),20);
			$count = $checkciproblem->num_rows();
				if($count%2==0)
				{
					$date = date("Y-m-d");
					 $query = "select * from provide_help where payment_confirm='Payment Failed' and paired_with!='' and ciproblem='yes'";
					$result = $this->db->query($query);
					$result = $result->result();
					foreach($result as $row)
						{
					
					
					
							$paired_with_ph = $row->paired_with_ph;
							$yield = $row->amount_off;
							$query3 = "update provide_help set payment_confirm='Payment Failed',paired_with='0' where ph_id='".$row->ph_id."'";
							$result3 = $this->db->query($query3);
							$query5 = "update provide_help set outstanding=outstanding+'".$yield."' where ph_id='".$paired_with_ph."'";
							$result5 = $this->db->query($query5);
							$query3= "update provide_help set paired_with_ph='' where ph_id='".$row->ph_id."'";
							$result3 = $this->db->query($query3);
					
					// Pairing Code Start Here

							$match_date = date("Y-m-d");
							$time = strtotime($match_date);
							$expiry = $this->Setphdynamic->showexpiry();
							foreach($expiry->result() as $expirydate)
							{
								$day = $expirydate->days;
							}
							$expiry_date = date("Y-m-d", strtotime($match_date. ' + '.$day.' days'));
							$user_id = $row->paired_with;
							$result = $this->Provide_help->showhelps(array("ph_id" => $paired_with_ph));
							$row = $helpSeekerData = $result[0];
							$request =  $row->outstanding; 
							$date = date("Y-m-d");
							$result2 = $this->Provide_help->showhelps3(array("amount_off<="=>$request,"paired_with"=>'0',"end_date>"=>$date,"user_id!="=>$user_id,"type"=>$row->type,"payment_confirm"=>''));
							$providerData =  array();
							foreach($result2 as $p)
							{
							 $providerData[$p->ph_id."||".$p->user_id] = $p->amount_off ;
							 $providerData2[$p->ph_id] = $p->amount_off ;
							 $providerData1[] = $p->amount_off ;
							}
							$array = $providerData1;
							$list = array();
							$sum = (int)$request ; //SUM

							subset_sum($providerData2, $sum, $list );

							sort($list);

							$pairingEle = array_slice($list, 0, 1);

							$pairingEle = array_values($pairingEle[0]);//die;

							$f = array();

							foreach($pairingEle as $k => $b)
							{
							/*$key = array_search ($b, $providerData);
							$f[$key] = $b;*/
							$key = $providerData2[$b];
							$f[$b] = $key;
							}
							if(!empty($f))
							{
								$updatedoutstanding = $request;
									foreach($f as $k => $b)
									{
										$temp = explode('||', $k);
										$phID = $temp[0];
										//$user_id = $temp[1];
										$amount = $b;
										$data = array("ph_id"=>$phID);
										$data2 = array("paired_with"=>$user_id,"match_date"=>$match_date,"request_date" => $match_date,"expire_date"=>$expiry_date,"payment_confirm"=>'awaiting',"type"=>$row->type,"paired_with_ph"=>$paired_with_ph);
										$updatedoutstanding = $updatedoutstanding - $b;
										$this->Provide_help->updateoutstanding(array('ph_id' => $paired_with_ph),array("outstanding"=>$updatedoutstanding));
										$this->Provide_help->updatehelp($data,$data2);
									}
									//redirect('request/request/requesthistory');

							}
							else
							{
								//$this->session->set_flashdata("globalmsg2", "No One Is Available To Cashin For This Amount");
												//redirect('request/request/');
							}


					
								// Pairing Code Ends Here 
		 					
							}
					$this->Provide_help->updateuser(array("id"=>$this->input->post("user_id")),array("status"=>"0"));
					$this->Provide_help->updatescore2(array("user_id"=>$this->input->post("user_id")),'0');
					redirect('admin/ciproblem');
				}
				else
				{
					$date = date("Y-m-d");
					 $query = "select * from provide_help where payment_confirm='Payment Failed' and paired_with!='' and ciproblem='yes'";
					$result = $this->db->query($query);
					$result = $result->result();
					foreach($result as $row)
						{
					
					
					
							$paired_with_ph = $row->paired_with_ph;
							$yield = $row->amount_off;
							$query3 = "update provide_help set payment_confirm='Payment Failed',paired_with='0' where ph_id='".$row->ph_id."'";
							$result3 = $this->db->query($query3);
							$query5 = "update provide_help set outstanding=outstanding+'".$yield."' where ph_id='".$paired_with_ph."'";
							$result5 = $this->db->query($query5);
							$query3= "update provide_help set paired_with_ph='' where ph_id='".$row->ph_id."'";
							$result3 = $this->db->query($query3);
					
					// Pairing Code Start Here

							$match_date = date("Y-m-d");
							$time = strtotime($match_date);
							$expiry = $this->Setphdynamic->showexpiry();
							foreach($expiry->result() as $expirydate)
							{
								$day = $expirydate->days;
							}
							$expiry_date = date("Y-m-d", strtotime($match_date. ' + '.$day.' days'));
							$user_id = $row->paired_with;
							$result = $this->Provide_help->showhelps(array("ph_id" => $paired_with_ph));
							$row = $helpSeekerData = $result[0];
							$request =  $row->outstanding; 
							$date = date("Y-m-d");
							$result2 = $this->Provide_help->showhelps3(array("amount_off<="=>$request,"paired_with"=>'0',"end_date>"=>$date,"user_id!="=>$user_id,"type"=>$row->type,"payment_confirm"=>''));
							$providerData =  array();
							foreach($result2 as $p)
							{
							 $providerData[$p->ph_id."||".$p->user_id] = $p->amount_off ;
							 $providerData2[$p->ph_id] = $p->amount_off ;
							 $providerData1[] = $p->amount_off ;
							}
							$array = $providerData1;
							$list = array();
							$sum = (int)$request ; //SUM

							subset_sum($providerData2, $sum, $list );

							sort($list);

							$pairingEle = array_slice($list, 0, 1);

							$pairingEle = array_values($pairingEle[0]);//die;

							$f = array();

							foreach($pairingEle as $k => $b)
							{
							/*$key = array_search ($b, $providerData);
							$f[$key] = $b;*/
							$key = $providerData2[$b];
							$f[$b] = $key;
							}
							if(!empty($f))
							{
								$updatedoutstanding = $request;
									foreach($f as $k => $b)
									{
										$temp = explode('||', $k);
										$phID = $temp[0];
										//$user_id = $temp[1];
										$amount = $b;
										$data = array("ph_id"=>$phID);
										$data2 = array("paired_with"=>$user_id,"match_date"=>$match_date,"request_date" => $match_date,"expire_date"=>$expiry_date,"payment_confirm"=>'awaiting',"type"=>$row->type,"paired_with_ph"=>$paired_with_ph);
										$updatedoutstanding = $updatedoutstanding - $b;
										$this->Provide_help->updateoutstanding(array('ph_id' => $paired_with_ph),array("outstanding"=>$updatedoutstanding));
										$this->Provide_help->updatehelp($data,$data2);
									}
									//redirect('request/request/requesthistory');

							}
							else
							{
								//$this->session->set_flashdata("globalmsg2", "No One Is Available To Cashin For This Amount");
												//redirect('request/request/');
							}


					
								// Pairing Code Ends Here 
		 					
							}
					
					redirect('admin/ciproblem');
				}
			
		}
	}

}
?>