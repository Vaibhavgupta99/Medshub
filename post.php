<?php

 $conn = mysqli_connect('localhost', 'root', '', 'u577668149_movie_db');
//  $conn = mysqli_connect('localhost', 'u577668149_manish', 'M@n!sh@1992', 'u577668149_movie_db'); 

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
            
                <h2>Total Upload Movie :  <?php
                
                 echo count($row_count);
                
                ?></h2>
                <p><?php echo $row_user[1][1],' = ', $row_user[1][7],' | ',$row_user[2][1],' = ', $row_user[2][7]; ?>  <p>
                <label class="mb-1" for="">Title:</label>
                <input value="<?php echo (isset($row['movie_name']))? $row['movie_name']: ''; ?>" required name="title" class="form-control mb-3" placeholder="Title" type="text" name="title">  
                <label class="mb-1" for="">Image:</label>
                <br>
                <?php echo (isset($row['movie_poster']))? '<div class="row"><div class="col-6"><img width="200px" src="./assets/uploads/'.$row['movie_poster'].'"></div><div class="col-6" ><label for="change_img_input">
                <img width="200px" class="mb-3" id="change_img" src="./assets/images/poster_demo.jpg" alt=""></label> 
                </div></div>': '<label for="change_img_input"><img width="200px" class="mb-3" id="change_img" src="./assets/images/poster_demo.jpg" alt=""></label>'; ?>
                
                <input id="change_img_input" <?php if (!isset($row)) {
                    echo "required";
                } ?> name="poster" class="form-control mb-3" type="file"
                
                accept="image/jpeg" >
                
                
                <!-- cover image -->
                <div>
                <label class="mb-1" for="">Cover Image:</label>
                <br>
                <?php echo (isset($row['movie_cover']))? '<div class="row"><div class="col-6"><img width="200px" src="./assets/uploads/'.$row['movie_cover'].'"></div><div class="col-6" ><label for="change_img_input_cover">
                <img width="200px" class="mb-3" id="change_img_cover" src="./assets/images/poster_demo.jpg" alt=""></label> 
                </div></div>': '<label for="change_img_input_cover"><img width="200px" class="mb-3" id="change_img_cover" src="./assets/images/cover_demo.jpg" alt=""></label>'; ?>
                
                <input id="change_img_input_cover" <?php if (!isset($row['movie_cover'])) {
                    echo "required";
                } ?> name="cover" class="form-control mb-3" type="file"
                
                accept="image/jpeg" >
                </div>
                
                
                <label class="mb-1" for="">Language:</label>  
                <div class="row px-3 py-3">   
                <?php
  $language = ['English', 'Hindi', 'South', 'Chinese', 'Korean', 'Bengali', 'Punjabi', 'Japanese', 'Telugu', 'Tamil', 'Kannada', 'Malayalam', 'Other'];
  if (isset($row)) {
    $array = explode(', ', $row['movie_language']);
  }
/*   var_dump($array); */

  for ($i=0; $i < sizeof($language) ; $i++) {    

    echo '<div class="form-check col-3">
    <input name="'.$language[$i].'"
    ';

    if (isset($array)) {
        for ($j=0; $j < sizeof($array) ; $j++) { 
            if ($array[$j] == $language[$i]) {
                   echo 'checked="true"';
               }
        }
    }
    echo '
    class="form-check-input" type="checkbox" value="'.$language[$i].'" id="'.$language[$i].'">
    <label class="form-check-label" for="'.$language[$i].'">
    '.$language[$i].'
    </label>
  </div>';
}
  
  ?>        
               
               
                </div>
                
                <label class="mb-1 mt-3" for="">Movie Year:</label>
               
                <select class="form-select" name="year">               
                <?php
                if (isset($row['movie_year'])) {
                    echo '<option hidden selected value="'.$row['movie_year'].'">'.$row['movie_year'].'</option>';
                }
                 for ($i=date("Y"); $i >= 1991; $i--) { 
                echo '<option value="'.$i.'">'.$i.'</option>';
              }
                ?>
                    
                </select>

                <label class="mb-1 mt-3" for="">Rating:</label>
                <select class="form-select" name="rating">
                    <option  selected hidden value="0" >NA</option>
                    <?php
                if (isset($row['movie_rating'])) {
                    echo '<option hidden selected value="'.$row['movie_rating'].'">'.$row['movie_rating'].'</option>';
                }
                ?>
                    <script>
                        i = 10;
                        while (i >= 1) {
                            document.write(`<option width="10px" value="${i.toFixed(1)}">${(i).toFixed(1)}</option>`) 
                            i = i - .1
                        }
                    </script>
                </select>
               
                
                
                
                <!-- <script>
                        i = 1;                        
                        while (i <= 10) {
                            document.write(`<input hidden type="radio" name="rating" id="${i.toFixed(1)}">
                <label class="btn btn-light m-2" for="${i.toFixed(1)}">${i.toFixed(1)}</label>`) 
                            i = i + .1
                        }
                    </script> -->
            
            </div>
            <div class="col-lg-6 ">
            <label class="mt-3" for="">Movie Genre :</label>                
                <div class="row px-3 py-3">

                

                <?php

                $genre = ['Action', 'Adventure', 'Animation', 'Comedy', 'Crime', 'Horror', 'Biography', 'Documentary', 'Drama', 'Family', 'Fantasy', 'History', 'Music', 'Musical', 'Mystery', 'Romance', 'Sci-Fi', 'Sport', 'Thriller', 'War', 'Western', 'Web-series', 'Disney', 'Marvel'];
                
                sort($genre);
                
                
 
                if (isset($row)) {
                    $array_genre = explode(', ', $row['movie_genre']);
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

                <div class="form-group">
    <label class="mb-1">Movie Cast :</label>    
    
    <?php if (isset($row['movie_cast'])) {
                    echo '<textarea name="cast" rows="4" placeholder="Movie Cast" class="form-control" >'.$row['movie_cast'].'</textarea>';
                }else {
                    echo '<textarea name="cast" rows="4" placeholder="Movie Cast" class="form-control" ></textarea>';
                }
                ?>
    
  </div>

  <label for="" class="mt-4 mb-1">Film industry :</label>
  <select class="form-select" name="state">
  <?php
                if (isset($row['movie_state'])) {
                    echo '<option hidden selected value="'.$row['movie_state'].'">'.$row['movie_state'].'</option>';
                }
                ?>
    <script>
        film_i = ['Bollywood','Hollywood' , 'South-Indian', 'South-Korean','Web-Series','Other']
        film_i.forEach(i => {
            document.write(`<option value="${i}">${i}</option>`)
        });
    </script>
  </select>
            

<label class=" mt-3" for="">Link:</label>
                <input value="<?php echo (isset($row['movie_link']))? $row['movie_link']: ''; ?>"  name="link" class="form-control mb-2" placeholder="4k Download link... (url)" type="text" >
                
                <input value="<?php echo (isset($row['movielink480']))? $row['movielink480']: ''; ?>"  name="link480" class="form-control mb-2" placeholder="480p Download link... (url)" type="text" >

                <input value="<?php echo (isset($row['movielink720']))? $row['movielink720']: ''; ?>"  name="link720" class="form-control mb-2" placeholder="720p Download link... (url)" type="text" >

                <input value="<?php echo (isset($row['movielink1080']))? $row['movielink1080']: ''; ?>"  name="link1080" class="form-control mb-2" placeholder="1080p Download link... (url)" type="text" >
                
                  <!-- start Web Series -->

              <div class="webseries">
              
                <input placeholder="check" class="form-check-input" type="checkbox" <?php if (isset($row)) {
                   echo $row['webseries']?'checked="true"':'';
                } ?>  name="webseries" value="1"> <span>Web-Series:</span>
                <div class="webseries_hide <?php 
                if (isset($row)) {
                     if(!$row['webseries']){
                        echo 'hide';
                    }
                }else {
                    echo 'hide';
                }
                ?> ">
                <div class="row">
                <!--<div class="col-8">-->
                <!--<input class="form-control ep_count" type="number" placeholder="Number of input">-->
                
                <!--</div>-->
                <!--<div class="col-2">-->
                <!--<button class="btn btn-primary ep_click">ADD</button>-->
                <!--</div>-->
                <div class="ep_input mt-2"  style="<?php
                if(isset($row)){
                    if($row['webseries']){
                        echo 'display:none;';
                    }
                }
                ?>" ></div>
                </div>   
                   
                  <script>
                  
                     var obj = {}

                        obj = <?php
                       if (isset($row)) {
                        if($row['webseries']){
                            echo $row['movie_link'];
                        }else{
                            echo '{}';
                        }
                       }
                        ?>
                        
                        <?php
                       if (isset($row)) {
                        if($row['webseries']){
                            ?>
                            document.querySelector('input[name="link"]').value =  JSON.stringify(obj)
                            <?php
                         }
                       }
                        ?>
                        
                       
                       
                        function add(i, j) {
                            
                            
                            obj[i] = j

                            document.querySelector('input[name="link"]').value =  JSON.stringify(obj)
                            console.log(obj)
                        }
                        
                                 try {

                            document.querySelector('input[name="webseries"]').addEventListener('change',()=>{
                             document.querySelector('.webseries_hide').classList.toggle('hide')
                            })
                            for (var i = 0; i < 21; i++) {
                            document.querySelector('.ep_input').innerHTML += `<input onchange="add('ep${i+1} - 480p',this.value)" class="form-control" type="text" placeholder="Ep${i+1} 480p link">
                            <input onchange="add('ep${i+1} - 720p',this.value)" class="form-control my-1" type="text" placeholder="Ep${i+1} 720p link">
                            <input onchange="add('ep${i+1} - 1080p',this.value)" class="form-control mb-4"  type="text" placeholder="Ep${i+1} 1080p link">`
                          }
                        } catch (e) {
                            
                        } 
                    </script>  
                  
                        
   
                    <?php 

                    if (isset($row)) {
                        if($row['webseries']) {
                            $row_obj = json_decode($row['movie_link'],true);
                           
                            // <input onchange="add('ep1 - 480p',this.value)" class="form-control" type="text" placeholder="Ep1 480p link">
                            // <input onchange="add('ep1 - 720p',this.value)" class="form-control my-1" type="text" placeholder="Ep1 720p link">
                            // <input onchange="add('ep1 - 1080p',this.value)" class="form-control mb-4"  type="text" placeholder="Ep1 1080p link">
                            
                            
                             for ($i = 1; $i <= 21; $i++) {
                                   echo "
                                   <input onchange='".sprintf('add("ep%u - 480p",this.value)',$i)."' class='form-control' type='text' placeholder='".sprintf('ep%u - 480p',$i)."' value='".(isset($row_obj[sprintf('ep%u - 480p',$i)])?$row_obj[sprintf('ep%u - 480p',$i)]:'')."' >
                                   <input onchange='".sprintf('add("ep%u - 720p",this.value)',$i)."' class='form-control my-1' type='text' placeholder='".sprintf('ep%u - 720p',$i)."' value='".(isset($row_obj[sprintf('ep%u - 720p',$i)])?$row_obj[sprintf('ep%u - 720p',$i)]:'')."' >
                                   <input onchange='".sprintf('add("ep%u - 1080p",this.value)',$i)."' class='form-control mb-4' type='text' placeholder='".sprintf('ep%u - 1080p',$i)."' value='".(isset($row_obj[sprintf('ep%u - 1080p',$i)])?$row_obj[sprintf('ep%u - 1080p',$i)]:'')."' >";
                                  }
        
        //   foreach($row_obj as $x => $val) {
        //   echo "<input onchange='add(&#39".$x."&#39,&#39".$val."&#39)' class='form-control my-1' type='text' value='".$val."' placeholder='".$x."'>";
        //   }
          
                        }
                    }
                    
                    
                
                
                
                ?>
                </div>
              </div>
            <!-- end Web Series -->
                
                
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