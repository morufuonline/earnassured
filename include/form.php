<?php
//print_r($_POST);die;
require_once('config.fc1.php');
require_once('../application/helpers/functions_helper1.php');
//$this->load->helper('functions');
if (!isset($_SESSION)) {
	session_start();
}
//echo $id;
$id = explode(',', $id);
//print_r($id);
$Status = array();
/*foreach($id as $val)
{
	//echo $val;
	if($this->user_activation->check_status($user_id, $val))
		$status[] = $val;
}
die;*/
//if(count($id) > 1)
	//echo count($id);
//die;
//echo $id[0];
for($i=1; $i<count($id);$i++)
	$next[] = $id[$i];
$step = 1;
$totalStep = count($id);
echo $id = $id[0];
//print_r($next);
if(count($next) > 1)
	$next = implode(',', $next);
else
	$next = $next;
//$next = array_shift($id);
//unset()
$row = ORM::for_table('builder')->find_one($id);
$con = json_decode(stripslashes($row['con']), 1);

$image = $con[0]['formpage_image'];
if ($image)
{
	echo "<img class='logo_form' src='".$image."' style='margin: auto auto; display: block'/><br><br>";
}
else
{
	echo '<br>';
}

formcraft($id,'','','','','','','', $user_id, $activation_id, $activation_link);
?>
<br><br>
<style>
@media screen and (min-width: 960px) {
	body {
		background-color: #fff;
		font-family: Arial;
	}
}
.nform
{
	margin-right: auto;
	margin-left: auto;
}
</style>
<script type="text/javascript">
var step = '<?php echo $step;?>';
var next = '<?php echo $next;?>';
var totalStep = '<?php echo $totalStep ;?>';
$(document).ready(function(){
	//$('form').css('width', '100%')
	$('form').append('<input type="hidden" name="user_id" id="user_id" value="<?php echo $user_id;?>" />');
	$('form').append('<input type="hidden" name="activation_id" id"activation_id" value="<?php echo $activation_id;?>" />');
	$('form').append('<input type="hidden" name="activation_link" id="activation_link" value="<?php echo $activation_link;?>" />');
	$('form').append('<input type="hidden" name="step" id="step" value="'+step+'" />');
	$('form').append('<input type="hidden" name="next" id="next" value="'+next+'" />');
	$('form').append('<input type="hidden" name="totalStep" id="totalStep" value="'+totalStep+'" />');
});
</script>