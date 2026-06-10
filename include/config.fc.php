<?php
// Set login User ID for FormCraft
$user = 'demo';

// Set Password
$password = 'demo';

// Set the path to the FormCraft directory on your site
//$path = 'http://example.com/formcraft';
//$path = 'http://localhost/expatious-new';
$path = 'http://localhost/login';
//$path = 'http://infoaccord.com/resume/';


// Database Type. Use sqlite or mysql. If you want a zero-configuratio installation, or don't know what to write, stick to sqlite
//$database = 'sqlite';
$database = 'mysql';

// Database Name. Type in a random string, and don't share it.
//$db_name = 'formcraft_12345.sqlite';
//$db_name = 'expatious-new';
$db_name = 'dev_prologin';
//$db_name = 'iatest_resume';

// User Access (in case you selected mysql)
$mysql_username = 'root';
//$mysql_username = 'iatest_escape';
$mysql_password = '';
//$mysql_password = 'Php@123@';
$mysql_host = '127.0.0.1:3306';
//$mysql_host = 'localhost';

/*try {
    $dbh = new PDO("mysql:host=localhost;dbname=formcraft_12345", $mysql_username, $mysql_password);
	
    foreach($dbh->query('SELECT * from builder') as $row) { 
        print_r($row);
    }
    $dbh = null;
} catch (PDOException $e) {
    print "Error!: " . $e->getMessage() . "<br/>";
    die();
}


die;*/




/////////////////////////////////////////////////////////
//// We're done here. Don't look at the below lines ////
///////////////////////////////////////////////////////

error_reporting(E_ERROR | E_WARNING | E_PARSE);
require_once 'idiorm/idiorm.php';


if (!isset($path))
{
	$temp = substr( dirname(__FILE__), strlen( $_SERVER[ 'DOCUMENT_ROOT' ] ) );
	$protocol = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off') || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
	$path = $protocol.$_SERVER['HTTP_HOST'].$temp;
}
if ($database=='mysql')
{
	ORM::configure('mysql:host='.$mysql_host.';dbname='.$db_name);
	ORM::configure('username', $mysql_username);
	ORM::configure('password', $mysql_password);
	$db = ORM::get_db();

	/*$db->exec("
		CREATE TABLE IF NOT EXISTS builder(id integer PRIMARY KEY AUTO_INCREMENT, name text NOT NULL, description text NULL, html blob NULL, build blob NULL, options blob NULL, con blob NULL, recipients blob NULL, added text NULL, views integer NULL, submits integer NULL ); CREATE TABLE IF NOT EXISTS submissions(id integer PRIMARY KEY AUTO_INCREMENT, content blob NULL, seen integer NULL, form_id integer NULL, added text NULL); CREATE TABLE IF NOT EXISTS stats(id integer NULL, time DATETIME DEFAULT CURRENT_TIMESTAMP); CREATE TABLE IF NOT EXISTS info_table(uniq integer PRIMARY KEY AUTO_INCREMENT, form integer NULL, id text NULL, time text NOT NULL, views integer NULL, submissions integer NULL); CREATE TABLE IF NOT EXISTS add_table(id integer PRIMARY KEY AUTO_INCREMENT, application text NULL, code1 text NULL, code2 text NULL)"
		);*/
}
else
{
	ORM::configure('sqlite:'.dirname(__FILE__).'/'.$db_name.'.sqlite');
	$db = ORM::get_db();
	/*$db->exec("
		CREATE TABLE IF NOT EXISTS builder(id integer PRIMARY KEY, name text NOT NULL, description text NULL, html blob NULL, build blob NULL, options blob NULL, con blob NULL, recipients blob NULL, added text NULL, views integer NULL, submits integer NULL ); CREATE TABLE IF NOT EXISTS submissions(id integer PRIMARY KEY, content blob NULL, seen integer NULL, form_id integer NULL, added text NULL); CREATE TABLE IF NOT EXISTS stats(form integer NULL, time DATETIME DEFAULT CURRENT_TIMESTAMP); CREATE TABLE IF NOT EXISTS info_table(uniq integer PRIMARY KEY, form integer NULL, id text NULL, time text NOT NULL, views integer NULL, submissions integer NULL); CREATE TABLE IF NOT EXISTS add_table(id integer NULL, application text NULL, code1 text NULL, code2 text NULL)"
		);*/
}
global $path, $user, $password;
?>