<style>
    video {
        display: flex;
        height: 480px;
        margin: auto;
    }
</style>

<?php

if (isset($_GET['id'])) {
    $conn = mysqli_connect('localhost', 'u577668149_manish', 'M@n!sh@1992', 'u577668149_movie_db');
    if (isset($_GET['d_480'])) {
        $sql = 'SELECT `movielink480` FROM `movie_linktb` WHERE `id` = "'.$_GET['id'].'"';
    }else if (isset($_GET['d_720'])) {
        $sql = 'SELECT `movielink720` FROM `movie_linktb` WHERE `id` = "'.$_GET['id'].'"';
    }else if (isset($_GET['d_1080'])) {
        $sql = 'SELECT `movielink1080` FROM `movie_linktb` WHERE `id` = "'.$_GET['id'].'"';
    }else if (isset($_GET['d_other'])) {
        $sql = 'SELECT `movie_link` FROM `movie_linktb` WHERE `id` = "'.$_GET['id'].'"';
    }
  
$result = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_all($result)) {
    /* echo '<video controls src="'.$row[0][0].'"></video>'; */
    header('location:'.$row[0][0].'');
} 
    
}else{
    header('location:index.php');
}

 

?>