	 <link href="https://cdn.datatables.net/1.10.13/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
	 <script src="https://cdn.datatables.net/1.10.13/js/jquery.dataTables.min.js"></script>

	<div class="white-area-content">
<div class="db-header clearfix">
    <div class="page-header-title"> <span class="glyphicon glyphicon-cog"></span> <?php echo "GH Remainder"; ?></div>
   </div>
</div>

	

<p><?php echo lang("calculhmac(clent, data)tn_510") ?></p>

<hr>

<div class="panel panel-default">
<div class="panel-body">
<p class="panel-subheading">GH Remainder</p>
		<div class="form-group">
		<div class="col-md-12">
              <div class="tbl"> 
		<table class="table" id="viewreferal">
			<thead>
	    <tr>
	    
	   	<th> USERNAME</th>
	   	<th>REMAINDER</th>
	   	<th>PAYMENT TYPE</th>
	    
	    
	    </tr>
	</thead>
	
	   
		
	    		<tbody>
	    			<?php
	    			
	   			 foreach ($remainder as $row) 
	   			 {
	    				foreach($user as $row2)
	    				{
	    					if($row2->id == $row->user_id)
	    					{
	    						echo '<tr>';
	    						echo '<td>'.$row2->username.'</td>';
	    						echo '<td>'.$row->outstanding.'</td>';
	    						echo '<td>'.$row->payment_type.'</td>';
	    						echo '</tr>';
	    					}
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
jQuery(document).ready(function(){
   jQuery('#viewreferal').DataTable();
});
</script>