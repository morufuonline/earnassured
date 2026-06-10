<?php

class News2 extends CI_Model 
{

	public function addnews($data)
	{
		$this->db->insert('news',$data);
	}
	public function shownews()
	{
		return $this->db->get('news');
	}
	public function updatenews($data,$data2)
	{
		$this->db->where($data);
		$this->db->update('news',$data2);
	}
	public function deletenews($data)
	{
		$this->db->where($data);
		$this->db->delete('news');
	}
	public function showmessage()
	{
		return $this->db->get('message');
	}

	
}

?>
