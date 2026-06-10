<?php

class Attendance extends CI_Model 
{

     public function checkin($data)
     {
     	$this->db->insert('clocks',$data);
     	$result = $this->db->affected_rows();
     	return $result;

     }
     public function checkout($data,$data2)
     {
     	$this->db->where($data2);
     	$this->db->update('clocks',$data);
     	$result = $this->db->affected_rows();
     	return $result;
     }
     public function clockincheck($id)
     {
     	$date=date('Y-m-d');
     //$this->db->where(array("date" => $date,"clock_out" => NULL,"user_id"=>$id));
     return $this->db->select("*")
		->where("date", $date)->where("clock_out", NULL)->where("user_id",$id)->get("clocks");
     }
     public function showtodayattendance()
     {
     	$date = date('Y-m-d');
     	return $this->db->select("*")
     	->where("date",$date)->join("users B","B.ID=A.user_id")->get("clocks A");

     }
     public function showbydate($date)
     {
     	return $this->db->select("*")
     	->where("date",$date)->join("users B","B.ID=A.user_id")->get("clocks A");
     }
     public function showemployee()
     {
     	return $this->db->select('*')
     	->get("users");
     }
     public function showbyemployee($id)
     {
     	return $this->db->select("*")
     	->where("user_id",$id)->join("users B","B.ID=A.user_id")->get("clocks A");
     }
     public function showbydatewise($date,$date2)
     {
     	return $this->db->select("*")
     	->where("date>=",$date)->where("date<=",$date2)->order_by('username', 'asc')
->join("users B","B.ID=A.user_id")->get("clocks A");
     }
}

?>