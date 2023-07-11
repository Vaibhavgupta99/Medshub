<style>
    /*video {*/
    /*    display: flex;*/
    /*    height: 480px;*/
    /*    margin: auto;*/
    /*}*/
    
    body {
        background:black;
    }
    
    a {
            text-decoration: none;
        }
        
    a:visited{
        color:#000;
    }
        
    h1 {
        width: max-content;
        margin:auto;
        font-family: sans-serif;
            letter-spacing: 2px;
            color: gray;
             margin-bottom:30px;
             
    }
    
    .mybtn {
        background:#fff;
        box-shadow:0 0 3px 1px gray;
        width: max-content;
        margin:auto;
        padding:10px 50px;
        border-radius:15px;
        margin-bottom:20px;
        text-transform: uppercase;
            font-family: sans-serif;
            letter-spacing: 2px;
            color: gray;
            transition: all .3s linear;
            
    }
    
    .mybtn:hover {
        background: #000;
            color: #fff;
            transition: all .3s linear;
    }
    .mybtn:visited,
    .mybtn:active
    {
        background: blue;
    color: #fff;
    }
    
 @media (max-width:992px) {
     
      h1 {
          font-size:90px;
      }
     
    .mybtn {
      font-size:54px;  
      margin-bottom:30px;
    }
 }
    
    
</style>

<?php

$conn = mysqli_connect('localhost', 'root', '', 'u577668149_movie_db');



if (isset($_GET['id'])) {
    
    if (isset($_GET['d_480'])) {
        $sql = 'SELECT `movielink480` FROM `movie_linktb` WHERE `id` = "'.$_GET['id'].'"';
    }else if (isset($_GET['d_720'])) {
        $sql = 'SELECT `movielink720` FROM `movie_linktb` WHERE `id` = "'.$_GET['id'].'"';
    }else if (isset($_GET['d_1080'])) {
        $sql = 'SELECT `movielink1080` FROM `movie_linktb` WHERE `id` = "'.$_GET['id'].'"';
    }else if (isset($_GET['d_other'])) {
        $sql = 'SELECT `movie_link` FROM `movie_linktb` WHERE `id` = "'.$_GET['id'].'"';
    }
    
    if(isset($_GET['webseries'])) {
        echo '<h1>Moviertx</h1>';
        
        $sql = 'SELECT `movie_link` FROM `movie_linktb` WHERE `id` = "'.$_GET['id'].'"';
   $result =  mysqli_query($conn, $sql);
   $result = mysqli_fetch_assoc($result);
   
    //  var_dump($result);

  $row = json_decode($result['movie_link'],true);
 
ksort($row, SORT_NATURAL);

  foreach($row as $x => $val) {
    // echo "$x = $val<br>";
    
    if(strlen($val)>0){
        echo '<a href="'.$val.'" target="_blank"><div class="mybtn">'.$x.'</div></a>';
    }
    
     
  }
    }else {
        $result = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_all($result)) {
    /* echo '<video controls src="'.$row[0][0].'"></video>'; */
    header('location:'.$row[0][0].'');
}
    }
  
     
}else if(isset($_GET['get_linkid'])) {
    $sql = 'SELECT `link` FROM `vegamovies_tb` WHERE `id`='.$_GET['get_linkid'].' ';
    $result = mysqli_query($conn,$sql);
    $row = mysqli_fetch_assoc($result);
    header('location:'.$row['link'].'');
}else if(isset($_GET['torrent_id'])){
    $sql = "SELECT `torrent_link` FROM `game_tb` WHERE `id` = '".$_GET['torrent_id']."' ";
    $result = mysqli_query($conn,$sql);
    $row = mysqli_fetch_assoc($result);

    header('location: ./assets/game_uploads/game_torrents/'.$row['torrent_link'].'');

}else{
    header('location:index.php');
}

 

?>