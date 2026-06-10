<?php

class Referel_model extends CI_Model 
{

	public function showreferels($data)			// fethiching the provided help data
	{
		$result = $this->db->where($data)->get("users");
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
		$this->db->insert("bonus",$data);
	}
	public function showbonus($data)
	{
		$this->db->where($data);
		$result = $this->db->get("bonus");
		return $result;
	}
	public function showbonus2()
	{
		$result = $this->db->get("bonus");
		return $result;
	}
	public function bonussum($data)
	{
		$this->db->where($data);
		$this->db->select_sum("amount");
		$this->db->from('bonus');
		$result = $this->db->get();
		return $result;
	}
	public function updatebonus($data,$data2)
	{
		$this->db->where($data);
		$this->db->update("bonus",$data2);
	}
}

?>
