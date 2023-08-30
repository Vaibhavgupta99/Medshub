<?php

$conn = mysqli_connect('localhost', 'root', '', 'u577668149_movie_db');
$sql = "SELECT * FROM `movie_detailtb` WHERE 1 LIMIT 30";
$result = mysqli_query($conn, $sql);

var_dump($result);
?>

<section class="new_home"></section>
    <div class="container">
        <div class="row">
        
        <?php

        while ($data = mysqli_fetch_assoc($result)) {
            
            echo '<div class="col-4">              
            <div class="bg_w">
            <img src="./assets/uploads/'.$data['movie_poster'].'" alt="">            
            <p>'.$data['movie_name'].'</p> 
            </div>     
        </div>';
        }
        
        ?>

            
        </div>
    </div>
</section>