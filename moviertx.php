<?php
$conn = mysqli_connect('localhost', 'root','', 'u577668149_movie_db');
?>

<section>
    <div class="container-fluid">
      <div class="row m-lg-5 mb-2">
     
        <div class="col-lg-12 text-center">
            <a href="?moviertx=home">
            <div class="btn btn-light m-1"> <i class="fa fa-home"></i> Home</div>
            </a>
            <a href="?order=rating"><div class="btn btn-light cc m-1">Top Rated Movies</div></a>
                <a href="?state=hollywood"><div class="btn btn-light cc m-1">Hollywood</div></a>
                <a href="?state=bollywood"><div class="btn btn-light cc m-1">Bollywood</div></a>
                <a href="?state=south-indian"><div class="btn btn-light cc m-1">South-Indian</div></a>
                <a href="?search_data=disney"><div class="btn btn-light m-1">Disney</div></a>
                <a href="?search_data=marvel"><div class="btn btn-light m-1">Marvel</div></a>
                <a href="?search_data=serie"><div class="btn btn-light m-1">Web-Series</div></a>
         <?php
          $genre = ['Action', 'Adventure', 'Animation', 'Comedy', 'Crime', 'Horror', 'Biography', 'Documentary', 'Drama', 'Family', 'Fantasy', 'History', 'Music', 'Musical', 'Mystery', 'Romance', 'Sci-Fi', 'Sport', 'Thriller', 'War', 'Western'];
                
          sort($genre);

          foreach ($genre as $key => $value) {
            echo '<a href="?search_data='.$value.'"><div class="btn btn-light m-1">'.$value.'</div></a>';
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
              
              if(isset($_SESSION['admin'])){
                  $sql = 'SELECT * FROM `movie_detailtb` LEFT JOIN `movie_linktb` ON `movie_detailtb`.`id`=`movie_linktb`.`id`'.(isset($_SESSION['search_data'])?'WHERE concat(`movie_name`,`movie_cast`, `movie_poster`, `movie_genre`, `movie_state`, `movie_rating`, `movie_year`,`movie_link`,`movielink480`,`movielink720`,`movielink1080`) LIKE "%'.$_SESSION['search_data'].'%"':'WHERE '.(isset($_SESSION['state'])?(sprintf('`movie_state` = "%s"',$_SESSION['state'])):1).'').' ORDER BY `movie_link` ASC,`movielink720` ASC,`movielink480` ASC,`movielink1080` ASC LIMIT 30 OFFSET '.(isset($_GET['page']) ?($_GET['page']-1)*30:0).'';
              }else {
                  $sql = 'SELECT * FROM `movie_detailtb` LEFT JOIN `movie_linktb` ON `movie_detailtb`.`id`=`movie_linktb`.`id`'.(isset($_SESSION['search_data'])?'WHERE concat(`movie_name`,`movie_cast`, `movie_poster`, `movie_genre`, `movie_state`, `movie_rating`, `movie_year`,`movie_link`,`movielink480`,`movielink720`,`movielink1080`) LIKE "%'.$_SESSION['search_data'].'%"':'WHERE '.(isset($_SESSION['state'])?(sprintf('`movie_state` = "%s"',$_SESSION['state'])):1).'').' AND (`movie_linktb`.`movie_link` != "" OR `movie_linktb`.`movielink480` != "" OR `movie_linktb`.`movielink720` != "" OR `movie_linktb`.`movielink1080` != "") ORDER BY'.(isset($_SESSION['order'])?'`movie_rating` DESC':'`movie_year` DESC ').', `movie_detailtb`.id DESC LIMIT 30 OFFSET '.(isset($_GET['page']) ?($_GET['page']-1)*30:0).'';
              }

                
                
               
                $result = mysqli_query($conn, $sql);
 $a = 0;
                while ($row = mysqli_fetch_assoc($result)) {
                   // var_dump($row);
                    echo '<div class="col-xl-2 col-lg-3 col-md-4 col-4"><div class="imgBG" style="background: url(./assets/uploads/'.$row['movie_poster'].');"><div onmouseover="show('.$a.')" class="img img'.$a.'" style="background:#6c6c6cbd url(./assets/uploads/'.$row['movie_poster'].');">
                    <div class="img_hide">
                     <div onclick="hide('.$a.')" class="fa_circle_xmark"><i  class="fa fa-circle-xmark "></i></div>
                        <div class="img_details" style="background: url(./assets/uploads/'.(isset($row['movie_cover'])?$row['movie_cover']:$row['movie_poster']).');">
                        <div class="img_gradient"></div>
                        </div>
                        <div class="details">
                            <h1> ';
                            if (isset($_SESSION['superadmin']) | isset($_SESSION['admin'])) {
         
                     if($row['movie_link'] == '' && $row['movielink480'] == '' && $row['movielink720'] == '' && $row['movielink1080'] == '' ){
            $color = 'red';
        }else{
            $color = 'yellowgreen';
        }
        
       echo '<a href="?post_id='.$row['id'].'"><i class="fa fa-pen-to-square '.$color.'"></i></a>';
        
        if(isset($_SESSION['superadmin'])){
             echo'<a onclick="return confirm();" href="?post_delete='.$row['id'].'"><i class="fa fa-trash-can"></i></a>';
        }
    }
                            echo ' '.$row['movie_name'].'</h1>
                            <h2>Rating: '.$row['movie_rating'].' | '.$row['movie_year'].'</h2>
                            <h2>'.$row['movie_genre'].'</h2>                  
                            <p>Language: '.$row['movie_language'].'</p>
                            <h2>Download Quality:</h2>
                            <div class="btn_flex">';

                          echo $row['movielink480'] ? '<a href="./download.php?id='.$row['id'].'&d_480=1" target="_blank" rel="noopener noreferrer"><div class="btn_download"><i class="fa-solid fa-download"></i> 480</div></a>':'';

                          echo $row['movielink720'] ? '<a href="./download.php?id='.$row['id'].'&d_720=1" target="_blank" rel="noopener noreferrer"><div class="btn_download"><i class="fa-solid fa-download"></i> 720</div></a>':'';

                          echo $row['movielink1080'] ? '<a href="./download.php?id='.$row['id'].'&d_1080=1" target="_blank" rel="noopener noreferrer"><div class="btn_download"><i class="fa-solid fa-download"></i> 1080</div></a>':'';
                          
                          if($row['webseries']){
                              echo $row['movie_link'] ? '<a href="./download.php?id='.$row['id'].'&webseries=1" target="_blank" rel="noopener noreferrer"><div class="btn_download"><i class="fa-solid fa-cloud-arrow-down"></i> HQ</div></a>':'';
                          }else if($row['movielink480'] =='' and $row['movielink720'] =='' and $row['movielink1080'] =='' and $row['movie_link'] ==''){
                              echo "<p>Coming soon...</p>";
                              
                          }else {
                              echo $row['movie_link'] ? '<a href="./download.php?id='.$row['id'].'&d_other=1" target="_blank" rel="noopener noreferrer"><div class="btn_download"><i class="fa-solid fa-download"></i> 4k</div></a>':'';
                          }

                          
                            
                           echo '
                           </div>
                            </div>
                        </div>
                    </div>
                    </div>
                    <div class="img_movie_name">'.$row['movie_name'].'</div>
                    </div>';
                    $a += 1;
                }
                ?> 
        </div>
        
         <div class="container mb-3">
      <div class="row word_search">
        
         <?php
        //  if (isset($_GET['search_data'])) {
        //   $sql = 'SELECT `id`,`name` FROM `vegamovies_tb` WHERE `name` LIKE "%'.$_GET['search_data'].'%"';
        //   $result = mysqli_query($conn,$sql);

        //   while ($row = mysqli_fetch_assoc($result)) {
        //     echo '<div class="col-lg-6 mb-2"><a target="_blank" href="./download.php?get_linkid='.$row['id'].'">
        //     <div class="btn btn-light">'.$row['name'].'</div>
        //     </a></div>';
        //   }
          

        //  }
         ?>
        
      </div>
      </div>
        
        
    </div>
</section>

<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-5641387738299963"
     crossorigin="anonymous"></script>
<!-- ads2 -->
<ins class="adsbygoogle"
     style="display:block"
     data-ad-client="ca-pub-5641387738299963"
     data-ad-slot="1803521000"
     data-ad-format="auto"
     data-full-width-responsive="true"></ins>
<script>
     (adsbygoogle = window.adsbygoogle || []).push({});
</script>

<section class="page mt-5">
    <?php


$sql = 'SELECT * FROM `movie_detailtb` LEFT JOIN `movie_linktb` ON `movie_detailtb`.`id`=`movie_linktb`.`id`'.(isset($_SESSION['search_data'])?'WHERE concat(`movie_name`,`movie_cast`, `movie_poster`, `movie_genre`, `movie_state`, `movie_rating`, `movie_year`) LIKE "%'.$_SESSION['search_data'].'%"':'WHERE '.(isset($_SESSION['state'])?(sprintf('`movie_state` = "%s"',$_SESSION['state']).''):1).'').' ';
    

    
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
            echo '?page='.($_GET['page']-1);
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
        echo' "><a class="page-link" href="?page='.$i.'">'.$i.'</a></li>';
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
            echo '?page='.($_GET['page']+1);
        }
      }else {
        echo '?page=2';
      }?>">Next</a>
    </li>
  </ul>
</nav>
      
      <?php
    }
    
    ?>
    
</section>

