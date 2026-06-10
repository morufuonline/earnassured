<div class="white-area-content">
<div class="db-header clearfix">
    <div class="page-header-title"> <span class="glyphicon glyphicon-cog"></span> <?php echo lang("ctn_501") ?></div>
   </div>
</div>

<ol class="breadcrumb">
  <li><a href="<?php echo site_url() ?>"><?php echo lang("ctn_2") ?></a></li>
  <li class="active"><?php echo lang("ctn_511") ?></li>
</ol>

<p><?php echo lang("ctn_512") ?></p>

<hr>

<div class="panel panel-default">
<div class="panel-body">
<p class="panel-subheading"><?php echo lang("ctn_503") ?></p>
		<div class="form-group">
		<div class="col-md-12">
		<table class="table">
		<?php  echo form_open_multipart(site_url("employeeattendance/employeeattendancecheck"), array("class" => "form-horizontal")) ?>
			<select name="employee" class="form-control">
			<option value="">SELECT EMPLOYEE</option>
			<?php
			foreach ($result->result() as $row) {
				echo '<option value='.$row->ID.'>'.$row->username.'</option>';
			}
			?>
			<input type="submit" class="btn btn-success" value="GET RESULT">
			<?php echo form_close(); ?>

		</table>
		<table class="table">
	    <tr>
	    <td> Sno </td>
	    <td> First Name </td>
	    <td> Last Name</td>
	    <td> Date</td>
	    <td>Clock In</td>
	    <td> Clock Out </td>
	    </tr>
	   <?php
	   $count=1;
	   if(isset($result2))
	   {
	 	  foreach ($result2->result() as $row) {
	  		echo '<tr>';
	  		echo '<td>'.$count.'</td>';
	  		echo '<td>'.$row->first_name.'</td>';
	  		echo '<td>'.$row->last_name.'</td>';
	  		echo '<td>'.$row->date.'</td>';
	  		echo '<td>'.$row->clock_in.'</td>';
	  		echo '<td>'.$row->clock_out.'</td>';
	 	 	echo '</tr>';
	  		$count++;


	  	 }
	}
	   ?>
	    </table>
	    </div>
	   
	</div>
	
</div>
</div>
</div>