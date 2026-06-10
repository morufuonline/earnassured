<?php defined('BASEPATH') OR exit('No direct script access allowed');
require APPPATH . '/libraries/REST_Controller.php';
class Provide_Api extends CI_Controller 
{

	public function __construct() 
	{
		parent::__construct();
		$this->load->model("attendance");
		$this->load->model("Provide_help");
		$this->load->model("Referel_model");
		$this->load->model("Setphdynamic");
		$this->load->model("home_model");
		$this->load->model("accountupdate");
		/*if(!$this->user->loggedin) {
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
		$this->template->loadData("activeTab", 
			array("provide" => array("general" => 1)));*/
		
	}

	public function index($id=null,$channel=null,$amount1=null)
	{
		if(isset($channel))
		{ $amount1 = $amount1;
			global $profit;
			$phamount = $this->Setphdynamic->showminimumph();
			$bonus = 0;
			global $accountstatus; // variable to check wheather user enter their account detail or not
			$user_id = $id;
			$accountcheck = $this->Provide_help->checkaccount(array('id'=>$user_id)); // fetching the account detail from users table
			foreach ($accountcheck as $account) 
			{   if($channel=='bitcoin')
				{
					if($account->bitcoin =='')
					{
					$accountstatus = 0;
					}
					else
					{
					$accountstatus = 1;
					}	
				}
				else
				{
					if($account->accountno =='')
					{
						$accountstatus = 0;
					}
					else
					{
						$accountstatus = 1;
					}
				}				
			}
			if($accountstatus == 1)
			{
				$date = date("Y-m-d");
				$result4 = $this->Provide_help->bidamount(array("user_id"=>$user_id,"start_date<="=>$date,"end_date>="=>$date));
			
				foreach($result4 as $row)
				{
					$getamount = $row->amount_off;
					if($row->amount_off != '') // if the user helped once or more in 30 days
					{
					
						if($amount1 <= 5000-$row->amount_off && 5000-$row->amount_off!=0)
						{
							$release = $this->Setphdynamic->showrelease();
							foreach($release->result() as $releaseday)
							{
								$releasedays = $releaseday->days;
							}
							$startdate = date("Y-m-d");
							$time = strtotime($startdate);
							$enddate = date("Y-m-d", strtotime($startdate. ' + '.$releasedays.' days'));
							$result = $this->Provide_help->checkprofile(array("id"=>$user_id));
							/*$checkbonus = $this->Referel_model->showbonus(array("status"=>'0',"user_id"=>$user_id)); // FOR CHECKING REFERAL BONUS
							if($checkbonus->num_rows() > 0)
							{
							$bonussum = $this->Referel_model->bonussum(array("status"=>'0',"user_id"=>$user_id)); // FOR CHECKING REFERAL BONUS
								foreach ($bonussum->result() as $sum) 
								{
								
								$bonus = $sum->amount;
								}
							$updatebonus = $this->Referel_model->updatebonus(array("status"=>'0',"user_id"=>$user_id),array("status"=>"1","date_used"=>$startdate)); //FOR UPDATING REFERAL BONUS
							}*/
							foreach($result as $row)     // CHECKING PROFILE PIC AND GENERATING YIELD AMOUNT
							{
								if($row->profile_pic == '' && $channel=='bitcoin')
								{
								$yield = $this->Setphdynamic->showyield(array("payment_type"=>"bitcoin","image"=>"no"));
									foreach($yield->result() as $amount)
									{
										$profit = $amount->per/100;
									}
								$yieldamount = $amount1*$profit+$amount1;
								$yieldamount2 = $amount1*$profit;
								}
								if($channel=='bitcoin' && $row->profile_pic!='')
								{
									$yield = $this->Setphdynamic->showyield(array("payment_type"=>"bitcoin","image"=>"yes"));
									foreach($yield->result() as $amount)
									{
										$profit = $amount->per/100;
									}
									$yieldamount = $amount1*$profit+$amount1;
									$yieldamount2 = $amount1*$profit;
								}
					
								if($channel=='perfect money' && $row->profile_pic!='')
								{
									$yield = $this->Setphdynamic->showyield(array("payment_type"=>"perfect money","image"=>"yes"));
									foreach($yield->result() as $amount)
									{
										$profit = $amount->per/100;
									}
									$yieldamount = $amount1*$profit+$amount1;
									$yieldamount2 = $amount1*$profit;	
								}
								if($channel=='perfect money' && $row->profile_pic=='')
								{
									$yield = $this->Setphdynamic->showyield(array("payment_type"=>"perfect money","image"=>"no"));
									foreach($yield->result() as $amount)
									{
										$profit = $amount->per/100;
									}

									$yieldamount = $amount1*$profit+$amount1;
									$yieldamount2 = $amount1*$profit;
								}
							}	
							$result3 = $this->Provide_help->checkhelp(array("user_id"=>$user_id));  //CHECKING WHEATHER USER ALREADY DONATED OR NOT
							
							if($result3 == 0)
							{
								if($channel == 'perfect money')
								{
									$onetime = $this->Setphdynamic->showbonuslocal();
									foreach($onetime->result() as $onetimebonus)
									{
										$from = $onetimebonus->from;
										$to = $onetimebonus->to;
										$per = $onetimebonus->per;
										if($amount1 >=$from && $amount1<=$to)
										{
											$bonus = $bonus+$per;
										}
									}

									
								}
								if($channel == 'bitcoin')
								{
									$onetime = $this->Setphdynamic->showbonus();
									foreach($onetime->result() as $onetimebonus)
									{
										$from = $onetimebonus->from;
										$to = $onetimebonus->to;
										$per = $onetimebonus->per;
										if($amount1 >=$from && $amount1<=$to)
									{
										$bonus = $bonus+$per;
									}
									}

									
								}
							}
						$data=array("user_id" => $user_id,
							"amount_off" => $amount1,
							"yield_amount" => $yieldamount,
							"outstanding" => $amount1,
							"one_time_bonus" => $bonus,
							"start_date" => $startdate,
							"end_date" => $enddate,
							"req_amount" => $yieldamount+$bonus,
							"req_status" =>'',
							"payment_type" => $channel);
						
							
								$checkrequesthelp = $this->Provide_help->showhelps2count(array("user_id"=>$user_id,"status"=>'inprogress',"payment_confirm!="=>'Payment Failed'));
								
									$result = $this->Provide_help->add_help($data);
									if($result>0)
									{
										//$result2 = $this->Provide_help->updatescore($user_id,'5');
										$email_template = $this->home_model->get_email_template(5);
										if($email_template->num_rows() == 0) 
										{
											$this->template->error(lang("error_48"));
										}
										$email_template = $email_template->row();
										$result6 = $this->Provide_help->getuser();
										foreach($result6 as $row6)
										{
											if($row6->id == $user_id)
											{
												$email = $row6->email;
												$this->common->send_email($email_template->title,
											 $email_template->message, $email);
											}
											/*if($row6->id == $row5->paired_with)
											{
												$email = $row6->email;
												$this->common->send_email($email_template->title,
											 $email_template->message, $email);
											}*/
											
										}
										

										//redirect('provide/transactionhistory');
									echo "redirect('provide/transactionhistory')";
									
									}
									else
									{
										echo 'error in the query';
									}
								
								
						
						}
							
						if(5000-$getamount==0)
						{
							$date = date("Y-m-d");
							$user_id = $this->user->info->ID;
							$phamount = $this->Setphdynamic->showminimumph();
							$result = $this->Provide_help->bidamount(array("user_id"=>$user_id,"start_date<="=>$date,"end_date>="=>$date));
							$error ='You Have Already Lend Help Of 5000 This Month.Please Lend Help On Next Month';
							$this->template->loadData("activeLink", array("newdonation" => array("general" => 1)));
							//$this->template->loadContent("provide/index.php",array("bidamount"=>$result,"phamount" =>$phamount->result(),"error"=>$error));
							
							///// Amar start ////
							echo form_open(site_url("provide/provide"), array("class" => "form-horizontal")) ?>

							<?php
							if(!empty($error))
							{
							?>
							<div class="alert alert-danger">
							<p style="color:red">
							<?php
							print_r($error);
							?>
							</p>
							</div>
							<?php
							}

							foreach($phamount->result() as $row)
							{
							echo $row->ph_amount;
							}
							
							foreach($result as $row)
							{ 
							if($row->amount_off=='')
							{
							foreach($phamount as $row2)
							{
							echo '5000';
							}
							}
							else
							{	
							echo 5000-$row->amount_off;

							}

							}
							?> </label>
							<br>
							<input type="submit" class="btn btn-primary" value="Confirm Donation">
							<?php echo form_close(); 

									///// Amar ////
						}
						else
						{
							$date = date("Y-m-d");	
							$user_id = $id;
							$phamount = $this->Setphdynamic->showminimumph();
							$result = $this->Provide_help->bidamount(array("user_id"=>$user_id,"start_date<="=>$date,"end_date>="=>$date));
							$error ='You Must Enter The Amount Less Than Or Equal To Maximum Lend Help Amount';
							$this->template->loadData("activeLink", array("newdonation" => array("general" => 1)));
							//$this->template->loadContent("provide/index.php",array("bidamount"=>$result,"phamount" =>$phamount->result(),"error"=>$error));
								///// Amar start ////
							echo form_open(site_url("provide/provide"), array("class" => "form-horizontal")) ?>

							<?php
							if(!empty($error))
							{
							?>
							<div class="alert alert-danger">
							<p style="color:red">
							<?php
							print_r($error);
							?>
							</p>
							</div>
							<?php
							}

							foreach($phamount->result() as $row)
							{
							echo $row->ph_amount;
							}
							
							foreach($result as $row)
							{ 
							if($row->amount_off=='')
							{
							foreach($phamount as $row2)
							{
							echo '5000';
							}
							}
							else
							{	
							echo 5000-$row->amount_off;

							}

							}
							?> </label>
							<br>
							<input type="submit" class="btn btn-primary" value="Confirm Donation">
							<?php echo form_close(); 

									///// Amar ////
							
						//redirect('provide/provide');
						}
					}
					else // If The User Is Not Provided Help Since 30 days
					{	
						foreach($phamount->result() as $minph)
						{
							if($minph->ph_amount <= $this->input->post('amount') && $this->input->post('amount')<='5000')
							{

								$release = $this->Setphdynamic->showrelease();
								foreach($release->result() as $releaseday)
								{
									$releasedays = $releaseday->days;
								}
								$startdate = date("Y-m-d");
								$time = strtotime($startdate);
								$enddate = date("Y-m-d", strtotime($startdate. ' + '.$releasedays.' days'));
								$result = $this->Provide_help->checkprofile(array("id"=>$user_id));
								foreach($result as $row) // checking wheather user already provided help or not
								{

									/*$checkbonus = $this->Referel_model->showbonus(array("status"=>'0',"user_id"=>$user_id));
									if($checkbonus->num_rows() > 0)
									{
									$bonussum = $this->Referel_model->bonussum(array("status"=>'0',"user_id"=>$user_id));
										foreach ($bonussum->result() as $sum) 
										{
										
										$bonus = $sum->amount;
										}
										$updatebonus = $this->Referel_model->updatebonus(array("status"=>'0',"user_id"=>$user_id),array("status"=>"1","date_used"=>$startdate));
									}*/

									if($row->profile_pic == '' && $this->input->post('channel')=='bitcoin')
									{
										$yield = $this->Setphdynamic->showyield(array("payment_type"=>"bitcoin","image"=>"no"));
										foreach($yield->result() as $amount)
										{
											$profit = $amount->per/100;
										}
										$yieldamount = $this->input->post('amount')*$profit+$this->input->post('amount');
										$yieldamount2 = $this->input->post('amount')*$profit;
									}
									if($this->input->post('channel')=='bitcoin' && $row->profile_pic!='')
									{
										$yield = $this->Setphdynamic->showyield(array("payment_type"=>"bitcoin","image"=>"yes"));
										foreach($yield->result() as $amount)
										{
											$profit = $amount->per/100;
										}
										$yieldamount = $this->input->post('amount')*$profit+$this->input->post('amount');
										$yieldamount2 = $this->input->post('amount')*$profit;
									}
						
									if($this->input->post('channel')=='perfect money' && $row->profile_pic!='')
									{
										$yield = $this->Setphdynamic->showyield(array("payment_type"=>"perfect money","image"=>"yes"));
										foreach($yield->result() as $amount)
										{
											$profit = $amount->per/100;
										}
										$yieldamount = $this->input->post('amount')*$profit+$this->input->post('amount');
										$yieldamount2 = $this->input->post('amount')*$profit;	
									}
									if($this->input->post('channel')=='perfect money' && $row->profile_pic=='')
									{
										$yield = $this->Setphdynamic->showyield(array("payment_type"=>"perfect money","image"=>"no"));
										foreach($yield->result() as $amount)
										{
											$profit = $amount->per/100;
										}
										$yieldamount = $this->input->post('amount')*$profit+$this->input->post('amount');
										$yieldamount2 = $this->input->post('amount')*$profit;
									}
								}
								$result3 = $this->Provide_help->checkhelp(array("user_id"=>$user_id));
								
								if($result3 == 0)
								{
									if($this->input->post("channel") == 'perfect money')
									{
										$onetime = $this->Setphdynamic->showbonuslocal();
										foreach($onetime->result() as $onetimebonus)
										{
											$from = $onetimebonus->from;
											$to = $onetimebonus->to;
											$per = $onetimebonus->per;
											if($this->input->post('amount') >=$from && $this->input->post('amount')<=$to)
											{
												$bonus = $bonus+$per;
											}
										}

						
									}
									if($this->input->post("channel") == 'bitcoin')
									{
									$onetime = $this->Setphdynamic->showbonus();
										foreach($onetime->result() as $onetimebonus)
										{
										$from = $onetimebonus->from;
										$to = $onetimebonus->to;
										$per = $onetimebonus->per;
											if($this->input->post('amount') >=$from && $this->input->post('amount')<=$to)
											{
												$bonus = $bonus+$per;
											}
										}

						
									}
								}
			
							$data=array("user_id" => $user_id,
							"amount_off" => $this->input->post('amount'),
							"yield_amount" => $yieldamount,
							"outstanding" => $this->input->post('amount'),
							"one_time_bonus" => $bonus,
							"start_date" => $startdate,
							"end_date" => $enddate,
							"req_amount" => $yieldamount+$bonus,
							"req_status" =>'',
							"payment_type" => $this->input->post('channel'));
							
							$result = $this->Provide_help->add_help($data);
							if($result>0)
							{
								$email_template = $this->home_model->get_email_template(5);
										if($email_template->num_rows() == 0) 
										{
											$this->template->error(lang("error_48"));
										}
										$email_template = $email_template->row();
										$result6 = $this->Provide_help->getuser();
										foreach($result6 as $row6)
										{
											if($row6->id == $user_id)
											{
												$email = $row6->email;
												$this->common->send_email($email_template->title,
											 $email_template->message, $email);
											}
											/*if($row6->id == $row5->paired_with)
											{
												$email = $row6->email;
												$this->common->send_email($email_template->title,
											 $email_template->message, $email);
											}*/
											
										}
								//$result2 = $this->Provide_help->updatescore($user_id,'5');

								redirect('provide/transactionhistory');
							
							
							}
							else
							{
								echo 'error in the query';
							}
								
								
							

						}
						else
						{
							$date = date("Y-m-d");
							$user_id = $this->user->info->ID;
							$phamount = $this->Setphdynamic->showminimumph();
							$result = $this->Provide_help->bidamount(array("user_id"=>$user_id,"start_date<="=>$date,"end_date>="=>$date));
							if($this->input->post('amount')>='5000') // If user entered amount greater than 5000 display the message
							{
								$error ='You Must Enter Amount Less Than Or Equal To Maximum Lend Help Amount';
							} 
							else
							{
							$error ='You Must Enter The Amount Greater Than Or Equal To Min Lend Help Amount';
							}
							$this->template->loadData("activeLink", array("newdonation" => array("general" => 1)));
							//$this->template->loadContent("provide/index.php",array("bidamount"=>$result,"phamount" =>$phamount->result(),"error"=>$error));
							
							//////////// Amar Start ////
							
								
	     echo form_open(site_url("provide/provide"), array("class" => "form-horizontal")) ?>
	    	
	    	<?php
	    	if(!empty($error))
	    	{
	    		?>
	    		<div class="alert alert-danger">
	    	<p style="color:red">
	    	<?php
	    		print_r($error);
	    	?>
	    </p>
	    </div>
	    <?php
	    }
	   
	    	
	    		foreach($phamount->result() as $row)
	    		{
	    			echo $row->ph_amount;
	    		}
	    		
	    	foreach($result as $row)
	    		{ 
	    			if($row->amount_off=='')
	    			{
	    				foreach($phamount->result() as $row2)
	    				{
	    				echo '5000';
	    				}
	    			}
	    			else
	    			{	
	    					echo 5000-$row->amount_off;
	    				
	    			}

	    		}
	    		?> 
	    <?php echo form_close(); 
	    	
							//////////// Amar end ////
							
							
							
						}

					}
		


		}
	}
}
		else // Redirect the user to Enter account detail if don't have account detail
		{
			if($channel=='bitcoin')
			{
				echo '<script>alert("“Add your Bitcoin Currency Account”");</script>';


			}
			else
			{
				echo '<script>alert("“Add your Perfect Money Account Details”");</script>';
			}

			/*$date = date("Y-m-d");
			$user_id = $this->user->info->ID;
			$phamount = $this->Setphdynamic->showminimumph();
			$result = $this->Provide_help->bidamount(array("user_id"=>$user_id,"start_date<="=>$date,"end_date>="=>$date));
			$this->template->loadData("activeLink", 
			array("newdonation" => array("general" => 1)));
			$this->template->loadContent("provide/index.php",array("bidamount"=>$result,"phamount" =>$phamount->result()));*/
			$result = $this->accountupdate->showurl(array("id"=>$user_id));
			$this->template->loadData("activeLink", 
			array("accountdetails" => array("general" => 1)));
			///$this->template->loadContent("account/index.php",array("result" => $result));
			
			
			
			/////////// Amar /////
				
 echo lang("calculhmac(clent, data)tn_510") ?>

<?php echo lang("ctn_535") ?></p>
		
		  
        	  <?php echo form_open(site_url("account/account/"), array("class" => "form-horizontal")); ?>
        	    	<h5> You Must Provide The Account Detail First </h5>
        	    	<label>My BitCoin Address</label>
        	    	<?php
        	    	foreach($result as $row)
        	    	{
        	    		?>
        	    	<input type="text" class="form-control" name="bitcoin" value="<?php echo $row->bitcoin; ?>" required>
        			<?php
        			}
        		?>	
        	    	<br>
        			<input type="submit" class="btn btn-primary" value="SAVE">
        			  <?php echo form_close(); ?>
		  
        	  <?php echo form_open(site_url("account/account/"), array("class" => "form-horizontal")); ?>
        	    	<h5> You Must Provide The Perfect Money Account Detail First </h5>
        	    	<label>My Perfect Money Account</label>
        	    	<?php
        	    	foreach($result as $row)
        	    	{
        	    		?>
        	    	<input type="text" class="form-control" name="bankname" value="<?php echo $row->bankname; ?>" required>
        			<?php
        			}
        			
        		?>	
        	    	<br>
        	    	<label>My Perfect Money Name</label>
        	    	<?php
        	    	foreach($result as $row)
        	    	{
        	    		?>
        	    	<input type="text" class="form-control" name="accountname" value="<?php echo $row->accountname; ?>" required>
        			<?php
        			}
        			
        		?>	<br>
        			<label>Email</label>
        	    	<?php
        	    	foreach($result as $row)
        	    	{
        	    		?>
        	    	<input type="text" class="form-control" name="accountno" value="<?php echo $row->accountno; ?>" required>
        			<?php
        			}
        			
        		?>	
        	    	<?php
        	    	foreach($result as $row)
        	    	{
        	    		?>
        	    	<input type="text" class="form-control" name="ifsccode" value="<?php echo $row->ifsccode; ?>" required>
        			<?php
        			}
        			
        		?>	
        		<br>
        	    	<input type="submit" class="btn btn-primary" value="SAVE">
        			  <?php echo form_close(); 
			/////////// Amar /////
			
			

		}
		}
			else
			{
				$date = date("Y-m-d");
				$user_id = $id;
				$phamount = $this->Setphdynamic->showminimumph();
				$result = $this->Provide_help->bidamount(array("user_id"=>$user_id,"start_date<="=>$date,"end_date>="=>$date));
			$this->template->loadData("activeLink", 
				array("newdonation" => array("general" => 1)));
			//$this->template->loadContent("provide/index.php",array("bidamount"=>$result,"phamount" =>$phamount->result()));

			
			//////  Amar Star ////

				echo form_open(site_url("provide/provide"), array("class" => "form-horizontal")) ?>

				<?php
				if(!empty($error))
				{
				?>
				<div class="alert alert-danger">
				<p style="color:red">
				<?php
				print_r($error);
				?>
				</p>
				</div>
				<?php
				}

				foreach($phamount->result() as $row)
				{
				echo $row->ph_amount;
				}

				foreach($result as $row)
				{ 
				if($row->amount_off=='')
				{
				foreach($phamount as $row2)
				{
				echo '5000';
				}
				}
				else
				{	
				echo 5000-$row->amount_off;

				}

				}
				?> </label>
				<br>
				<input type="submit" class="btn btn-primary" value="Confirm Donation">
				<?php echo form_close(); 

			//////  Amar end ////
			}
	}
	
	public function makepayment($id=null)
	{	
	  if(isset($id))
		{
		$result2=array();
		$result3=array();
		$result1=array();
		
		$user_id = $id;
		if($this->input->post("pair_id") && !$this->input->post("extend"))
		{
			$config['upload_path'] = 'uploads';
		    $config['allowed_types'] = 'gif|jpg|jpeg|png|pdf';
		    $config['max_size'] = '5000';
		    $this->load->library('upload', $config);
		    if ( ! $this->upload->do_upload('pic')) {
		        echo $this->upload->display_errors();
		    } 
		    	else 
		    	{

		   		  //here $file_data receives an array that has all the info
			  	//pertaining to the upload, including 'file_name'
		        $file_data = $this->upload->data();
		        $file = array('proof'=> $file_data['file_name']
		        );
		        $data = array('pair_id' => $this->input->post("pair_id"));
		        $result = $this->Provide_help->uploadproof($data,$file);
		        redirect('/provide/provide/makepayment');
				}
		}
		if($this->input->post("extend"))
		{
			$result = $this->Provide_help->extenddate(array("user_id"=>$this->input->post('userid'),'paired_with'=>$this->input->post('paired_with'),"pair_id"=>$this->input->post('pair_id'),"status"=>'0'));
			redirect('/provide/provide/makepayment');
		}
		else
		{
		
		$result = $this->Provide_help->makepayment($user_id);
		$result2 = $this->Provide_help->getuser();
		//$this->template->loadData("activeLink", 
		//	array("makepayment" => array("general" => 1)));
		//$this->template->loadContent("provide/makepayment.php",array("result" => $result,"user"=>$result2));
		
		foreach ($result as $row) 
	    {
	    	if($row->paired_with!='0') // IF USER IS PAIRED
	    	{
			$result1["pair_id"] = $row->pair_id;
			$result1["amount_off"] = $row->amount_off;
			$result1["match_date"] = $row->match_date;
			$result1["expire_date"] = $row->expire_date;
			
				//echo json_encode($result);
	    	/*echo '<tr>';
	    	echo '<td>'.$row->pair_id.'</td>';
	    	echo '<td>'.$row->amount_off.'</td>';
	    	echo '<td>'.$row->match_date.'</td>';
	    	echo '<td>'.$row->expire_date.'</td>';*/
		    	foreach($result2 as $row2)
		    	{
		    		if($row2->id == $row->paired_with)
		    		{
						$result1["username"] = $row2->username;
		    			//echo '<td>'.$row2->username.'</td>';
		    			if($row->payment_type=='perfect money')
		    			{
							$result1["bankname"] = $row2->bankname;
							$result1["accountno"] = $row2->accountno;
							$result1["accountname"] = $row2->accountname;
							$result1["ifsccode"] = $row2->ifsccode;
							//echo '<td style="width:50px"><p>PERFECT MONEY ACCOUNT:'.$row2->bankname.'</p><br><p>PERFECT MONEY NAME'.$row2->accountno.'</p><br><p>EMAIL:'.$row2->accountname.'</p><br><p>PHONE:'.$row2->ifsccode.'</p></td>';
		    			}
		    			else
		    			{
							$result1["BITCOIN ADDRESS"] = $row2->bitcoin;
							//echo '<td>BITCOIN ADDRESS:'.$row2->bitcoin.'</td>';
						}
					}
		    	}
		    	if($row->payment_confirm=='')
		    	{
		    		$date = date("Y-m-d");
		    		if($row->proof == '')
		    		{
						$result1["Provide Payment Proof"] = $row->pair_id;
		    			//echo '<td><button class="btn btn-success pro-pay" data-toggle="modal" data-target=#providepayment'.$row->pair_id.'>Provide Payment Proof</button></td>';
		    		}
		    		else
		    		{
						$result1["View Attached Proof"] = $row->pair_id;
		    			//echo '<td><button class="btn btn-success pro-pay" data-toggle="modal" data-target=#attachedproof'.$row->pair_id.'>View Attached Proof</button></td>';
		    		}
					$result1["Contact Recipient"] = $row->pair_id;
		    		//echo '<td><button class="btn btn-success con-rec" data-toggle="modal" data-target=#contact'.$row->pair_id.'>Contact Recipient</button></td>';
			    	/*if($date == $row->expire_date)
			    	{
			    		echo '<td><button class="btn btn-success cnrm" data-toggle="modal" data-target=#extend'.$row->ph_id.'>Extend</button>';
			    	}*/
		    	}
		    	else
		    	{
					$result1["payment_confirm"] = $row->payment_confirm;
					$result1["Contact Recipient"] = $row->pair_id;
		    		//echo '<td>'.$row->payment_confirm.'</td>';
		    		//echo '<td><button class="btn btn-success" data-toggle="modal" data-target=#contact'.$row->pair_id.'>Contact Recipient</button></td>';
			    	$date = date("Y-m-d");
			    	/*if($date > $row->expire_date && $row->payment_confirm=='awaiting')
				    	{
				    		echo '<td><button class="btn btn-success" data-toggle="modal" data-target=#extend'.$row->ph_id.'>Extend</button>';
				    	}*/

		    	}
		    }

		    if($row->paired_with=='0') // IF USER IS NOT YET PAIRED
	    	{
				$result1["pair_id"] = $row->pair_id;
				$result1["amount_off"] = $row->amount_off;
				$result1["match_date"] = $row->match_date;
				$result1["expire_date"] = $row->expire_date;
				
	    	/*echo '<tr>';
	    	echo '<td>'.$row->pair_id.'</td>';
	    	echo '<td>'.$row->amount_off.'</td>';
	    	echo '<td>'.$row->match_date.'</td>';
	    	echo '<td>'.$row->expire_date.'</td>';*/
		    	/*foreach($user as $row2)
		    	{
		    		if($row2->id == $row->paired_with)
		    		{
		    			echo '<td>'.$row2->username.'</td>';
		    			
							echo '<td style="width:50px"><p>BANK NAME:'.$row2->bankname.'</p><br><p>Ac.No'.$row2->accountno.'</p><br><p>Account Name:'.$row2->accountname.'</p><br><p>IFSC:'.$row2->ifsccode.'</p></td>';
						
						/*echo '<td>'.$row2->bitcoin.'</td>';
						
					}
		    	}*/
			$result1["RECIPIENT"] = 'MATCHING NOT DONE';	
			$result1["PAYMENT DETAILS"] = 'MATCHING NOT DONE';	
			$result1["ACTION"] = 'MATCHING NOT DONE';	
			$result1["Contact Recipient"] = 'MATCHING NOT DONE';	
		   /* echo '<td>MATCHING NOT DONE </td>';
		    echo '<td>MATCHING NOT DONE</td>';
		    echo '<td>MATCHING NOT DONE</td>';
		    echo '<td>MATCHING NOT DONE</td>';*/
		    	/*if($row->payment_confirm=='')
		    	{
		    		$date = date("Y-m-d");
		    		if($row->proof == '')
		    		{
		    			echo '<td><button class="btn btn-success pro-pay" data-toggle="modal" data-target=#providepayment'.$row->ph_id.'>Provide Payment Proof</button></td>';
		    		}
		    		else
		    		{
		    			echo '<td><button class="btn btn-success pro-pay" data-toggle="modal" data-target=#attachedproof'.$row->ph_id.'>View Attached Proof</button></td>';
		    		}
		    		echo '<td><button class="btn btn-success con-rec" data-toggle="modal" data-target=#contact'.$row->ph_id.'>Contact Recipient</button></td>';
			    	if($date == $row->expire_date)
			    	{
			    		echo '<td><button class="btn btn-success cnrm" data-toggle="modal" data-target=#extend'.$row->ph_id.'>Extend</button>';
			    	}
		    	}*/
		    	/*else
		    	{
		    		echo '<td>'.$row->payment_confirm.'</td>';
		    		echo '<td><button class="btn btn-success" data-toggle="modal" data-target=#contact'.$row->ph_id.'>Contact Recipient</button></td>';
			    	$date = date("Y-m-d");
			    	/*if($date > $row->expire_date && $row->payment_confirm=='awaiting')
				    	{
				    		echo '<td><button class="btn btn-success" data-toggle="modal" data-target=#extend'.$row->ph_id.'>Extend</button>';
				    	}

		    	}*/
		    }
			array_push($result3,$result1);
		
	    }
		$result2=array(
			'status'=>'true',
			'message'=>'Success',
			'data'=>$result3);
		echo json_encode($result2);
	}
	}
	else
		{
			$result=array(
			'status'=>'false',
			'message'=>'All Field Require',
			);
			echo json_encode($result);
		}
	}
	
	//http://bbomplusfranchising.com/earnassured/provide_api/transactionhistory/57/57
	//http://bbomplusfranchising.com/earnassured/provide_api/transactionhistory/id/ph_id
	public function transactionhistory($id=null,$ph_id=null)
	{
		if(isset($id))
		{
			$user_id = $id;
			$ph_id = $ph_id;
			if(isset($_POST['ph_id']))
			{
				$result = $this->Provide_help->deductscore($user_id,'5');
				if($result>0)
				{
					$result2 = $this->Provide_help->deletehelp(array("ph_id"=>$ph_id));
					if($result2>0)
					{
						redirect('provide/provide/transactionhistory');
					}
				}
			}
			//echo $user_id = $id;
			$this->template->loadData("activeLink", 
				array("transactionhistory" => array("general" => 1)));
			$result = $this->Provide_help->showhelps(array("user_id"=>$user_id));
			//$this->template->loadContent("provide/transactionhistory.php",array("result" => $result));
			
			$result1 =array();
			foreach ($result as $row) 
			{
				$result=array("provide_id" => $row->provide_id,
				"amount_off" => $row->amount_off,
				"outstanding" => $row->outstanding,
				"one_time_bonus" => $row->one_time_bonus,
				"yield_amount" => $row->yield_amount,
				"start_date" => $row->start_date,
				"end_date" => $row->end_date,
				"req_amount" => $row->req_amount,
				);
				array_push($result1,$result);
			}
				$result=array(
			'status'=>'true',
			'message'=>'Success',
			'data'=>$result1,);
				echo json_encode($result);
				
		}
		else
		{
			$result=array(
			'status'=>'false',
			'message'=>'All Field Require',
			);
			echo json_encode($result);
		}
	   
	}
	// http://localhost/earnassured_25_04/index.php/provide_api/allpayment/57
	// 
	public function allpayment($id=null)
	{	
		if(isset($id))
		{
			$result1 = array();
			$data = array();
		$user_id = $id;
		$result = $this->Provide_help->makepayment($user_id);
		$result2 = $this->Provide_help->getuser();
		//$this->template->loadData("activeLink", 
		//	array("allpayment" => array("general" => 1)));
		//$this->template->loadContent("provide/allpayment.php",array("result" => $result,"user"=>$result2));
		
		foreach ($result as $row) {
	    	if($row->paired_with!='0')
	    	{
				$result1["pair_id"] = $row->pair_id;
				$result1["match_date"] = $row->match_date;
				$result1["amount_off"] = $row->amount_off;
	    	/*echo '<tr>';
	    	echo '<td>'.$row->pair_id.'</td>';
	    	echo '<td>'.$row->match_date.'</td>';
	    	echo '<td>'.$row->amount_off.'</td>';*/
	    	foreach($result2 as $row2)
	    	{
	    		if($row->paired_with == $row2->id)
	    		{
					$result1["username"] = $row2->username;
					$result1["bitcoin"] = $row2->bitcoin;
	    			/*echo '<td>'.$row2->username.'</td>';
	    			echo '<td>'.$row2->bitcoin.'</td>';*/ 
	    		}
	    	}
			$result1["payment_confirm"] = $row->payment_confirm;
	    	//echo '<td>'.$row->payment_confirm.'</td>';
			array_push($data,$result1);
	    	}
			
	    }
		$result=array(
			'status'=>'true',
			'message'=>'Success',
			'data'=>$data,);
				echo json_encode($result);
		}
		else
		{
			$result=array(
			'status'=>'false',
			'message'=>'All Field Require',
			
			);
			echo json_encode($result);
		}
		
	}
	/*public function writetestrequest()
	{
		$this->template->loadData("activeLink", 
			array("writetestrequest" => array("general" => 1)));
		$this->template->loadContent("request/writetestrequest.php");
	}*/
}