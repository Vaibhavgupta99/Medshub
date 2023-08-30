<?php
$conn = mysqli_connect('localhost', 'root', '', 'u577668149_movie_db');
?>

<section>
    <div class="container-fluid">
      <div class="row m-lg-5 mb-2">     
        <div class="col-lg-12 text-center">   
         <?php
          $genre = ['1st_Person', '3rd_Person', 'Adventure', 'Action', 'Arcade', 'Fighting', 'Horror', 'Shooter', 'Stealth', 'Sport', 'Simulator', 'Strategy', 'Racing', 'RPG'];
                
          sort($genre);

          foreach ($genre as $key => $value) {
            echo '<a href="?search_game='.$value.'"><div class="btn btn-light m-1">'.$value.'</div></a>';
          }
         ?>

        </div>
      </div> 
      
      </div>
      
      <div class="container main">
      <div class="row main">  
      <?php

              if (isset($_GET['state'])) {
                unset($_SESSION['search_data']);
                $_SESSION['state'] = $_GET['state'];
              }else if (isset($_GET['search_data'])) {
                $_SESSION['search_data'] = $_GET['search_data'];                
              }else if (isset($_GET['order'])) {
                $_SESSION['order'] = $_GET['order'];
              }
              else if (isset($_GET['moviertx'])) {
                unset($_SESSION['state']);
                unset($_SESSION['search_data']);
                unset($_SESSION['order']);
              }
              
              if(isset($_GET['search_game'])){
                  $_SESSION['search_game'] = $_GET['search_game']; 
                  $sql = "SELECT * FROM `game_tb` WHERE concat(name,poster,year,genre) like '%".$_SESSION['search_game']."%' LIMIT 30 OFFSET ".(isset($_GET["page"]) ?($_GET["page"]-1)*30:0)."";
              }else {
                  $sql = "SELECT * FROM `game_tb` WHERE 1 LIMIT 30 OFFSET ".(isset($_GET["page"]) ?($_GET["page"]-1)*30:0)."";
              }

                
                
               
                $result = mysqli_query($conn, $sql);
 $a = 0;
                while ($row = mysqli_fetch_assoc($result)) {
                  //  var_dump($row);
                    echo '<div class="col-xl-2 col-lg-3 col-md-4 col-4"><div onmouseover="show('.$a.')" class="img img'.$a.'" style="background: url(./assets/game_uploads/'.$row['poster'].');">
                    <div class="img_hide">
                     <div onclick="hide('.$a.')" class="fa_circle_xmark"><i  class="fa fa-circle-xmark "></i></div>
                        <div class="img_details" style="background: url(./assets/game_uploads/'.(isset($row['cover'])?$row['cover']:$row['poster']).');">
                        <div class="img_gradient"></div>
                        </div>
                        <div class="details">
                            <h1>'.$row['name'].' | '.$row['year'].'</h1>
                            <h2>Genre: '.$row['genre'].'</h2>
                            <h2>Size: '.$row['size'].'</h2>
                            <div class="btn_flex torrent_btn">
                            <a download href="./assets/game_uploads/game_torrents/'.$row['torrent_link'].'" target="_blank" rel="noopener noreferrer"><div class="btn_download_torrent"><i class="fa-solid fa-download"></i> Torrent Download</div></a>
                            </div>
                        </div>
                    </div>
                    </div>
                    <div class="img_movie_name">'.$row['name'].'</div>
                    </div>';
                    $a += 1;
                }
                ?> 
        </div>
        
    </div>
</section>

<section class="page mt-5">
    <?php


if(isset($_GET['search_game'])){
                  $_SESSION['search_game'] = $_GET['search_game']; 
                  $sql = "SELECT * FROM `game_tb` WHERE concat(name,poster,year,genre) like '%".$_SESSION['search_game']."%'";
 }else {
                  $sql = "SELECT * FROM `game_tb` WHERE 1  ";
              }
    

    
    $result = mysqli_query($conn,$sql);
    $count = ceil(mysqli_num_rows($result)/30);
    if ($count >= 2) {
      ?>
      
      <nav aria-label="...">
  <ul class="pagination">
    <li class="page-item">
      <a class="page-link <?php      
      if (isset($_GET['page'])) {
        if ($_GET['page'] == 1) {
           echo  'disabled';
        }
      }else {
        echo  'disabled';
      }       
      ?> "   href="<?php
      if (isset($_GET['page'])) {
        if ($_GET['page']> 1) {
            echo '?url=pc_games&page='.($_GET['page']-1);
        }
      }?>" tabindex="-1">Previous</a> 
    </li>
   <?php

   $page = isset($_GET['page'])? $_GET['page'] : 1;     

    for ($i=$page; $i <= ((($page+3) >= $count)? $count:($page+3)); $i++) { 
        // if ($page != $count) {
            
        // }
        echo '<li class="page-item ';
        if (isset($_GET['page'])) {
          if($_GET['page']==$i){echo 'active';}
        }
        echo' "><a class="page-link" href="?url=pc_games&page='.$i.'">'.$i.'</a></li>';
    }
   ?>
    
    <li class="page-item">
      <a class="page-link <?php      
      if (isset($_GET['page'])) {
        if ($_GET['page'] == $count) {
           echo  'disabled';
        }
      }       
      ?>" href="<?php
      if (isset($_GET['page'])) {
        if ($_GET['page']< $count) {
            echo '?url=pc_games&page='.($_GET['page']+1);
        }
      }else {
        echo '?url=pc_games&page=2';
      }?>">Next</a>
    </li>
  </ul>
</nav>
      
      <?php
    }
    
    ?>
    
</section>