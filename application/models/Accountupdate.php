<?php

class Accountupdate extends CI_Model 
{

	public function addurl($data,$data2)
	{
		$this->db->where($data);
		$this->db->update("users",$data2);
		return $this->db->affected_rows();
	}
	public function showurl($id)
	{
		$this->db->where($id);
		$result = $this->db->get("users");
		return $result->result();
	}
	public function updatephone($data,$data2)
	{
		$this->db->where($data);
		$this->db->update("users",$data2);
		return $this->db->affected_rows();
	}
	public function udpatepassword($data,$data2)
	{
		$this->db->where($data);
		$this->db->update("users",$data2);
		return $this->db->affected_rows();
	}
	public function updatepic($data,$file)
	{
		$this->db->where($data);
		$this->db->update("users",$file);
		return $this->db->affected_rows();
	}
}

?>