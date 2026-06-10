<?
//*********************************************************************************
// Nama Script : MMM GLOBAL CLONE 2016
// Original Script By : syawlla nowlive
// Email : syawllanowlive@gmail.com
// Website : http://digitalcontent.download
//*********************************************************************************
//$dhost = "ecoveretailcom.fatcowmysql.com"; // Isi dengan localhost
//$dusername = "bitcoin"; // database user
//$dpassword = "bitcoin"; // database pass
//$ddatabase = "bitcoin"; // database name
date_default_timezone_set('Europe/London');
error_reporting(0);

$con = mysql_connect($dhost, $dusername, $dpassword) or die("Cannot Connect"); 
mysql_select_db($ddatabase, $con);



if($_COOKIE["username"] and $_COOKIE["password"])
{
$q = mysql_query("SELECT * FROM tb_users WHERE username='{$_COOKIE['username']}' AND password='{$_COOKIE['password']}'") or die(mysql_error());
if(mysql_num_rows($q) == 0)
{
$_COOKIE['username'] = false;
$_COOKIE['password'] = false;
} else {
$loggedin = 1;
$r = mysql_fetch_array($q);
}
}


if($_COOKIE["useradmin"] and $_COOKIE["passadmin"])
{
$q = mysql_query("SELECT * FROM settweb WHERE username='{$_COOKIE['useradmin']}' AND password='{$_COOKIE['passadmin']}'") or die(mysql_error());
if(mysql_num_rows($q) == 0)
{
$_COOKIE['useradmin'] = false;
$_COOKIE['passadmin'] = false;
} else {
$loggedin = 1;
}
}


?>