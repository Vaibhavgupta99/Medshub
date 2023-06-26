<section class="movie_">
    <div class="container-fluid">
        <div class="row">  
        <div class="col-lg-12">
            <div class="row">
                <?php        
        $message = "'Download.. ?'";
if(isset($_SESSION['search_result'])){
    echo '<h6 class="text-light mb-3">Search Result : '.count($_SESSION['search_result']).'</h6>';
    // var_dump($_SESSION['search_result']);
   for ($i=0; $i < count($_SESSION['search_result']) ; $i++) { 
    
    /* echo '<h1 style="color:#fff;">'.$_SESSION['search_result'][$i][1].'</h1>'; */
    if($_SESSION['search_result'][$i][12] != '' || $_SESSION['search_result'][$i][13] != '' || $_SESSION['search_result'][$i][14] != '' || $_SESSION['search_result'][$i][15] != ''){
          echo '<div class="col-lg-2 col-md-4 col-6 px-2">
    <div style="background:#000 url(./assets/uploads/'.$_SESSION['search_result'][$i][2].')" class="img">';
      $delete_msg = "Are you sure, Delete..?";
     echo '<div class="update">
        ';
        
       $color = 'yellowgreen';
        if(isset($_SESSION['admin'])){
             echo '<a href="?post_id='.$_SESSION['search_result'][$i][0].'"><i class="fa fa-pen-to-square '.$color.'"></i></a>';
        }
       
        
        if(isset($_SESSION['superadmin'])){
             echo '<a href="?post_id='.$_SESSION['search_result'][$i][0].'"><i class="fa fa-pen-to-square '.$color.'"></i></a>';
             echo'<a onclick="return confirm();" href="?post_delete='.$_SESSION['search_result'][$i][0].'"><i class="fa fa-trash-can"></i></a>';
             
        }
        
        echo'
        </div>';
    echo '<p class="rating"><i class="fa fa-star"></i>'.($_SESSION['search_result'][$i][5]?$_SESSION['search_result'][$i][5]:"NA").'</p>
    <div class="detail">    
        <h1 class="mb-2 dd">'.$_SESSION['search_result'][$i][1].'</h1>
        <p class="mb-2 dd">'.strtok($_SESSION['search_result'][$i][6], "'").'</p> 
        <p class="language">'.$_SESSION['search_result'][$i][3].'</p>
        <a href="?id='.$_SESSION['search_result'][$i][0].'&page='.$_SESSION['page'].'">
        <div class="btn btn-primary">Download</div>
        </a>
    </div>
    <p class="year">'.$_SESSION['search_result'][$i][4].'</p>
    </div>
</div>';
    }
   }
   echo '<hr>';
echo '<h6 class="text-light mb-3">All Movies :</h6>';
echo '<hr>';
   /* var_dump($_SESSION['search_result']); */
}

 unset($_SESSION['search_result']);
?>
            <?php
$conn = mysqli_connect('localhost', 'u577668149_manish', 'M@n!sh@1992', 'u577668149_movie_db');

if (isset($_GET['page']) || isset($_SESSION['page'])) {
    if(isset($_GET['page'])){
        $sql = 'SELECT * FROM `movie_detailtb` INNER JOIN `movie_linktb` ON `movie_detailtb`.id = `movie_linktb`.id ORDER BY `movie_detailtb`.movie_rating DESC LIMIT 30 OFFSET '.(30*($_GET['page']-1)).'';//1
    $result = mysqli_query($conn, $sql);
    }else{
         $sql = 'SELECT * FROM `movie_detailtb` INNER JOIN `movie_linktb` ON `movie_detailtb`.id = `movie_linktb`.id ORDER BY `movie_detailtb`.movie_rating DESC LIMIT 30 OFFSET '.(30*($_SESSION['page']-1)).'';//1
       $result = mysqli_query($conn, $sql);
    }
    
} else {
    if(isset($_SESSION['superadmin']) | isset($_SESSION['admin'])){
        $sql = 'SELECT * FROM `movie_detailtb` INNER JOIN `movie_linktb` ON `movie_detailtb`.id = `movie_linktb`.id ORDER BY `movie_detailtb`.id DESC LIMIT 50';
    $result = mysqli_query($conn, $sql);
        
    }else{
        $sql = 'SELECT * FROM `movie_detailtb` INNER JOIN `movie_linktb` ON `movie_detailtb`.id = `movie_linktb`.id ORDER BY `movie_detailtb`.movie_rating DESC LIMIT 30 OFFSET 0';
    $result = mysqli_query($conn, $sql);
    }
    
}


$message = "'Download.. ?'";
while ($row = mysqli_fetch_assoc($result)) {    
    // var_dump($row);
    if (isset($_SESSION['superadmin']) | isset($_SESSION['admin'])) {
         
       echo '<div class="col-lg-2 col-md-4 col-6">
    <div style="background:#000 url(./assets/uploads/'.$row['movie_poster'].')" class="img">
    ';
    $delete_msg = "Are you sure, Delete..?";
     echo '<div class="update">
        ';
        
        if($row['movie_link'] == '' && $row['movielink480'] == '' && $row['movielink720'] == '' && $row['movielink1080'] == '' ){
            $color = 'red';
        }else{
            $color = 'yellowgreen';
        }
        
       echo '<a href="?post_id='.$row['id'].'"><i class="fa fa-pen-to-square '.$color.'"></i></a>';
        
        if(isset($_SESSION['superadmin'])){
             echo'<a onclick="return confirm();" href="?post_delete='.$row['id'].'"><i class="fa fa-trash-can"></i></a>';
        }
        
        echo'
        </div>';
    echo' 
    <p class="rating"><i class="fa fa-star"></i>'.($row['movie_rating']?$row['movie_rating']:"NA").'</p>
    <div class="detail">
    
        <h1 class="mb-2 dd">'.$row['movie_name'].'</h1>
        <p class="mb-2 dd">'.strtok($row['movie_genre'], "'").'</p>
        <p class="language">'.$row['movie_language'].'</p>
       <!-- <a onclick="return confirm('.$message.')" target="_blank" href="download.php?id='.$row['id'].'">
        <div class="btn btn-primary">Download</div>
        </a> -->
        <a  href="?id='.$row['id'].'">
        <div class="btn btn-primary">Download</div>
        </a>
    </div>
        <p class="year">'.$row['movie_year'].'</p>
    </div>
</div>';
    }else {
        
         if($row['movie_link'] !='' || $row['movielink480'] !='' || $row['movielink720'] !='' || $row['movielink1080'] !=''){
             echo '<div class="col-lg-2 col-md-4 col-6 px-2 ">
    <div style="background:#000 url(./assets/uploads/'.$row['movie_poster'].')" class="img">
    ';
    echo' 
    <p class="rating"><i class="fa fa-star"></i>'.($row['movie_rating']?$row['movie_rating']:"NA").'</p>
     <div class="detail">
        <h1 class="mb-2 dd">'.$row['movie_name'].'</h1>
        <p class="mb-2 dd">'.strtok($row['movie_genre'], "'").'</p>
        <p class="language">'.$row['movie_language'].'</p>
       <!-- <a onclick="return confirm('.$message.')" target="_blank" href="download.php?id='.$row['id'].'">
        <div class="btn btn-primary">Download</div>
        </a> -->
        <a  href="?id='.$row['id'].'&page='.(isset($_GET['page'])?$_GET['page']:1).'">
        <div class="btn btn-primary">Download</div>
        </a>
     </div>
     <p class="year">'.$row['movie_year'].'</p>
    </div>
</div>';
         }
        
    }
    
   
    
}

$sql = 'SELECT * FROM `movie_detailtb` WHERE 1';
$result = mysqli_query($conn, $sql);
$count = count(mysqli_fetch_all($result));
// var_dump($count);

if ($count > 0) {    
    
    if (isset($_GET['page'])) {
        echo '<div class="col-lg-12"> <div class="mypagination">
        <nav aria-label="...">
    <div class="pagination ">';

        if ($_GET['page']>1) {
           echo'
    <a href="?page='.($_GET['page']-1).'">
    <div class="page-item">
    <span class="page-link">Previous</span>
    </div></a>';}

    if (($_GET['page']>4)) {
        if ($_GET['page']<$count) {
            for ($i=($_GET['page']-1); $i < ($_GET['page']+3) ; $i++) { 
                if ($i > ($count/30)) {
                    break;
                }
                echo '<a href="?page='.($i+1).'">
                <div class="page-item ';
                if ($_GET['page'] == $i+1) {
                    echo 'active';
                }
                echo'"><span class="page-link">'.($i+1).'</span></div>
                </a>';
            }
        }else {
            for ($i=($count-4); $i < $count ; $i++) { 
                echo '<a href="?page='.($i+1).'">
                <div class="page-item ';
                if ($_GET['page'] == $i+1) {
                    echo 'active';
                }
                echo'"><span class="page-link">'.($i+1).'</span></div>
                </a>';
            }
        }
        
    } else {
        for ($i=0; $i < 4 ; $i++) { 
            echo '<a href="?page='.($i+1).'">
            <div class="page-item ';
            if ($_GET['page'] == $i+1) {
                echo 'active';
            }
            echo'"><span class="page-link">'.($i+1).'</span></div>
            </a>';
        }
    }
    

    if ($_GET['page']<($count/30)) { 
        echo '<a href="?page='.($_GET['page']+1).'">
        <div class="page-item">
        <span class="page-link">Next</span>
        </div>
        </a>';
    }else {
        echo '<a>
        <div class="page-item">
        <span class="page-link disable">Next</span>
        </div>
        </a>';
    }

        echo'</div></div>';
    }else {
        echo '<div class="col-lg-12"> <div class="mypagination">
        <nav aria-label="...">
    <div class="pagination ">
    <a href="?page=1">
    <div class="page-item"><span class="page-link">1</span></div>
    </a>
    <a href="?page=2">
    <div class="page-item" aria-current="page">
    <span class="page-link">2</span>
    </div></a>
    <a href="?page=3">
    <div class="page-item"><span class="page-link">3</span></div>
    </a>
    <a href="?page=4">
    <div class="page-item"><span class="page-link">4</span></div>
    </a>
    <a href="?page=5">
    <div class="page-item">
    <span class="page-link">Next</span>
    </div>
    </a>
    </div>
    </nav>
    </div></div>';
    }

}


            ?>
            </div>
        </div>
        
        </div>
        
     
    </div>
</section>

<?php

if (isset($_GET['id'])) {
    $sql = 'SELECT * FROM `movie_linktb` WHERE `id`= "'.$_GET['id'].'"';
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    if (count($row)) {
        // var_dump($row);
        echo '
        <section class="mymodal">
        <div class="container mymodalcontainer">
        <a href="?page='.$_GET['page'].'">
        <div class="mymodalclose">X</div></a>
            <div class="row p-5">
                <div class="col-lg-12 pt-5">
            ';
            echo ($row['movielink480'] != '') ? '<a target="_blank" href="./download.php?id='.$_GET['id'].'&d_480=0" class="btn btn-default cc" >Download link 480p</a>':'';
            echo ($row['movielink720'] != '') ? '<a target="_blank" href="./download.php?id='.$_GET['id'].'&d_720=0" class="btn btn-default cc" >Download link 720p</a>':'';
            echo ($row['movielink1080'] != '') ? '<a target="_blank" href="./download.php?id='.$_GET['id'].'&d_1080=0" class="btn btn-default cc" >Download link 1080p</a>':'';
        echo ($row['movie_link'] != '') ? '<a target="_blank" href="./download.php?id='.$_GET['id'].'&d_other=0" class="btn btn-default cc" >Download link 4k</a>':'';

            echo '
                </div>
            </div>
        </div>
    </section>';
    }       
}
?>

