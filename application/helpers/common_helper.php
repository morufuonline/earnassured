<?php

function newsbar(){
	$CI =& get_instance();
	return $CI->db->get('news');
}
