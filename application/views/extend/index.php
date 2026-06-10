<div class="white-area-content">

<div class="db-header clearfix">
    <div class="page-header-title"> <span class="glyphicon glyphicon-user"></span> <?php echo 'Extend Expiry Date Requests'; ?></div>
    <div class="db-header-extra"> 
</div>
</div>

<ol class="breadcrumb">
  <li><a href="<?php echo site_url() ?>"><?php echo 'Extend Expiry Date Requests'; ?></a></li>
  <li class="active"><?php echo lang("ctn_189") ?></li>
</ol>
<div class="tbl">
<table class="table" id="viewreferal">
	<thead>
	<tr>
		<th>Provide Help Username</th>
		<th>Amount</th>
		<th>Expiry Date</th>
		<th>Actions</th>
		<th>Status</th>
	</tr>
</thead>
<tbody>
	
	<?php
	
	foreach ($result as $row) {
		echo '<tr>';
		foreach ($user as $row2) 
		{
				if($row2->id == $row->user_id)
				{
					echo '<td>'.$row2->username.'</td>';
					
					foreach ($help as $row3) 
					{
						if($row3->pair_id == $row->pair_id)
						{

							
							echo '<td>'.$row3->amount_off.'</td>';
							echo '<td>'.$row3->expire_date.'</td>';
						}
					}
				}
		}
		if($row->status == '0')
		{   echo '<td><button class="btn btn-primary" data-toggle="modal" data-target=#extend'.$row->extend_id.'>Extend Date</button></td>';
			echo '<td>Not-Extended</td>';
		}
		else
		{   echo '<td></td>';
			echo '<td>Extended</td>';
		}
		echo '</tr>';

	}
?>

</tbody>
</table>
</div>

<!-- Modal -->
	<?php
	foreach ($result as $row) {
		global $date;
		?>
<div id="extend<?php echo $row->extend_id; ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Extend Date</h4>
      </div>
      <div class="modal-body">
      	<table class="table">
      		<tr>
      			<td>Expire Date</td>
      			<td>Extended Expire Date</td>
      		</tr>
       <?php
       foreach ($help as $row3) 
					{
						if($row3->pair_id == $row->pair_id)
						{
							$expire_date = $row3->expire_date;
							$extended_date = date("Y-m-d", strtotime($expire_date. ' + 1 days'));
							 $date = $extended_date;
							echo '<tr>';
							echo '<td>'.$row3->expire_date.'</td>';
							echo '<td>'.$extended_date.'</td>';
							echo '</tr>';
						}
					}
				?>
			</table>
       <?php echo form_open(site_url("extend"), array("class" => "form-horizontal")) ?>
       <input type="hidden" name="pair_id" value="<?php echo $row->pair_id; ?>">
       <input type="hidden" name="user_id" value="<?php echo $row->user_id; ?>">
       <input type="hidden" name="extend_id" value="<?php echo $row->extend_id; ?>">
       <input type="hidden" name="date" value="<?php echo $date; ?>">
         <input type="submit" class="btn btn-success" value="CONFIRM">
       <?php echo form_close(); ?>
 
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>
<?php
}
?>
<!-- Modal End Here -->

	

</div>
<script>
$(document).ready(function(){
    $('#viewreferal').DataTable();
});
</script>