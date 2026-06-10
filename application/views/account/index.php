	<div class="white-area-content">
<div class="db-header clearfix">
    <div class="page-header-title"> <span class="glyphicon glyphicon-cog"></span> Bank Details</div>
   </div>
</div>

	

<p><?php echo lang("calculhmac(clent, data)tn_510") ?></p>

<hr>
<div class="abc">
<div class="row">
<div class="col-md-6">
<div class="panel panel-default">
<div class="panel-body">
<p class="panel-subheading"><?php echo lang("ctn_535") ?></p>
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
        		
		
	    </table>
	    </div>
        </div>

              <?php 
              foreach($userdetail as $userinfo)
              {
                if($userinfo->leva == 'Nigeria')
                {
                    echo '</div>';
                    echo '</div>';
                    ?><div class="panel panel-default">
<div class="panel-body">
<p class="panel-subheading">Local Currency Details</p>
<?php

              echo form_open(site_url("account/account/"), array("class" => "form-horizontal")); ?>
              <?php 
          if($this->session->flashdata("localsuccess"))
          {
              ?>
               <p class="panel-subheading">Local Currency Account Details</p>
        <div class="form-group">
        <div class="col-md-12">
        <table class="table">
              <div class="alert alert-success">
  <strong></strong> <?php echo $this->session->flashdata("localsuccess"); ?>
</div>
        <?php
          }
          ?>
                    <h5> You Must Provide The Local Currency Account Detail First </h5>
                    <label>My Bank Name</label>
                    <?php
                    foreach($result as $row)
                    {
                        ?>
                    <input type="text" class="form-control" name="bankname2" value="<?php echo $row->bankname2; ?>" required>
                    <?php
                    }
                    
                ?>  
                    <br>
                    <label>Your Account Name</label>
                    <?php
                    foreach($result as $row)
                    {
                        ?>
                    <input type="text" class="form-control" name="accountname2" value="<?php echo $row->accountname2; ?>" required>
                    <?php
                    }
                    
                ?>  <br>
                    <label>Your Account No</label>
                    <?php
                    foreach($result as $row)
                    {
                        ?>
                    <input type="text" class="form-control" name="accountno2" value="<?php echo $row->accountno2; ?>" required>
                    <?php
                    }
                    
                ?>  
               <!--  <br>
                <label>IFSC Code</label>
                    <?php
                    foreach($result as $row)
                    {
                        ?>
                    <input type="text" class="form-control" name="ifsccode2" value="<?php echo $row->ifsccode2; ?>" required>
                    <?php
                    }
                    
                ?>   -->
                <br>
                    <input type="submit" class="btn btn-primary" value="SAVE">
                    </table>
       
                      <?php echo form_close(); 
                  }
              }
                    ?>
        
    </div>
    </div>
    </div>    
	   
	

<div class="col-md-6">
<div class="panel panel-default" >
<div class="panel-body">
<p class="panel-subheading">Perfect Money Account Details</p>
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
        			<!-- <label>Email</label>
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
        		<br> -->
        	    	<input type="submit" class="btn btn-primary" value="SAVE">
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