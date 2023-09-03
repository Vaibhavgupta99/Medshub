<?php

$conn = mysqli_connect('localhost', 'root', '', 'u577668149_movie_db');
$sql = "SELECT * FROM `movie_detailtb` WHERE 1 LIMIT 30";
$result = mysqli_query($conn, $sql);

// var_dump($result);
?>

<section class="new_home">
    <div class="container">
        <div class="row">         
        <?php
        while ($data = mysqli_fetch_assoc($result)) {            
            echo '<div class="col-4 col-lg-2 col-md-3">
            <a target="_blank" href="?post_id='.$data['id'].'&movie_name='.$data['movie_name'].'">
            <div class="new_cc">
            <div style="background: url(./assets/uploads/'.$data['movie_poster'].')" class="img"></div>        
            <p>'.$data['movie_name'].'</p> 
            </div>
            </a>     
        </div>';
        }        
        ?>            
        </div>
    </div>
</section>