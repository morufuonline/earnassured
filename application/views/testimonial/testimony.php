	<div class="white-area-content">
<div class="db-header clearfix">
    <div class="page-header-title"> <span class="glyphicon glyphicon-cog"></span> Un-Approaved Testimony</div>
   </div>
</div>

	

<p>Un-Approaved Testimony</p>

<hr>

<div class="panel panel-default">
<div class="panel-body">
<p class="panel-subheading"><?php /*echo lang("ctn_523")*/ ?></p>
		<div class="form-group">
		<div class="col-md-12">
		<div class="tbl">
		<table class="table" id="viewreferal">
			<thead>
	    <tr>
	    <th> ID </th>
	    <th> USERNAME </th>
	    <th> MESSAGE</th>
	    <th> ACTIONS</th>
	    </tr>
	</thead>
	<tbody>
	    <?php
	    foreach ($result as $row) 
	    {
	    	
	    	echo '<tr>';
	    	echo '<td>'.$row->test_id.'</td>';
	    	echo '<td>'.$row->username.'</td>';
	    	echo '<td>'.$row->message.'</td>'; 
	        echo form_open_multipart(site_url("admin/testimony/testimony/"), array("class" => "form-horizontal")); 
	        echo '<input type=hidden name=yes value=yes>';
	        echo '<input type=hidden name=id value='.$row->test_id.'>';
	    	echo '<td><button class="btn btn-success pro-pay" type="submit">Approave Testimony</button></td>';
	    	echo form_close();
	    	 echo form_open_multipart(site_url("admin/testimony/testimony/"), array("class" => "form-horizontal")); 
	    	 echo '<input type=hidden name=no value=no>';
	        echo '<input type=hidden name=id value='.$row->test_id.'>';

	    	echo '<td><button class="btn btn-success pro-pay" type="submit">Decline Testimony</button></td>';	
	    	echo form_close();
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