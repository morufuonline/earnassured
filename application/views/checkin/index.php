<div class="white-area-content">
<div class="db-header clearfix">
    <div class="page-header-title"> <span class="glyphicon glyphicon-cog"></span> <?php echo lang("ctn_501") ?></div>
   </div>
</div>

<ol class="breadcrumb">
  <li><a href="<?php echo site_url() ?>"><?php echo lang("ctn_2") ?></a></li>
  <li class="active"><?php echo lang("ctn_501") ?></li>
</ol>

<p><?php echo lang("ctn_507") ?></p>

<hr>

<div class="panel panel-default">
<div class="panel-body">
<p class="panel-subheading"><?php echo lang("ctn_503") ?></p>
		<div class="form-group">
		<div class="col-md-4">
		<table class="table">
	    <tr>
	    <td> <?php echo lang("ctn_504"); ?> </td>
	    <td> <?php echo lang("ctn_505"); ?> </td>
	    </tr>
	    <br>
	    <tr>
	       <?php
	       
	         		if($clockin=='yes')
	         		{
	         			?>  <td> <button class="btn btn-success"><?php echo lang("ctn_506"); ?></button></td>
	         			<?php  echo form_open_multipart(site_url("checkin/clockout"), array("class" => "form-horizontal")) 
	         
	       ?>
	       <?php
	      foreach($result->result() as $id)
	       {
	        ?> <input type="hidden" name="id" value=<?php echo $id->id; ?>>
	      <?php
	       }
	      
	       ?>
	       
	       
	       <td><button type="submit" class="btn btn-danger"><?php echo lang("ctn_505"); ?></button></td>
	       </tr>

	       <?php
	       echo form_close();
	   }
	 else
	 {
	   	 echo form_open_multipart(site_url("checkin/clockin"), array("class" => "form-horizontal")) 
	 
	   	?>
	   	<tr>
	   	  <input type="hidden" name="id" value=<?php echo $id; ?>>
	   	  <td> </td>
	    	<td> <button type="submit" class="btn btn-success"><?php echo lang("ctn_504"); ?></button></td>
	    	
	    	<?php
	    	echo form_close();
	   }
	    ?>
	    </tr>
	    </table>
	    </div>
	    <div class="col-md-4">
	    </div>
	    <div class="col-md-4">
	    </div>
	</div>
	
</div>
</div>
</div>