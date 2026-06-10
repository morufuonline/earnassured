<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Ghgenerator extends CI_Controller 
{

	public function __construct() 
	{
		parent::__construct();
		$this->load->model("attendance");
		$this->load->model("accountupdate");
		$this->load->model("user_model"); 
		$this->load->model("Provide_help");
		$this->load->model("Referel_model");
		$this->load->model("Setphdynamic");
		$this->load->model("home_model");

		if(!$this->user->loggedin) {
			redirect(site_url("Login"));
		}
		$this->template->loadData("activeTab", 
			array("ghgenerator" => array("general" => 1)));
	}

	public function index()
	{
		$user_id = $this->user->info->ID;

		
		//$this->form_validation->set_rules('description', 'Description', 'trim|required');

		if($this->input->post('username') && $this->input->post('lendhelpusername')=='')
		{	
					$result2 = $this->Provide_help->getuser();
					$count = 0;
					foreach($result2 as $row)
					{
						if(strcmp($row->username,$this->input->post('username')) == '0')
						{
							
							$count++;
						}
					}	
						if($count == 0)
						{
							$this->template->loadData("activeLink", 
			array("ghgenerator" => array("general" => 1)));
							$this->template->loadContent("ghgenerator/index.php",array("user"=>$result2,"error"=>"Username Does'nt Exist"));

									
						}
						else
						{
							$match_date = date("Y-m-d");
							$time = strtotime($match_date);
							$expiry = $this->Setphdynamic->showexpiry();
							foreach($expiry->result() as $expirydate)
							{
								$day = $expirydate->days;
							}
							$expiry_date = date("Y-m-d", strtotime($match_date. ' + '.$day.' days'));
							$query = "select * from users where username='".$this->input->post('username')."'";
							$result = $this->db->query($query);
							foreach($result->result() as $row)
							{
								$user_id = $row->id;
							}
							$request =  $this->input->post('amount');  // retrieving the amount for requesting help
							$date = date("Y-m-d");
							$outstanding = $request;
							$dt = strtotime($date);
							$day = date("D", $dt);
							if(strtoupper($day)=='FRI')
							{
								$expire_date = date("Y-m-d", strtotime($date. '+3 days'));
								
							}
							else
							{
								$expire_date = date("Y-m-d", strtotime($date. '+2 days'));
							}
							
							$result2 = $this->Provide_help->showpaircount(array("amount_off"=>$request,"paired_with"=>'0',"user_id!="=>$user_id,"payment_type"=>$this->input->post('channel')));	

								if($result2>0)
									{
									$result2 = $this->Provide_help->showpair(array("amount_off"=>$request,"paired_with"=>'0',"user_id!="=>$user_id,"payment_type"=>$this->input->post('channel')));
									
										foreach ($result2 as $row2) 
											{
												if($outstanding>0)
												{

												$outstanding = $outstanding - $row2->amount_off;
											$data = array("pair_id"=>$row2->pair_id);
											$data2 = array("paired_with"=>$user_id,"match_date"=>$date,"expire_date"=>$expiry_date,"byy"=>'GH');
											$result3 = $this->Provide_help->updatehelp($data,$data2);
												if($result3>0)
												{
													$result5 = $this->Provide_help->showpair(array("pair_id" => $row2->pair_id));
													foreach($result5 as $row5)
													{
														$email_template = $this->home_model->get_email_template(4);
														if($email_template->num_rows() == 0) 
														{
															$this->template->error(lang("error_48"));
														}
														$email_template = $email_template->row();
														$result6 = $this->Provide_help->getuser();
														foreach($result6 as $row6)
														{
															if($row6->id == $row5->user_id)
															{
																$email = $row6->email;
														$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
														
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
															}
														}
														foreach($result6 as $row6)
														{
															if($row6->id == $row5->paired_with)
															{
																$email_template = $this->home_model->get_email_template(10);
													$email_template = $email_template->row();
													$email = $row6->email;
													$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
															}
															
														}
														

													}
													/*redirect('admin/ghgenerator/ghhistory');*/
												}
											}
												
											}
									}
									$result2 = $this->Provide_help->showpaircount(array("amount_off<"=>$outstanding,"paired_with"=>'0',"user_id!="=>$user_id,"payment_type"=>$this->input->post('channel')));	

								if($result2>0)
									{
									$result2 = $this->Provide_help->showpair(array("amount_off<"=>$outstanding,"paired_with"=>'0',"user_id!="=>$user_id,"payment_type"=>$this->input->post('channel')));
									/*echo '<pre>';
									print_r($result2);
									echo '</pre>';
									die;*/	
										foreach ($result2 as $row2) 
											{
												if($outstanding >=$row2->amount_off)
												{
												$outstanding = $outstanding - $row2->amount_off;

											$date=date("Y-m-d");
											$data = array("pair_id"=>$row2->pair_id);
											$dt = strtotime($date);
											$day = date("D", $dt);
											if(strtoupper($day)=='FRI')
											{
												$expire_date = date("Y-m-d", strtotime($date. '+3 days'));
												
											}
											else
											{
												$expire_date = date("Y-m-d", strtotime($date. '+2 days'));
											}
											$data2 = array("paired_with"=>$user_id,"match_date"=>$date,"expire_date"=>$expire_date,"byy"=>'GH');
											$result3 = $this->Provide_help->updatehelp($data,$data2);
												if($result3>0)
												{

													$result5 = $this->Provide_help->showpair(array("pair_id" => $row2->pair_id));
													foreach($result5 as $row5)
													{
														$email_template = $this->home_model->get_email_template(4);
														if($email_template->num_rows() == 0) 
														{
															$this->template->error(lang("error_48"));
														}
														$email_template = $email_template->row();
														$result6 = $this->Provide_help->getuser();
														foreach($result6 as $row6)
														{
															if($row6->id == $row5->user_id)
															{
																$email = $row6->email;
														$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
															}
														}
														foreach($result6 as $row6)
														{
															if($row6->id == $row5->paired_with)
															{
																$email_template = $this->home_model->get_email_template(10);
													$email_template = $email_template->row();
													$email = $row6->email;
													$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
															}
															
														}
														

													}

													
												}
											}



												
											}
											if($outstanding>0)
											{
												$checkremainder = "select * from ghremainder where user_id='".$user_id."'and payment_type='".$this->input->post('channel')."'";
												$checkremainder = $this->db->query($checkremainder);
												$checkremaindercount = $checkremainder->num_rows();
												if($checkremaindercount=='0')
												{
													$query="insert into ghremainder set user_id='".$user_id."',outstanding='".$outstanding."',payment_type='".$this->input->post('channel')."'";
													$this->db->query($query);
												}
												else
												{
													
													$query="update ghremainder set outstanding=outstanding+'".$outstanding."'where user_id='".$user_id."'and payment_type='".$this->input->post('channel')."'";
													$this->db->query($query);
												}
											}
											/*redirect('admin/ghgenerator/ghhistory');*/
									}

				// Auto Pairing With Lend Help If Lend Help Amount Is Greater Than Remainder Will Be Remains
								if($outstanding>0)
								{
									$result2 = $this->Provide_help->showpaircount(array("amount_off>"=>$outstanding,"paired_with"=>'0',"user_id!="=>$user_id,"payment_type"=>$this->input->post('channel')));	

								if($result2>0)
									{

									$result2 = $this->Provide_help->showpair(array("amount_off>"=>$outstanding,"paired_with"=>'0',"user_id!="=>$user_id,"payment_type"=>$this->input->post('channel')));
									/*echo '<pre>';
									print_r($result2);
									echo '</pre>';
									die;*/	
									$count = 0;
										foreach ($result2 as $row2) 
											{	
												if($count==0)
												{
												if($outstanding <$row2->amount_off)
												{
												$updateamountoff = $outstanding;
												$outstanding = $row2->amount_off-$outstanding ;

											$date=date("Y-m-d");
											$data = array("pair_id"=>$row2->pair_id);
											$dt = strtotime($date);
											$day = date("D", $dt);
											if(strtoupper($day)=='FRI')
											{
												$expire_date = date("Y-m-d", strtotime($date. '+3 days'));
												
											}
											else
											{
												$expire_date = date("Y-m-d", strtotime($date. '+2 days'));
											}
											$data2 = array("amount_off"=>$updateamountoff,"paired_with"=>$user_id,"match_date"=>$date,"expire_date"=>$expire_date,"byy"=>'GH');
											$result3 = $this->Provide_help->updatehelp($data,$data2);
												if($result3>0)
												{


													$result5 = $this->Provide_help->showpair(array("pair_id" => $row2->pair_id));
													foreach($result5 as $row5)
													{
														$pair = "insert into pair set provide_id='".$row5->provide_id."',user_id='".$row5->user_id."',amount_off='".$outstanding."',match_date='".$date."',expire_date='".$expire_date."',payment_type='".$row5->payment_type."'";
														$this->db->query($pair);
														$email_template = $this->home_model->get_email_template(4);
														if($email_template->num_rows() == 0) 
														{
															$this->template->error(lang("error_48"));
														}
														$email_template = $email_template->row();
														$result6 = $this->Provide_help->getuser();
														foreach($result6 as $row6)
														{
															if($row6->id == $row5->user_id)
															{
																$email = $row6->email;
														$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
															}
														}
														foreach($result6 as $row6)
														{
															if($row6->id == $row5->paired_with)
															{
																$email_template = $this->home_model->get_email_template(10);
													$email_template = $email_template->row();
													$email = $row6->email;
													$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
															}
															
														}
														

													}

													
												}
											}

										}
										$count++;
										$query ="delete from ghremainder where user_id='".$user_id."'and payment_type='".$this->input->post('channel')."'";
										
											$this->db->query($query);

												
											}
											
											redirect('admin/ghgenerator/ghhistory');
									}
									redirect('admin/ghgenerator/ghhistory');
								}
						
				// 		Auto Pairing With Lend Help If Lend Help Amount Is Greater Than Remainder Will Be Remains Ends Here			
									else
									{
										if($outstanding>0)
											{
												$checkremainder = "select * from ghremainder where user_id='".$user_id."'and payment_type='".$this->input->post('channel')."'";
												$checkremainder = $this->db->query($checkremainder);
												$checkremaindercount = $checkremainder->num_rows();
												if($checkremaindercount=='0')
												{
													$query="insert into ghremainder set user_id='".$user_id."',outstanding='".$outstanding."',payment_type='".$this->input->post('channel')."'";
													$this->db->query($query);
												}
												else
												{

													$query="update ghremainder set outstanding=outstanding+".$outstanding." where user_id='".$user_id."'and payment_type='".$this->input->post('channel')."'";
													
													$this->db->query($query);
												}
											}
										redirect('admin/ghgenerator/ghhistory');		
									}
						}	
		}
		if($this->input->post('username') && $this->input->post('lendhelpusername')!='')
		{	

			$result2 = $this->Provide_help->getuser();
					$count = 0;
					foreach($result2 as $row)
					{
						if(strcmp($row->username,$this->input->post('username')) == '0')
						{
							
							$count++;
						}
					}	
						if($count == 0)
						{
							$this->template->loadData("activeLink", 
			array("ghgenerator" => array("general" => 1)));
							$this->template->loadContent("ghgenerator/index.php",array("user"=>$result2,"error"=>"Gh Username Or Lend Help Username Does'nt Exist"));

									
						}
						else
						{
							$match_date = date("Y-m-d");
							$time = strtotime($match_date);
							$expiry = $this->Setphdynamic->showexpiry();
							foreach($expiry->result() as $expirydate)
							{
								$day = $expirydate->days;
							}
							$expiry_date = date("Y-m-d", strtotime($match_date. ' + '.$day.' days'));
							$query = "select * from users where username='".$this->input->post('username')."'";
							$result = $this->db->query($query);
							foreach($result->result() as $row)
							{
								$user_id = $row->id;
							}
							$query2 = "select * from users where username='".$this->input->post('lendhelpusername')."'";
							$lendhelpresult = $this->db->query($query2);
							foreach($lendhelpresult->result() as $lendhelprow)
							{
								$lendhelpid = $lendhelprow->id;
							}
							$request =  $this->input->post('amount');  // retrieving the amount for requesting help
							$date = date("Y-m-d");
							$outstanding = $request;
							$dt = strtotime($date);
							$day = date("D", $dt);
							if(strtoupper($day)=='FRI')
							{
								$expire_date = date("Y-m-d", strtotime($date. '+3 days'));
								
							}
							else
							{
								$expire_date = date("Y-m-d", strtotime($date. '+2 days'));
							}
							
							$result2 = $this->Provide_help->showpaircount(array("amount_off"=>$request,"user_id"=>$lendhelpid,"paired_with"=>'0',"user_id!="=>$user_id,"payment_type"=>$this->input->post('channel')));	

								if($result2>0)
									{
									$result2 = $this->Provide_help->showpair(array("amount_off"=>$request,"user_id"=>$lendhelpid,"paired_with"=>'0',"user_id!="=>$user_id,"payment_type"=>$this->input->post('channel')));
									
										foreach ($result2 as $row2) 
											{
												if($outstanding>0)
												{

												$outstanding = $outstanding - $row2->amount_off;
											$data = array("pair_id"=>$row2->pair_id);
											$data2 = array("paired_with"=>$user_id,"match_date"=>$date,"expire_date"=>$expiry_date,"byy"=>'GH');
											$result3 = $this->Provide_help->updatehelp($data,$data2);
												if($result3>0)
												{
													$result5 = $this->Provide_help->showpair(array("pair_id" => $row2->pair_id));
													foreach($result5 as $row5)
													{
														$email_template = $this->home_model->get_email_template(4);
														if($email_template->num_rows() == 0) 
														{
															$this->template->error(lang("error_48"));
														}
														$email_template = $email_template->row();
														$result6 = $this->Provide_help->getuser();
														foreach($result6 as $row6)
														{
															if($row6->id == $row5->user_id)
															{
																$email = $row6->email;
														$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
														
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
															}
														}
														foreach($result6 as $row6)
														{
															if($row6->id == $row5->paired_with)
															{
																$email_template = $this->home_model->get_email_template(10);
													$email_template = $email_template->row();
													$email = $row6->email;
													$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
															}
															
														}
														

													}
													/*redirect('admin/ghgenerator/ghhistory');*/
												}
											}
												
											}
									}	



						}
					
						redirect('admin/ghgenerator/ghhistory');

	}					
	/*
	$bonus = 0;
		    $this->form_validation->set_rules('amount', 'User Name', 'trim|required');		
			$startdate = date("Y-m-d");
			$expiry_date = date("Y-m-d", strtotime($startdate. ' + 2 days'));
					$time = strtotime($startdate);
					$enddate = date("Y-m-d", strtotime("+1 month", $time));
			$result = $this->Provide_help->checkprofile(array("id"=>$this->input->post('username')));
					foreach($result as $row)
					{
						$checkbonus = $this->Referel_model->showbonus(array("status"=>'0',"user_id"=>$this->input->post('username')));
						if($checkbonus->num_rows() > 0)
						{
							$bonussum = $this->Referel_model->bonussum(array("status"=>'0',"user_id"=>$this->input->post('username')));
							foreach ($bonussum->result() as $sum) {
							
							$bonus = $sum->amount;
							}
							$updatebonus = $this->Referel_model->updatebonus(array("status"=>'0',"user_id"=>$user_id),array("status"=>"1","date_used"=>$startdate));
						}
						if($row->profile_pic == '')
						{
							$yieldamount = $this->input->post('amount')*0.3+$this->input->post('amount');
							$yieldamount2 = $this->input->post('amount')*0.3;
						}
						else
						{
							$yieldamount = $this->input->post('amount')/2+$this->input->post('amount');
							$yieldamount2 = $this->input->post('amount')/2;
						}
					}
			$result3 = $this->Provide_help->checkhelp(array("user_id"=>$this->input->post('username')));
					
					if($result3 == 0)
					{

					if($this->input->post('amount') >=50 && $this->input->post('amount')<=499)
					{
						$bonus = $bonus + 20;
					}
					if($this->input->post('amount')>=500 && $this->input->post('amount')<=2999)
					{
						$bonus = $bonus + 50;
					}
					if($this->input->post('amount')>=3000)
					{
						$bonus = $bonus + 100;
					}
					}
					

			$data=array("user_id" => $this->input->post('username'),
						"amount_off" => $this->input->post('amount'),
						"yield_amount" => $yieldamount,
						"yield_amount2" => $yieldamount2,
						"total_confirmed" => "0",
						"bonus" => $bonus,
						"start_date" => $startdate,
						"end_date" => $enddate,
						"expire_date" => $expiry_date,
						"status" => 'inprogress',
						"cred_score" => '5',
						"by" => 'GH');
					$checkrequesthelp = $this->Provide_help->showhelps2count(array("user_id"=>'0',"amount_off"=>$this->input->post('amount'),"status"=>'inprogress'));
					if($checkrequesthelp > 0)
					{
						
						$getrequesthelp = $this->Provide_help->showhelps2(array("user_id"=>'0',"amount_off"=>$this->input->post('amount'),"status"=>'inprogress'));
						foreach ($getrequesthelp as $row) {
							$result = $this->Provide_help->updatehelp(array("ph_id"=>$row->ph_id),array("user_id"=>$this->input->post('username'),"yield_amount"=>$yieldamount,"yield_amount2" => $yieldamount2,"bonus"=>$bonus,"start_date"=>$startdate,"end_date"=>$enddate,"match_date"=>$startdate,"expire_date" => $expiry_date,"cred_score"=>'5',"payment_confirm"=>'awaiting',"by"=>'GH'));
								redirect('admin/ghgenerator');
							
						}
		}
		*/
		
		
		else
		{
		$result2 = $this->Provide_help->getuser();
		$result3 = $this->Provide_help->showhelp3();
		$this->template->loadData("activeLink", 
			array("ghgenerator" => array("general" => 1)));
		$this->template->loadContent("ghgenerator/index.php",array("user"=>$result2));
		}
	}
	public function ghhistory()
	{
		$result = $this->Provide_help->showpair2(array("byy"=>"GH"));
		$result2 = $this->Provide_help->getuser();
		$this->template->loadData("activeLink", 
			array("ghhistory" => array("general" => 1)));
		$this->template->loadContent("ghgenerator/history.php",array("help"=>$result,"user"=>$result2));
	}
	public function ghremainder()
	{
		/*$result = $this->Provide_help->showpair(array("byy"=>"GH"));
		$result2 = $this->Provide_help->getuser();*/
		$query ="select * from ghremainder";
		$query = $this->db->query($query);
		$queryresult = $query->result();
		$user = "select * from users";
		$user = $this->db->query($user);
		$userresult = $user->result();
		$this->template->loadData("activeLink", 
			array("ghremainder" => array("general" => 1)));
		$this->template->loadContent("ghgenerator/remainder.php",array("remainder"=>$queryresult,"user"=>$userresult));
	}
	
	
	
}