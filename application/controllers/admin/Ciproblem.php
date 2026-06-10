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
		
		$result = $this->Provide_help->showpair(array("payment_confirm"=>"","ciproblem"=>"yes"));
		$result2 = $this->Provide_help->getuser();
		$this->template->loadData("activeLink", 
				array("ciproblem" => array("general" => 1)));
			$this->template->loadContent("ciproblem/index.php",array("result"=>$result,"result2"=>$result2));
	}
	public function confirm()
	{
		if($this->input->post("pair_id"))
		{
			$user = $this->Provide_help->getuser();
			$this->Provide_help->updatehelp(array("pair_id"=>$this->input->post("pair_id")),array("payment_confirm"=>"Confirmed"));
			$result2 = $this->Provide_help->showpair(array("pair_id"=>$this->input->post('pair_id')));
			foreach($result2 as $row)
			{
				$email_template = $this->home_model->get_email_template(12);
					if($email_template->num_rows() == 0) 
					{
						$this->template->error(lang("error_48"));
					}
					$email_template = $email_template->row();
					$result6 = $this->Provide_help->getuser();
					foreach($result6 as $row6)
					{
						if($row6->id == $row->user_id)
						{
							$email = $row6->email;
							$this->common->send_email($email_template->title,
						 $email_template->message, $email);
						}
						if($row6->id == $row->paired_with)
						{
							$email = $row6->email;
							$this->common->send_email($email_template->title,
						 $email_template->message, $email);
						}
						
					}
				$result6 = $this->Referel_model->checkrefer(array("referer!="=>'',"id"=>$row->user_id)); // Check wheather it is refered or not
				if($result6>0)
				{
					$referer = $this->Referel_model->getrefer(array("referer!="=>'',"id"=>$row->user_id));
					foreach($referer as $referresult)
					{
						foreach ($user as $users) 
						{
							if($users->username == $referresult->referer)
							{
								$updatedbonus = "select * from updatedbonus where user_id='".$users->id."'";
								$updatedbonus = $this->db->query($updatedbonus);
								$updatedbonuscount = $updatedbonus->num_rows();
								if($updatedbonuscount > 0)
								{
									$phbonus = $updatedbonus->result();

								}
								else
								{
									$phbonus = $this->Setphdynamic->showphbonus();
								}
							}
						}

					}
					
					foreach($phbonus->result() as $phbonus2)
					{
					
						$per = $phbonus2->bonus/100;
						$comission = $row->amount_off * $per;
					}
					foreach($referer as $referresult)
					{
						foreach ($user as $users) 
						{
									if($users->username == $referresult->referer)
											{
												
										$date = date("Y-m-d");
										$data = array("user_id" => $users->id,
											"bonus_by" => $row->user_id,
											"amount" => $comission,
											"status" => '0',
											"pair_id" => $row->pair_id,
											"payment_type"=>$row->payment_type
											);
										$result = $this->Referel_model->addcomission($data);
										$email_template = $this->home_model->get_email_template(13);
											if($email_template->num_rows() == 0) 
											{
												$this->template->error(lang("error_48"));
											}
											$email_template = $email_template->row();
											$result6 = $this->Provide_help->getuser();
											foreach($result6 as $row6)
											{
												if($row6->id == $users->id)
												{
													$email = $row6->email;
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
												}
												
												
											}
											}

						}
					}
					
				}
				
			}

			/*$checkciproblem = $this->Provide_help->showciproblem(array("user_id"=>$this->input->post("paired_with")));*/

				/*$this->Provide_help->addciproblem(array("ph_id"=>$this->input->post("ph_id"),"user_id"=>$this->input->post("paired_with")));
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
							$result5 = $this->db->query($query5);*/
					
					// Pairing Code Start Here

							/*$match_date = date("Y-m-d");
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
							$key = array_search ($b, $providerData);
							$f[$key] = $b;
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
									}*/
									//redirect('request/request/requesthistory');

							/*}
							else
							{
								//$this->session->set_flashdata("globalmsg2", "No One Is Available To Cashin For This Amount");
												//redirect('request/request/');
							}
*/

					
								// Pairing Code Ends Here 
		 					
							/*}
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
					*/
					// Pairing Code Start Here

							/*$match_date = date("Y-m-d");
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
*/
							/*foreach($pairingEle as $k => $b)
							{
							/*$key = array_search ($b, $providerData);
							$f[$key] = $b;*/
							/*$key = $providerData2[$b];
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

							}*/
							/*else
							{
								//$this->session->set_flashdata("globalmsg2", "No One Is Available To Cashin For This Amount");
												//redirect('request/request/');
							}*/


					
								// Pairing Code Ends Here 
		 					
							/*}
								
								redirect('admin/ciproblem');
							}*/
			redirect('admin/ciproblem');
			
		}
	}
	public function decline()
	{
		if($this->input->post("pair_id"))
		{
			$query="select * from pair where pair_id='".$this->input->post("pair_id")."' and payment_confirm=''";
				$suspend = $this->db->query($query);
				$suspendcount = $suspend->num_rows();
				if($suspendcount>0)
				{
					$suspend = $suspend->result();
					foreach ($suspend as $suspendresult) 
					{
						$suspendaccount = "update users set status='0' where id='".$suspendresult->user_id."'";
						$this->db->query($suspendaccount);
						$deleteprovide = "delete from provide where provide_id='".$suspendresult->provide_id."'";
						$this->db->query($deleteprovide);
						if($suspendresult->byy == '')
						{
							$updaterequest = "update request set outstanding=outstanding+'".$suspendresult->amount_off."',matching='' where request_id='".$suspendresult->req_id."'";
							$this->db->query($updaterequest);
						}
						else
						{
							$updateremainder = "update ghremainder set outstanding=outstanding+'".$suspendresult->amount_off."'where user_id='".$suspendresult->paired_with."'and payment_type='".$suspendresult->payment_type."'";
							$this->db->query($updateremainder);
						}
						$deletepair = "delete from pair where pair_id='".$suspendresult->pair_id."'";
						$this->db->query($deletepair);
					}
				}
			/*$this->Provide_help->updatehelp(array("ph_id"=>$this->input->post("ph_id")),array("payment_confirm"=>"Payment Failed"));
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
							/*$key = $providerData2[$b];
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
		 					
							}*/
					/*$this->Provide_help->updateuser(array("id"=>$this->input->post("user_id")),array("status"=>"0"));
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
							/*$key = $providerData2[$b];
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

							}*/
							/*else
							{
								//$this->session->set_flashdata("globalmsg2", "No One Is Available To Cashin For This Amount");
												//redirect('request/request/');
							}


					
								// Pairing Code Ends Here 
		 					
							}*/
					
					/*redirect('admin/ciproblem');
				}*/
			
		redirect('admin/ciproblem');
		}
	}

}
?>