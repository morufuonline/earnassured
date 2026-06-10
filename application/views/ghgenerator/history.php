	 <link href="https://cdn.datatables.net/1.10.13/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
	 <script src="https://cdn.datatables.net/1.10.13/js/jquery.dataTables.min.js"></script>

	<div class="white-area-content">
<div class="db-header clearfix">
    <div class="page-header-title"> <span class="glyphicon glyphicon-cog"></span> <?php echo "GH History"; ?></div>
   </div>
</div>

	

<p><?php echo lang("calculhmac(clent, data)tn_510") ?></p>

<hr>

<div class="panel panel-default">
<div class="panel-body">
<p class="panel-subheading"><?php echo "GH History"; ?></p>
		<div class="form-group">
		<div class="col-md-12">
              <div class="tbl"> 
		<table class="table" id="viewreferal">
			<thead>
	    <tr>
	    
	   	<th> PAIR ID </th>
	   	<th>LEND HELPER NAME</th>
	   	<th>RECEIVE HELPER NAME</th>
	    <th>AMOUNT</th>
	    <th>MATCH DATE</th>
	    <th>EXPIRE DATE</th>
	    <th>PAYMENT STATUS</th> 	
	   
	    
	    </tr>
	</thead>
	
	   
		
	    		<tbody>
	    			<?php
	   			 foreach ($help as $row) 
	   			 {
	    	
			    		echo '<tr>';
			    		echo '<td>'.$row->pair_id.'</td>';
						if($row->user_id=='0')
						{
							echo '<td>NO LEND HELPER</td>';
						}
						else
						{
							foreach ($user as $row2) {
								if($row2->id == $row->user_id)
								{
									echo '<td>'.$row2->username.'</td>';
								}
							}
						}
						if($row->paired_with=='0')
						{
							echo '<td>NO RECEIVE HELPER</td>';
						}
						else
						{
							foreach ($user as $row2)
							{
								if($row2->id == $row->paired_with)
								{
									echo '<td>'.$row2->username.'</td>';
								}
							}
						}
						echo '<td>'.$row->amount_off.'</td>';
						echo '<td>'.$row->match_date.'</td>';
						echo '<td>'.$row->expire_date.'</td>';
						if($row->payment_confirm == '')
						{
							echo '<td>PAYMENT NOT CONFIRMED YET </td>';
						}
						else
						{
							echo '<td>PAYMENT CONFIRMED</td>';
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
jQuery(document).ready(function(){
   jQuery('#viewreferal').DataTable();
});
</script>