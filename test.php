<?php

$conn = mysqli_connect('localhost', 'u577668149_manish', 'M@n!sh@1992', 'u577668149_movie_db');


 $sql_id = 'SELECT id FROM movie_detailtb ORDER BY id DESC LIMIT 1';
   $result_id =  mysqli_query($conn, $sql_id);
  echo  $row_id = mysqli_fetch_assoc($result_id);
  echo $row_id['id'];

?>