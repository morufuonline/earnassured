	<div class="white-area-content">
<div class="db-header clearfix">
    <div class="page-header-title"> <span class="glyphicon glyphicon-cog"></span> <?php echo lang("ctn_522") ?></div>
   </div>
</div>

	

<p><?php echo lang("calculhmac(clent, data)tn_510") ?></p>

<hr>

<div class="panel panel-default">
<div class="panel-body">
<p class="panel-subheading"><?php echo lang("ctn_523") ?></p>
<div class="alert alert-danger">
  <strong>RULES OF REQUEST HELP</strong> 
<br>
x. Don't confirm payment if you have not received it.
<br>
x. Make 100% sure you receive fund in your account before you confirm.
<br>
x. Report to us if Payment/Proof received is fake.
<br>
x. Your account will be blocked if you report payment that is real as fake.
<br>
x. Go ahead and confirm payment if you truly received it.
<br>
</div>
<div class="alert alert-success">
  <strong>RECOMMITMENT!</strong> 20% Of Your Pledge will be recommitted back to the system and 5% of Your total earning will be retained for EARN ASSURED Maintenance. You can only take out amount Lent and 45% Profit!!!
</div>
		<div class="form-group">
		<div class="col-md-12">
		<div class="tbl">
		<table class="table" id="viewreferal">
			<thead>
	    <tr>
	    <?php
	    $date = date("Y-m-d");
	    if($this->user->info->username=='admin')
	    {
	    	?>
	   	<th> RECORD ID </th>
	   	<th>HELP PROVIDER</th>
	   	<th>HELP TAKER</th>
	    <th> DONATION AMOUNT</th>
	    <th>TOTAL CONFIRMED</th>
	    <th>AMOUNT PAID</th>
	    <th> YIELD AMOUNT</th>
	    <th>BONUSES</th>
	    <th>START DATE</th>
	    <th>END DATE</th>
	    <th>MATCH DATE</th>
	    <th>REQUEST DATE</th>
	    <th>STATUS</th>
	    <th>CRED SCORE</th>
	    <th>PAYMENT PROOF</th>
	    <th>PAYMENT STATUS</th> 	
	    <?php
	    }
	    else
	    {
	    ?>
	    <th> Record Id </th>
	    <th> LEND HELP OFFERED </th>
	    <th> LEND HELP PENDING</th>
	    <th> YIELD AMOUNT</th>
	    <th> ONE TIME BONUS</th>
	    <th> REFERAL BONUS </th>
	    <th>REQUESTED AMOUNT </th>
	    <th>ACTION</th>
		<th>REQUEST HELP</th>
	    </tr>
	</thead>
	<tbody>
	    <?php
		}
	    foreach ($result as $row) 
	    {
	    	if($this->user->info->username=='admin')
	    	{	
	    		echo '<tr>';
	    		echo '<td>'.$row->ph_id.'</td>';
	    		echo '<td>'.$row->user_id.'</td>';
	    		echo '<td>'.$row->paired_with.'</td>';
	    		echo '<td>'.$row->amount_off.'</td>';
	    		echo '<td>'.$row->total_confirmed.'</td>';
	    		echo '<td>'.$row->amount_paid.'</td>';
	    		echo '<td>'.$row->yield_amount2.'</td>';
	    		echo '<td>'.$row->bonus.'</td>';
	    		echo '<td>'.$row->start_date.'</td>';
	    		echo '<td>'.$row->end_date.'</td>';
	    		echo '<td>'.$row->match_date.'</td>';
	    		echo '<td>'.$row->request_date.'</td>';
	    		echo '<td>'.$row->status.'</td>';
	    		echo '<td>'.$row->cred_score.'</td>';
	    		echo '<td>'.$row->proof.'</td>';
	    		echo '<td>'.$row->payment_confirm.'</td>';
	    		echo '</tr>';
	    	}
	    	else
	    	{
		    	$date = date("Y-m-d");
		    	$count = 0;	
		    	//$request = $row->yield_amount+$row->bonus;
		    	echo '<tr>';
		    	echo '<td>'.$row->provide_id.'</td>';
		    	echo '<td>'.$row->amount_off.'</td>';
		    	echo '<td>'.$row->outstanding.'</td>';
		    	echo '<td>'.$row->yield_amount.'</td>';
		    	echo '<td>'.$row->one_time_bonus.'</td>';
		    	$refbonus = "select sum(bonus) as bonus from referal_bonus where user_id='".$row->user_id."'";
		    	$refbonus = $this->db->query($refbonus);
		    	$refbonusvalue = $refbonus->result();
	    		foreach($refbonusvalue as $referalbonus)
		    	{
		    		if($referalbonus->bonus == '')
		    		{
		    			echo '<td>0</td>';
		    			$ref_bonus = 0;
		    		}
		    		else
		    		{
		    			$ref_bonus = $referalbonus->bonus;
		    			$row->req_amount = $referalbonus->bonus + $row->req_amount;
		    			echo '<td>'.$referalbonus->bonus.'</td>';
		    		}
		    	}
		    	echo '<td>'.$row->req_amount.'</td>';
		    	$query = "select * from pair where provide_id='".$row->provide_id."' and payment_confirm='Confirmed'";
	    		$checkhelp = $this->db->query($query);
	    		$helpcount = $checkhelp->num_rows();
	    		if($row->req_status!='yes')
	    		{
		    		if($helpcount == '2')
		    		{
				    	if($row->end_date >= $date)
				    	{
				    		/*echo '<td><p style=background-color:green;color:white>You Request For Help After'.$row->end_date.'</td>';*/
							echo '<td><p style=background-color:green;color:white>CONFIRMED</td>';
				    	}
				    	if($row->end_date < $date)
				    	{
				    		$query = "select * from pair where provide_id='".$row->provide_id."' and payment_confirm='Confirmed'";
				    		$checkhelp = $this->db->query($query);
				    		$helpcount = $checkhelp->num_rows();
				    		if($row->type=='recomit')
				    		{
				    			if($helpcount == '1')
				    			{
				    			 echo form_open(site_url("request/request/"), array("class" => "form-horizontal"));
				    			 echo '<input type=hidden value='.$row->user_id.' name=user_id>';
							     echo '<input type=hidden value='.$row->provide_id.' name=provide_id>';
							     echo '<input type=hidden value='.$row->amount_off.' name=amount_off>';
							     echo '<input type=hidden value='.$row->req_amount.' name=req_amount>';
								 echo '<input type=hidden value='.$ref_bonus.' name=ref_bonus>';
								 echo '<input type=hidden value='.$row->one_time_bonus.' name=one_time_bonus>';
								 echo '<input type=hidden value='.$row->yield_amount.' name=yield_amount>';
								 echo '<td>COMPLETED</td>';
							     echo '<td><input type=submit class=btn btn-primary value="REQUEST HELP"></td>';
							     echo form_close();
				    			}	
				    		}
				    		else
				    		{
					    		if($helpcount == '2')
					    		{
					    			 echo form_open(site_url("request/request/"), array("class" => "form-horizontal"));
					    			 echo '<input type=hidden value='.$row->user_id.' name=user_id>';
								     echo '<input type=hidden value='.$row->provide_id.' name=provide_id>';
								     echo '<input type=hidden value='.$row->amount_off.' name=amount_off>';
								     echo '<input type=hidden value='.$row->req_amount.' name=req_amount>';
									 echo '<input type=hidden value='.$ref_bonus.' name=ref_bonus>';
									 echo '<input type=hidden value='.$row->one_time_bonus.' name=one_time_bonus>';
									 echo '<input type=hidden value='.$row->yield_amount.' name=yield_amount>';
									 echo '<td>COMPLETED</td>';
								     echo '<td><input type=submit class=btn btn-primary value="REQUEST HELP"></td>';
								     echo form_close();
					    		}
					    	}
				    	}

		    		}
		    		else
		    		{
		    			echo '<td><a href='.base_url().'provide/provide/makepayment><p style=background-color:green;color:white>PENDING</p></a></td>';
		    		}
		    	}
		    	else
		    	{
		    		echo '<td><a href='.base_url().'request/request/requesthistory><p style=background-color:green;color:white>HELP REQUESTED<br>CLICK<br>TO SEE DETAILS</p></a></td>';
		    	}
	    		
	    	}
			
			

	    	echo '</tr>';
	    }
	
	    ?>
	</tbody>
	    </table>
		</div>
	    </div>
	   
	</div>
	
</div>
</div>
</div>
<script>
$(document).ready(function(){
    $('#viewreferal').DataTable();
});
</script>