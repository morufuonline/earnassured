	<div class="white-area-content">
<div class="db-header clearfix">
    <div class="page-header-title"> <span class="glyphicon glyphicon-cog"></span> NEW LEND HELP</div>
   </div>
</div>
<p></p>
<hr>
<div class="panel panel-default">
<div class="panel-body">
    <div class="alert alert-danger">
  <strong>RULES OF LEND HELP</strong><br>EarnAssured was designed to last for a long time. All members are expected to participate to achieve this common goal..."TO LAST FOREVER". We have tried our best to make this System the most perfect Platform, so you must abide to the rules herein before you make Pledge to Lend Help:
<br> 
1. In EA all members are expected to Lend Help before Receiving Help.
<br>
2. Make sure you have the money you want to Lend available before making Pledge.

<br>
3. You will be matched to pay 20% LH in 2 days and 80% LH in 7 days, be ready.
<br>
4.  You are required to upload Proof of Payment of LH after payment. This is very important.
<br>
5. NB: In no condition should you Default or Upload Fake Proof of Payment. Your account will be deleted if you do so. 
 
</div>
<p class="panel-subheading">NEW LEND HELP</p>
		<div class="form-group">
		<div class="col-md-12">
		<table class="table">
	    <?php echo form_open(site_url("provide/provide"), array("class" => "form-horizontal")) ?>
	    	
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
	    ?>
	    
	    	<label>Payment Channel</label>
	    	<select name="channel" class="form-control" required>
	    		
				<?php
			    foreach($userdetail as $userinfo)
			    {
			    	if($userinfo->leva == 'Nigeria')
			    	{
			    		?>
			    		<option value="local">LOCAL(‎₦)</option>
			    		<option value="bitcoin">BITCOIN PAYMENT($)</option>
						<option value="perfect money">PERFECT MONEY($)</option>
			    		<?php
			    	}
			    	else
			    	{
			    		?>
			    		<option value="bitcoin">BITCOIN PAYMENT($)</option>
				<option value="perfect money">PERFECT MONEY($)</option>
				<?php
			    	}

			    }
			    ?>
	    	</select>
	    	<br>
	    	<label>Amount</label>
	    	<input type="text" class="form-control" pattern="^\d{1,10}$" required name="amount">
	    	<br>
	    	<?php
			    foreach($userdetail as $userinfo)
			    {
			    	if($userinfo->leva == 'Nigeria')
			    	{
			    		?>
			    		<label style="color:black"><b> Minimum Lend Help </b>: Local(₦) 
			    		<?php
			    		foreach($phamountlocal as $phamountrow)
			    		{
			    			echo $phamountrow->ph_amount;
			    		}
			    		?>
			    		</label>
			    		<label style="color:black"><b> || </b>: Bitcoin/Perfect Money($<?php
			    		foreach($phamount as $row)
			    		{
			    			echo $row->ph_amount;
			    		}
			    		?>
	    		</label>
			    		<?php
			    	}
			    	else
			    	{
			    		?>
	    	<label style="color:black"><b> Minimum Lend Help </b>: Bitcoin/Perfect Money($<?php
			    		foreach($phamount as $row)
			    		{
			    			echo $row->ph_amount;
			    		}
			    		?>
	    		</label>
		    		<?php
		    		}


	    		?>) </label><br>
	    	<?php
	    }
	    		foreach($userdetail as $userinfo)
			    {
			    	if($userinfo->leva != 'Nigeria')
			    	{
			    ?>
	    	<label style="color:black"><b> Maximum Lend Help </b>: Bitcoin/Perfect Money($<?php 
	    	foreach($bidamount as $row)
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
	    		?>
	    		)</label>
	    		<?php
	    			}
	    			else
	    			{
	    		?>  
	    		<label style="color:black"><b> Maximum Lend Help </b>: Local(₦
	    	
	    	<?php
	    	foreach($bidamount as $row)
	    		{ 
	    			if($row->amount_off=='')
	    			{
	    				foreach($phamount as $row2)
	    				{
	    				echo '2500000';
	    				}
	    			}
	    			else
	    			{	
	    					echo 2500000-$row->amount_off;
	    				
	    			}

	    		}
	    		?>
	    		</label>
	    		<label style="color:black"><b> || </b>: Bitcoin/Perfect Money($<?php 
	    	foreach($bidamount as $row)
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
	    		?>
	    		</label>
	    		<?php
	    	}
	    }

	  
	    		?>)
	    		
	    	<br>
	    	<input type="submit" class="btn btn-primary" value="Confirm Donation">
	    <?php echo form_close(); ?>
	    </table>
	    </div>
	   
	</div>
	
</div>
</div>
</div>