<?php

 $conn = mysqli_connect('localhost', 'root', '', 'u577668149_movie_db'); 

 $sql_game_tb = "CREATE TABLE IF NOT EXISTS `u577668149_movie_db`.`game_tb` (`id` INT NOT NULL AUTO_INCREMENT , `name` VARCHAR(50) NOT NULL , `size` VARCHAR(10) NOT NULL , `poster` VARCHAR(50) NOT NULL , `cover` VARCHAR(50) NOT NULL , `year` VARCHAR(15) NOT NULL , `genre` VARCHAR(50) NOT NULL , `torrent_link` VARCHAR(255) NOT NULL , `upload_date` VARCHAR(15) NOT NULL , `upload_id` INT NOT NULL , PRIMARY KEY (`id`)) ENGINE = MyISAM;";
 mysqli_query($conn, $sql_game_tb);

if (isset($_GET['post_id'])) {
    $sql ='SELECT * FROM `movie_detailtb` INNER JOIN `movie_linktb` ON `movie_detailtb`.id = `movie_linktb`.id WHERE `movie_detailtb`.id = '.$_GET['post_id'].'';
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);    
}

$sql_count = 'SELECT * FROM `movie_detailtb`';
                $result_count = mysqli_query($conn, $sql_count);
                $row_count = mysqli_fetch_all($result_count);
                
$sql_user = 'SELECT * FROM `movie_usertb`';
                $result_user = mysqli_query($conn, $sql_user);
                $row_user = mysqli_fetch_all($result_user);

?>


<form action="./movie_conn.php" method="post" enctype="multipart/form-data">
<section class="sec_post">
    <div class="container">
        <div class="row post bg_dark">
            <div class="col-lg-6">
            
                <h2>Total Upload Game :  <?php
                
                 echo count($row_count);
                
                ?></h2>
                <p><?php echo $row_user[1][1],' = ', $row_user[1][7],' | ',$row_user[2][1],' = ', $row_user[2][7] ; ?>  <p>
                
                <label class="mb-1" for="">Poster:</label>
                <br>
                <?php echo (isset($row['poster']))? '<div class="row"><div class="col-6"><img width="200px" src="./assets/uploads/'.$row['poster'].'"></div><div class="col-6" ><label for="change_img_input">
                <img width="200px" class="mb-3" id="change_img" src="./assets/images/poster_demo.jpg" alt=""></label> 
                </div></div>': '<label for="change_img_input"><img width="200px" class="mb-3" id="change_img" src="./assets/images/poster_demo.jpg" alt=""></label>'; ?>
                
                <input id="change_img_input" <?php if (!isset($row)) {
                    echo "required";
                } ?> name="poster" class="form-control mb-3" type="file"
                
                accept="image/jpeg" >
                
                
                <!-- cover image -->
                <div>
                <label class="mb-1" for="">Cover:</label>
                <br>
                <?php echo (isset($row['cover']))? '<div class="row"><div class="col-6"><img width="200px" src="./assets/uploads/'.$row['cover'].'"></div><div class="col-6" ><label for="change_img_input_cover">
                <img width="200px" class="mb-3" id="change_img_cover" src="./assets/images/poster_demo.jpg" alt=""></label> 
                </div></div>': '<label for="change_img_input_cover"><img width="200px" class="mb-3" id="change_img_cover" src="./assets/images/cover_demo.jpg" alt=""></label>'; ?>
                
                <input id="change_img_input_cover" <?php if (!isset($row['cover'])) {
                    echo "required";
                } ?> name="cover" class="form-control mb-3" type="file"
                
                accept="image/jpeg" >
                </div>
            
            </div>
            <div class="col-lg-6 ">
            <label class="mb-1" for="">Game Name:</label>
                <input value="<?php echo (isset($row['name']))? $row['name']: ''; ?>" required name="name" class="form-control mb-3" placeholder="Name of Game" type="text">  
            <label class="mb-1 mt-3" for="">Game Year:</label>
               
               <select class="form-select" name="year">               
               <?php
               if (isset($row['year'])) {
                   echo '<option hidden selected value="'.$row['year'].'">'.$row['year'].'</option>';
               }
                for ($i=date("Y"); $i >= 1900; $i--) { 
               echo '<option value="'.$i.'">'.$i.'</option>';
             }
               ?>
                   
               </select>

               <label class="mb-1 mt-3" for="">Size:</label>
               <input name="size" placeholder="Type size (MB-GB)" type="text" class="form-control">
              
               
            <label class="mt-3" for="">Game Genre :</label>                
                <div class="row px-3 py-3">

                

                <?php

                $genre = ['1st Person', '3rd Person', 'Adventure', 'Action', 'Arcade', 'Fighting', 'Horror', 'Shooter', 'Stealth', 'Sport', 'Simulator', 'Strategy', 'Racing', 'RPG'];
                
                sort($genre);
                
                
 
                if (isset($row)) {
                    $array_genre = explode(', ', $row['genre']);
                  }

                for ($i=0; $i < sizeof($genre) ; $i++) { 
                    echo '<div class="form-check col-4">
                    <input ';
                    
                    if (isset($array_genre)) {
                        for ($j=0; $j < sizeof($array_genre) ; $j++) { 
                            if ($array_genre[$j] == $genre[$i]) {
                                   echo 'checked="true"';
                               }
                        }
                    }
                    
                    echo 'name="'.$genre[$i].'" class="form-check-input" type="checkbox" value="'.$genre[$i].'" id="'.$genre[$i].'">
                    <label class="form-check-label" for="'.$genre[$i].'">
                    '.$genre[$i].'
                    </label>
                  </div>';
                }
                
                ?>
                 
                </div>

                <div>
                    <label for="torrent" class="form-label">Torrent :</label>
                    <input type="file" name="torrent" class="form-control" id="torrent">
                </div>

            
                
                
            </div>
            
            <div class="col-lg-12">
            <div class="row mt-3">
        <div class="col-lg-3 offset-lg-3">
        <?php

        $m = "Confirm update.. ?";

        if (isset($row['id'])) {
            echo '<input hidden name="id" type="text" value="'.$row['id'].'">
            <input name="movie_update" class="btn btn-primary  mb-2 form-control" onclick="return confirm()" type="submit" value="Update">';
        }else {
           echo '<input name="movie_upload" class="btn btn-primary  mb-2 form-control" onclick="return confirm()" type="submit" value="Upload">';
        }
        
        ?>
                
        </div>
        <div class="col-lg-3">
        <input class="btn btn-dark mb-5 form-control" type="reset">
        </div>
        </div>
            </div>
        </div>
        
    </div>
</section>
</form>