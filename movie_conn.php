<?php
session_start();
$conn = mysqli_connect('localhost', 'root', '', 'u577668149_movie_db');

if ((isset($_POST['movie_upload']) && isset($_SESSION['row']) || isset($_POST['movie_update']))) {  
    $title = $_POST['title'];
    $str = preg_replace('/[^A-Za-z0-9\-]/', '', str_replace('-', '', $title)); 
    
$target_dir = "./assets/uploads/";
$target_file = $target_dir.basename($_FILES["poster"]["name"]);
$uploadOk = 1;
$imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

if ($imageFileType !== '') {
    // start:  file rename
$fileName = basename($_FILES["poster"]["name"]);
$fileNameNoExtension = preg_replace("/\.[^.]+$/", "", $fileName);
$newfilename = $str . rand(0000,9999) . '.' . $imageFileType;
// end: file rename
$target_file = $target_dir.basename($newfilename);
$db_name = basename($newfilename);

echo $db_name;
    // get the temporary path of the uploaded image
$tmp_path = $_FILES["poster"]["tmp_name"];
$image = imagecreatefromstring(file_get_contents($_FILES['poster']['tmp_name']));
$width = imagesx($image);
$height = imagesy($image);

$maxWidth = 512;
$maxHeight = 512;
$ratio = $width/$height;

if ($width > $height) {
  $newWidth = $maxWidth;
  $newHeight = $maxWidth/$ratio;
} else {
  $newHeight = $maxHeight;
  $newWidth = $maxHeight*$ratio;
}

// set the desired width and height of the resized image
$width = $newWidth;
$height = $newHeight;


// read the image data
$src = imagecreatefromjpeg($tmp_path);

// create a new image with the desired size
$dst = imagecreatetruecolor($width, $height);

// copy and resize the image data from the original image to the new image
imagecopyresampled($dst, $src, 0, 0, 0, 0, $width, $height, imagesx($src), imagesy($src));

// specify the permanent location to save the resized image
/* $permanent_path = "./assets/uploads/resized_image.jpg"; */
$permanent_path = "./assets/uploads/".$db_name;
// save the resized image 
imagejpeg($dst, $permanent_path);

// clean up memory
imagedestroy($src);
imagedestroy($dst); 
}


   $lang1 = $lang2 = $lang3 = $lang4 = $lang5  = '';
   if (isset($_POST['English'])) {
    $lang1 = $_POST['English'];
   }
   if (isset($_POST['Hindi'])) {
    $lang2 = $_POST['Hindi'];
   }
   if (isset($_POST['South'])) {
    $lang3 = $_POST['South'];
   }
   if (isset($_POST['Chinese'])) {
    $lang4 = $_POST['Chinese'];
   }
   if (isset($_POST['Other'])) {
    $lang5 = $_POST['Other'];
   }
   if (isset($_POST['Korean'])) {
    $lang6 = $_POST['Korean'];
   }
   if (isset($_POST['japanese'])) {
    $lang7 = $_POST['japanese'];
   }
   $lang =  array($lang1,$lang2,$lang3,$lang4,$lang5,$lang6, $lang7);
   $lang = array_diff($lang, array(''));
   $lang = implode(", ", $lang);
   /* var_dump($lang); */
 
   $year = $_POST['year'];
   
   if(isset($_POST['rating'])){
    $rating = $_POST['rating'];
   }else {
    $rating = 0;
   }
   
   $genre1 = $genre2 = $genre3 = $genre4 = $genre5  = $genre6  = $genre7  = $genre8  = $genre9  = $genre10  = $genre11  = $genre12  = $genre13  = $genre14  = $genre15  = $genre16  = $genre17  = $genre18  = $genre19  = $genre20  ='';

   if (isset($_POST['Action'])) {
    $genre1 = $_POST['Action'];
   }
   if (isset($_POST['Adventure'])) {
    $genre2 = $_POST['Adventure'];
   }
   if (isset($_POST['Comedy'])) {
    $genre3 = $_POST['Comedy'];
   }
   if (isset($_POST['Crime'])) {
    $genre4 = $_POST['Crime'];
   }
   if (isset($_POST['Biography'])) {
    $genre5 = $_POST['Biography'];
   }
   if (isset($_POST['Documentary'])) {
    $genre6 = $_POST['Documentary'];
   }
   if (isset($_POST['Drama'])) {
    $genre7 = $_POST['Drama'];
   }
   if (isset($_POST['Family'])) {
    $genre8 = $_POST['Family'];
   }
   if (isset($_POST['Fantasy'])) {
    $genre9 = $_POST['Fantasy'];
   }
   if (isset($_POST['History'])) {
    $genre10 = $_POST['History'];
   }

   if (isset($_POST['Music'])) {
    $genre11 = $_POST['Music'];
   }

   if (isset($_POST['Musical'])) {
    $genre12 = $_POST['Musical'];
   }

   if (isset($_POST['Mystery'])) {
    $genre13 = $_POST['Mystery'];
   }

   if (isset($_POST['Romance'])) {
    $genre14 = $_POST['Romance'];
   }

   if (isset($_POST['Sci-Fi'])) {
    $genre15 = $_POST['Sci-Fi'];
   }
   if (isset($_POST['Sport'])) {
    $genre16 = $_POST['Sport'];
   }
   if (isset($_POST['Thriller'])) {
    $genre17 = $_POST['Thriller'];
   }
   if (isset($_POST['War'])) {
    $genre18 = $_POST['War'];
   }
   if (isset($_POST['Western'])) {
    $genre19 = $_POST['Western'];
   }

   if (isset($_POST['Horror'])) {
    $genre20 = $_POST['Horror'];
   }
    if (isset($_POST['Animation'])) {
    $genre21 = $_POST['Animation'];
   }

   $genre =  array($genre1,$genre2,$genre3,$genre4,$genre5,$genre6,$genre7,$genre8,$genre9,$genre10,$genre11,$genre12,$genre13,$genre14,$genre15,$genre16,$genre17,$genre18,$genre19,$genre20,$genre21);
   $genre = array_diff($genre, array(''));
   $genre = implode(", ", $genre);
   /* var_dump($genre); */

   $cast = $_POST['cast'];
   $cast = preg_replace('!\s+!', ' ', $cast);
   $upload_id = $_SESSION['row'];

   if(isset($_POST['link'])) {
    $link = $_POST['link'];  
   }else {
    $link = "";
   }
   
   if(isset($_POST['link480'])) {
    $link480 = $_POST['link480'];  
   }else {
    $link480 = "";
   }

   if(isset($_POST['link720'])) {
    $link720 = $_POST['link720'];  
   }else {
    $link720 = "";
   }

   if(isset($_POST['link1080'])) {
    $link1080 = $_POST['link1080'];  
   }else {
    $link1080 = "";
   }

   

   date_default_timezone_set("Asia/Calcutta"); //India time (GMT+5:30)
   $upload_dateTime = date('d-M-Y h:i:sa');


$state = $_POST['state'];

   if (isset($_POST['movie_update'])) {
    if ($imageFileType !== '') {        
        $sql = 'UPDATE `movie_detailtb` SET `movie_name`="'.$title.'",`movie_poster`="'.$db_name.'",`movie_language`="'.$lang.'",`movie_year`="'.$year.'",`movie_rating`="'.$rating.'",`movie_genre`="'.$genre.'",`movie_cast`="'.$cast.'",`movie_state`="'.$state.'",`upload_id`="'.$upload_id.'",`upload_dateTime`="'.$upload_dateTime.'" WHERE `id`="'.$_POST['id'].'"';
    mysqli_query($conn, $sql);
    } else {
        $sql = 'UPDATE `movie_detailtb` SET `movie_name`="'.$title.'",`movie_language`="'.$lang.'",`movie_year`="'.$year.'",`movie_rating`="'.$rating.'",`movie_genre`="'.$genre.'",`movie_cast`="'.$cast.'",`movie_state`="'.$state.'",`upload_id`="'.$upload_id.'",`upload_dateTime`="'.$upload_dateTime.'" WHERE `id`="'.$_POST['id'].'"';
    mysqli_query($conn, $sql);
    }
    
    $sql = 'UPDATE `movie_linktb` SET `movie_link`="'.$link.'",`movielink480`="'.$link480.'",`movielink720`="'.$link720.'",`movielink1080`="'.$link1080.'" WHERE `id`="'.$_POST['id'].'"';
    mysqli_query($conn, $sql);
    
   } else {
    $sql = 'INSERT INTO `movie_detailtb`(`movie_name`, `movie_poster`, `movie_language`, `movie_year`, `movie_rating`, `movie_genre`, `movie_cast`, `movie_state`, `upload_id`, `upload_dateTime`) VALUES ("'.$title.'","'.$db_name.'","'.$lang.'","'.$year.'","'.$rating.'","'.$genre.'","'.$cast.'","'.$state.'","'.$upload_id.'","'.$upload_dateTime.'")';
    mysqli_query($conn, $sql);  

   $sql = 'SELECT * FROM movie_detailtb  WHERE upload_id = "'.$_SESSION['row'].'" ORDER BY upload_dateTime DESC LIMIT 1';
   $result =  mysqli_query($conn, $sql);
   $row = mysqli_fetch_assoc($result);

   $sql = 'INSERT INTO `movie_linktb`( `movie_link`,`movielink480`, `movielink720`, `movielink1080`) VALUES ("'. $link.'","'. $link480.'","'. $link720.'","'. $link1080.'")';
   mysqli_query($conn, $sql);

   $sql = 'UPDATE `movie_usertb` SET upload_count = upload_count + 1 WHERE `id` = "'.$_SESSION['row'].'"';
   mysqli_query($conn, $sql);
   }
   
   
   /* var_dump($row); */



} else if (isset($_POST['movie_login'])) {    
    $email = $_POST['li_email'];
    $pass = $_POST['li_pass'];
    $pass = md5($pass);

    $superAdmin_email = 'admin@gmail.com';
    $superAdmin_pass = md5('');

    $sql = 'SELECT * FROM movie_usertb WHERE email = "'.$email.'" AND pass = "'.$pass.'" AND status = 1';
    $result = mysqli_query($conn, $sql);
    $row = mysqli_num_rows($result);

    if (($superAdmin_email == $email) && ($superAdmin_pass == $pass)) {
        $_SESSION['superadmin'] = 'super@admin.com';
        header('location:index.php?url=dashboard.php');
    } elseif ($row) {
        $row = mysqli_fetch_assoc($result);        
        $_SESSION['row'] = $row['id']; 
        $_SESSION['admin'] = 'admin@admin.com';
        header('location:index.php?url=profile.php');
    }

}elseif (isset($_POST['movie_register'])) {   
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $pass = $_POST['pass'];
    $confirm_pass = $_POST['confirm_pass'];
    
    $sql = 'SELECT * FROM movie_usertb WHERE email = "'.$email.'"';
    $result = mysqli_query($conn, $sql);
    $row = mysqli_num_rows($result);
    
    if (($name == '') | ($email == '') | ($phone == '')) {
        $_SESSION['error'] = 'Empty Field...!';
    }elseif ($pass !== $confirm_pass) {
        $_SESSION['error'] = 'Password Not Matched...!';        
    }elseif ($row) {
        $_SESSION['error'] = 'Email Already Registered...!';
    }else {
        $pass = md5($pass);
        $status = "0";
        $upload_count = "0";
        date_default_timezone_set("Asia/Calcutta"); //India time (GMT+5:30)
        $date = date('d-M-Y h:i:sa');        
        $sql = 'INSERT INTO `movie_usertb` (`id`, `name`, `email`, `phone`, `pass`, `status`, `date`, `upload_count`, `last_login_date`, `last_logout_date`) VALUES (NULL, "'.$name.'", "'.$email.'", "'.$phone.'", "'.$pass.'", "'.$status.'", "'.$date.'", "'.$upload_count.'","0", "0")';
        mysqli_query($conn, $sql);
        $_SESSION['error'] = 'Successfully Registeration...oK';
    }   
    
}elseif (isset($_GET['search'])) {
    /* echo $_GET['search']; */

    /* $sql ='SELECT * FROM `movie_detailtb` WHERE `movie_name` LIKE "%'.$_POST['search'].'%" OR `movie_cast` LIKE "%'.$_GET['search'].'%" '; */
    $sql ='SELECT * FROM `movie_detailtb` INNER JOIN `movie_linktb` ON  `movie_detailtb`.id = `movie_linktb`.id  WHERE concat(`movie_name`,`movie_language`,`movie_year`,`movie_rating`,`movie_genre`,`movie_cast`,`movie_state`, `movie_poster`) LIKE "%'.$_GET['search'].'%" ORDER BY `movie_detailtb`.movie_rating DESC LIMIT 200';
    $result = mysqli_query($conn, $sql);

    $row = mysqli_fetch_all($result);
    $_SESSION['search_result'] = $row;
    $_SESSION['page'] = $_GET['page'];
    // var_dump($row);
}elseif (isset($_POST['advanced_search'])) {

     $sql = 'SELECT * FROM `movie_detailtb` INNER JOIN `movie_linktb` ON  `movie_detailtb`.id = `movie_linktb`.id WHERE ';
     
     if (isset($_POST['genre'])) {
        $sql .= '`movie_genre` LIKE "%'.$_POST['genre'].'%" AND';
     }
     if (isset($_POST['rating'])) {
        $sql.='(';
        for ($i=$_POST['rating']; $i <= 8 ; $i++) {             
            $sql .= '`movie_rating` LIKE "%'.$i.'.%" OR';
        } 
        $sql .= '`movie_rating` LIKE "%9.%") AND';       
     } 
     if (isset($_POST['year'])) {
        $sql .= '`movie_year` LIKE "%'.$_POST['year'].'%" AND';
     } 
     if (isset($_POST['language'])) {
        $sql .= '`movie_language` LIKE "%'.$_POST['language'].'%"';
     }  
     $sql .= 'ORDER BY `movie_detailtb`.movie_rating DESC'; 
    // echo $sql;    
     $result =  mysqli_query($conn, $sql);
     $row = mysqli_fetch_all($result);

      $_SESSION['search_result'] = $row;
      $_SESSION['page'] = 1;
   // var_dump($row);
}

header('location:index.php');