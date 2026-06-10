	<div class="white-area-content">
<div class="db-header clearfix">
    <div class="page-header-title"> <span class="glyphicon glyphicon-cog"></span> Donation Setting</div>
   </div>
</div>

<hr>
<div class="abc">
<div class="row">
<div class="col-md-6">
<div class="panel panel-default">
<div class="panel-body">
<p class="panel-subheading">Admin Donation Setting</p>
		<div class="form-group">
		<div class="col-md-12">
		<table class="table">
		  <?php 
		  if($this->session->flashdata("bitcoinsuccess"))
		  {
			  ?>
			  <div class="alert alert-success">
  <strong></strong> <?php echo $this->session->flashdata("bitcoinsuccess"); ?>
</div>
		<?php
		  }
		  ?>
		  
        	  <?php echo form_open(site_url("admin/donations/donationsetting"), array("class" => "form-horizontal")); ?>
        	    	<label>My BitCoin Address</label>
        	    	<?php
        	    	foreach($result as $row)
        	    	{
        	    		?>
						<input type="hidden" name="admin" value="<?php echo $row->id; ?>">
        	    	<input type="text" class="form-control" name="bitcoin" value="<?php echo $row->bitcoin; ?>" required>
        			<?php
        			}
        		?>	
        	    	<br>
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
        		<br>
        		<label>Phone</label>
        	    	<?php
        	    	foreach($result as $row)
        	    	{
        	    		?>
        	    	<input type="text" class="form-control" name="ifsccode" value="<?php echo $row->ifsccode; ?>" required>
        			<?php
        			}
        			?>
        			<input type="submit" class="btn btn-primary" value="UPDATE">
        			  <?php echo form_close(); ?>
        		
		
	    </table>
	    </div>
	   
	</div>
	</div>
	</div>
</div>
<div class="col-md-6">
<div class="panel panel-default" >
<div class="panel-body">
<p class="panel-subheading">Charity Account Details</p>
		<div class="form-group">
		<div class="col-md-12">
		<table class="table">
		 <?php 
		  if($this->session->flashdata("perfectmoneysuccess"))
		  {
			  ?>
			  <div class="alert alert-success">
  <strong></strong> <?php echo $this->session->flashdata("perfectmoneysuccess"); ?>
</div>
		<?php
		  }
		  ?>
		  
        	 <?php echo form_open(site_url("admin/donations/donationsetting"), array("class" => "form-horizontal")); ?>
        	    	<label>My BitCoin Address</label>
        	    	<?php
        	    	foreach($result2 as $row2)
        	    	{
        	    		?>
						<input type="hidden" name="charity" value="<?php echo $row2->id; ?>">
        	    	<input type="text" class="form-control" name="bitcoin" value="<?php echo $row2->bitcoin; ?>" required>
        			<?php
        			}
        		?>	
        	    	<br>
					<label>My Perfect Money Account</label>
        	    	<?php
        	    	foreach($result2 as $row2)
        	    	{
        	    		?>
        	    	<input type="text" class="form-control" name="bankname" value="<?php echo $row2->bankname; ?>" required>
        			<?php
        			}
        			
        		?>	
        	    	<br>
        	    	<label>My Perfect Money Name</label>
        	    	<?php
        	    	foreach($result2 as $row2)
        	    	{
        	    		?>
        	    	<input type="text" class="form-control" name="accountname" value="<?php echo $row2->accountname; ?>" required>
        			<?php
        			}
        			
        		?>	<br>
        			<label>Email</label>
        	    	<?php
        	    	foreach($result2 as $row2)
        	    	{
        	    		?>
        	    	<input type="text" class="form-control" name="accountno" value="<?php echo $row2->accountno; ?>" required>
        			<?php
        			}
        			
        		?>	
        		<br>
        		<label>Phone</label>
        	    	<?php
        	    	foreach($result2 as $row2)
        	    	{
        	    		?>
        	    	<input type="text" class="form-control" name="ifsccode" value="<?php echo $row2->ifsccode; ?>" required>
        			<?php
        			}
        			?>
        			<input type="submit" class="btn btn-primary" value="UPDATE">
        			  <?php echo form_close(); ?>
		
		
	    </table>
	    </div>
	   
	</div>
	
</div>
</div>
</div>
</div>
</div>


</div>