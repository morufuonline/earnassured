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
	    <th> MATURE DATE </th>
	    <th> DONATION AMOUNT</th>
	    <th> YIELD AMOUNT</th>
	    <th>BONUSES</th>
	    <th> REQUEST AMOUNT </th>
	    <th>STATUS</th>
	    </tr>
	</thead>
	<tbody>
	    <?php
		}
	    foreach ($result as $row) {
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
	    	
	    	$count = 0;	
	    	$request = $row->yield_amount+$row->bonus;
	    	echo '<tr>';
	    	echo '<td>'.$row->ph_id.'</td>';
	    	echo '<td>'.$row->end_date.'</td>';
	    	echo '<td>'.$row->amount_off.'</td>';
	    	echo '<td>'.$row->yield_amount2.'</td>';
	    	echo '<td>'.$row->bonus.'</td>';
	    	echo '<td>'.$request.'</td>';
	    	if($row->status == 'inprogress')
	    	{
	    	echo '<td><p style=background-color:green;color:white>'.$row->status.'</td>';
	    	}
	    	if($row->status == 'completed' && $row->payment_confirm !='Confirmed')
	    	{
	    		

	    		foreach ($result2 as $row2) // To Check Wheather The User Already Requested The Money Or Not
	    		 {

	    		 	if($row2->paired_with == $this->user->info->ID && $row2->amount_off == $request)
	    		 	{
	    		 		$count++;
	    		 	}

	    		 
			    		 if($count>0 && $row2->user_id=='0' || $row2->user_id=='')
			    		 {

			    		 	echo '<td><p style=background-color:green;color:white>Pairing Under Process</td>';
			    		 }
			    		 if($count>0 && $row2->user_id!='0')
			    		 {

			    		 	echo '<td><p style=background-color:green;color:white>Payment Awaiting</td>';
			    		 }
			    		 else
			    		 {
			    		 	$this->db->where(array("paired_with"=>$this->user->info->ID,"amount_off"=>$request,"payment_confirm"=>"Confirmed"));
			    		 	$unique = $this->db->get("provide_help");
			    		 	$unique = $unique->num_rows();
			    		 	if($unique=='0')
			    		 	{



			    		 	if($date > $row->end_date && $count == 0)
			    		 	{


			    		  echo form_open(site_url("request/request/"), array("class" => "form-horizontal"));
			    		  echo '<input type=hidden value='.$row->ph_id.' name=ph_id>';
			    		  echo '<td><p style=background-color:green;color:white>30-Days Exceed & Payment Not Confirmed</p></td>';
			    		  echo form_close();
			    		  	}
			    		  	if($date == $row->end_date && $count == 0)
			    		  	{
			    		  		echo '<td><p style=background-color:green;color:white>Request Proceed After '.$row->end_date.'</td>';
			    		  	}
			    		  	else
			    		  	{
			    		  		echo '<td><p style=background-color:green;color:white>Request Proceed After '.$row->end_date.'</td>';
			    		  	}
			     		}
			     	}
	    		}
	    		if(empty($result2))
	    		{
	    			if($date > $row->end_date)
			    		 	{


			    		  echo form_open(site_url("request/request/"), array("class" => "form-horizontal"));
			    		  echo '<input type=hidden value='.$row->ph_id.' name=ph_id>';
			    		  echo '<td><p style=background-color:green;color:white>30-Days Exceed & Payment Not Confirmed</p></td>';
			    		  echo form_close();
			    		  	}
			    		  	if($date == $row->end_date)
			    		  	{
			    		  		echo '<td><p style=background-color:green;color:white>Request Proceed After '.$row->end_date.'</td>';
			    		  	}
			    		  	else
			    		  	{
			    		  		echo '<td><p style=background-color:green;color:white>Request Proceed After '.$row->end_date.'</td>';
			    		  	}
	    		}

	    	}
			if($row->payment_confirm=='Confirmed' && $date < $row->end_date)
			{
				$this->db->where(array("paired_with"=>$this->user->info->ID,"amount_off"=>$request,"payment_confirm"=>"Confirmed"));
			    		 	$unique = $this->db->get("provide_help");
			    		 	$unique = $unique->num_rows();
			    		 	if($unique=='0')
			    		 	{

			    echo '<td><p style=background-color:green;color:white>Request Proceed After '.$row->end_date.'</td>';
				}
			}
			if($row->payment_confirm=='Confirmed' && $date > $row->end_date)
			{
				
				$row3 ='';
				foreach ($result2 as $row3) // To Check Wheather The User Already Requested The Money Or Not
	    		 {
	    		 	if($row3->paired_with == $this->user->info->ID && $row3->amount_off == $request)
	    		 	{
	    		 		$count++;
	    		 	}

	    		 
	    		 if($count>0 && $row3->user_id=='0')
	    		 {
	    		 	echo '<td><p style=background-color:green;color:white>Pairing Under Process</td>';
	    		 }
	    		 if($count>0 && $row3->user_id!='0')
	    		 {

	    		 	echo '<td><p style=background-color:green;color:white>Payment Awaiting</td>';
	    		 }
	    		 if($count == '0')
	    		 {

			     echo form_open(site_url("request/request/"), array("class" => "form-horizontal"));
			     echo '<input type=hidden value='.$row->ph_id.' name=ph_id>';
			     echo '<td><input type=submit class=btn btn-primary value="REQUEST"></td>';
			     echo form_close();
			 	 }
			 	}
			 	if(empty($result2))
			 	{
			 		$this->db->where(array("paired_with"=>$this->user->info->ID,"amount_off"=>$request,"payment_confirm"=>"Confirmed"));
			    		 	$unique = $this->db->get("provide_help");
			    		 	$unique = $unique->num_rows();
			    		 	$this->db->where(array("paired_with"=>$this->user->info->ID,"amount_off"=>$request,"payment_confirm"=>"Payment Failed"));
			    		 	$failed = $this->db->get("provide_help");
			    		 	$failed = $failed->num_rows();
			    		 	
			    		 	if($unique=='0' || $failed>'0')
			    		 	{

			 		 echo form_open(site_url("request/request/"), array("class" => "form-horizontal"));
				     echo '<input type=hidden value='.$row->ph_id.' name=ph_id>';
				     echo '<td><input type=submit class=btn btn-primary value="REQUEST"></td>';
				     echo form_close();
				     		}
				     		else
				     		{
				     			echo '<td><p style=background-color:green;color:white>Payment Confirmed</td>';
				     		}
			 	}
			}

	    	echo '</tr>';
	    }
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