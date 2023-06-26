<?php

// $conn = mysqli_connect('localhost', 'u577668149_manish', 'M@n!sh@1992');
// $sql = 'CREATE DATABASE IF NOT EXISTS `vegamovies_db`';
// mysqli_query($conn, $sql);

$conn = mysqli_connect('localhost', 'u577668149_manish', 'M@n!sh@1992', 'u577668149_movie_db');
$sql = 'CREATE TABLE IF NOT EXISTS `u577668149_movie_db`.`vegamovies_tb` ( `id` INT NOT NULL AUTO_INCREMENT , `name` VARCHAR(255) NOT NULL , `link` varchar(255) NOT NULL , PRIMARY KEY (`id`)) ENGINE = MyISAM;';
mysqli_query($conn, $sql);




if (isset($_GET['getlink'])) {
  error_reporting(E_ERROR | E_PARSE);
function get_title($url){     

    if(strlen(file_get_contents($url))>0){
      $str = trim(preg_replace('/\s+/', ' ', file_get_contents($url))); // supports line breaks inside <title>
      preg_match("/\<title\>(.*)\<\/title\>/i",$str,$title); // ignore case
      return $title[1];
    }
  }   
$i = $_GET['getlink'];
$j = $i+20;

$arr = array();
for ($i; $i < $j ; $i++) {   
  array_push($arr, array(get_title("https://vgmlinks.fun/thcmvj000".$i."/"),"https://vgmlinks.fun/thcmvj000".$i."/"));      
}// var_dump($arr);

for ($i=0; $i < sizeof($arr) ; $i++) { 
    if ($arr[$i][0]) {

    $sql_search = 'SELECT * FROM `vegamovies_tb` WHERE `link` = "'.$arr[$i][1].'"';
    $result_search =  mysqli_query($conn, $sql_search);
    $row_search = mysqli_num_rows($result_search);
    // var_dump($row_search);
   
   if (!$row_search) {
   $sql = 'INSERT INTO vegamovies_tb(`name`, `link`) VALUES ("'.$arr[$i][0].'", "'.$arr[$i][1].'")';
   mysqli_query($conn, $sql);
 } 
}
}
header('location:./getlink.php');
} else {
header('location:./getlink.php');
}



?>