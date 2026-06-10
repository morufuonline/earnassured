	<div class="white-area-content">
<div class="db-header clearfix">
    <div class="page-header-title"> <span class="glyphicon glyphicon-cog"></span>My Team</div>
   </div>
</div>

	



<hr>
<div class="panel panel-default">
<div class="panel-body">
<p class="panel-subheading">Team List</p>
		<div class="form-group">
		<div class="col-md-12">
		<table class="table">
			<?php if($this->user->info->username!='admin'){?><h3 style="color:red"><?php echo base_url(); ?>register/referer/<?php echo $this->user->info->username; }?></h3>
		</table>
		<div class="tbl">
		<table class="table" id="viewreferal">
			<thead>
	    <tr>
	    <th> ID </th>
	    <th>UserName</th>
	    <th>Country</th>
	    <th>Phone</th>
	    <th>Email</th>
	    <th>Register Date</th>
	    <?php
	    if($this->user->info->username=='admin')
	    {
	    	echo '<th>Refered By</th>';
	    }
	   ?>
	 	</tr>
	 </thead>
	 <tbody>
	 	<?php
	    foreach ($my_referals as $row) {
	    	//if($row->paired_with!='0')
	    	 if($this->user->info->username=='admin')
	   		 {
	   		 	if($row->referer!='')
	   		 	{
	   		 	echo '<tr>';
	    	//echo '<td>'.$row->ph_id.'</td>';
	    	echo '<td>'.$row->id.'</td>';
	    	echo '<td>'.$row->username.'</td>';
	    	echo '<td>'.$row->leva.'</td>';
	    	echo '<td>'.$row->phone.'</td>';
	    	echo '<td>'.$row->email.'</td>';
	    	echo '<td>'.$row->date.'</td>';
	    	echo '<td>'.$row->referer.'</td>';
	    	echo '</tr>';
	    		}
	   		 }
	   		 else
	   		 {

					    	echo '<tr>';
					    	//echo '<td>'.$row->ph_id.'</td>';
					    	echo '<td>'.$row->id.'</td>';
					    	echo '<td>'.$row->username.'</td>';
					    	echo '<td>'.$row->leva.'</td>';
					    	echo '<td>'.$row->phone.'</td>';
					    	echo '<td>'.$row->email.'</td>';
					    	echo '<td>'.$row->date.'</td>';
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