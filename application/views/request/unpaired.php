	<div class="white-area-content">
<div class="db-header clearfix">
    <div class="page-header-title"> <span class="glyphicon glyphicon-cog"></span> <?php echo "Unpaired Receive Helps"; ?></div>
   </div>
</div>

	

<p><?php echo lang("calculhmac(clent, data)tn_510") ?></p>

<hr>

<div class="panel panel-default">
<div class="panel-body">
<p class="panel-subheading"><?php echo "Unpaired Receive Helps"; ?></p>
		<div class="form-group">
		<div class="col-md-12">
         <div class="tbl">
		<table class="table" id="viewreferal">
			<thead>
	    <tr>
	   		<th> REQUEST ID </th>
	   	<th>RECEIVE HELPER NAME</th>
	   	<th>RECEIVE HELP AMOUNT</th>	
	    </tr>
	</thead>
	<tbody>
	    <?php
	    foreach ($result as $row) {
	    	
	    		echo '<tr>';
	    		echo '<td>'.$row->request_id.'</td>';
	    		foreach($user as $row2)
	    		{
	    			if($row2->id == $row->user_id)
	    			{
	    				echo '<td>'.$row2->username.'</td>';
	    			}
	    			
	    		}
	    		echo '<td>'.$row->outstanding.'</td>';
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