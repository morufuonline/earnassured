<?php

class Referel_model extends CI_Model 
{

	public function showreferels()			// fethiching the provided help data
	{
		$result = $this->db->get("users");
		return $result->result();
	}

	public function checkrefer($data)
	{
		$result = $this->db->where($data)->get("users");
		return $result->num_rows();
	}
	public function getrefer($data)
	{
		$result = $this->db->where($data)->get("users");
		return $result->result();
	}
	public function addcomission($data)
	{
		$this->db->insert("referal_bonus",$data);
	}
	public function showbonus()
	{
		$result = $this->db->get("referal_bonus");
		return $result->result();
	}
	public function getuser()
	{
		$result = $this->db->get("users");
		return $result->result();
	}
	public function showbonus2()
	{
		$result = $this->db->get("bonus");
		return $result;
	}
}

?>
