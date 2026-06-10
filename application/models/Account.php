<?php

class Accountupdate extends CI_Model 
{

	public function addurl($data,$data2)
	{
		$this->db->where($data);
		$this->db->udpate("users",$data2);
		return $this->db->affected_rows();
	}
}

?>