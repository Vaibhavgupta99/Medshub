<?php
session_start();

$conn = mysqli_connect('localhost', 'root', '', 'u577668149_movie_db'); 


if (isset($_POST['game_upload'])) {

    $name = $_POST['name'];
    $poster = $_FILES["poster"]["name"];
    $cover = $_FILES["cover"]["name"];
    $torrent = $_FILES["torrent"]["name"];
    $size = $_POST['size'];
    $year = $_POST['year'];
    $genre = array();    
    $upload_id = $_SESSION['row'];
    $upload_date = date("d/m/Y");

// start_torrent_upload_code
$strtorrent = preg_replace('/[^A-Za-z0-9\-]/', '', str_replace('-', '', $name)); 
$target_dir_torrent = "./assets/game_uploads/game_torrents/";
$target_file_torrent = $target_dir_torrent . basename($_FILES["torrent"]["name"]);

$torrentType = strtolower(pathinfo($target_file_torrent,PATHINFO_EXTENSION));

$torrentName = basename($_FILES["torrent"]["name"]);
$torrentNoExtension = preg_replace("/\.[^.]+$/", "", $torrentName);
$newtorrentname = $strtorrent . rand(0000,9999) . '.' . $torrentType;
$target_file_torrent = $target_dir_torrent.basename($newtorrentname);
$db_name_torrent = basename($newtorrentname);

$tmp_path_torrent = $_FILES["torrent"]["tmp_name"];
 
if (move_uploaded_file($_FILES["torrent"]["tmp_name"], $target_file_torrent)) 
{
echo "The file has been successfully uploaded.";
} 
else
{
echo "File not uploaded. Something is Wrong";
}
}
// end_torrent_upload_code

    if (isset($_POST['1st_Person'])) {
        array_push($genre, $_POST['1st_Person']);
    }
    if (isset($_POST['3rd_Person'])) {
        array_push($genre, $_POST['3rd_Person']);
    }
    if (isset($_POST['Adventure'])) {
        array_push($genre, $_POST['Adventure']);
    }
    if (isset($_POST['Action'])) {
        array_push($genre, $_POST['Action']);
    }
    if (isset($_POST['Arcade'])) {
        array_push($genre, $_POST['Arcade']);
    }
    if (isset($_POST['Fighting'])) {
        array_push($genre, $_POST['Fighting']);
    }
    if (isset($_POST['Horror'])) {
        array_push($genre, $_POST['Horror']);
    }
    if (isset($_POST['Shooter'])) {
        array_push($genre, $_POST['Shooter']);
    }
    if (isset($_POST['Stealth'])) {
        array_push($genre, $_POST['Stealth']);
    }
    if (isset($_POST['Sport'])) {
        array_push($genre, $_POST['Sport']);
    }
    if (isset($_POST['Simulator'])) {
        array_push($genre, $_POST['Simulator']);
    }
    if (isset($_POST['Strategy'])) {
        array_push($genre, $_POST['Strategy']);
    }
    if (isset($_POST['Racing'])) {
        array_push($genre, $_POST['Racing']);
    }
    if (isset($_POST['RPG'])) {
        array_push($genre, $_POST['RPG']);
    }
    $genre = array_diff($genre, array(''));
    $genre = implode(", ", $genre);

   /*  var_dump(
        $name,
        $poster,
        $cover,
        $torrent,
        $size,
        $year,
        $genre,
        $upload_id,
        $upload_date
    ); */
    
// start_image_upload_code

    
$str = preg_replace('/[^A-Za-z0-9\-]/', '', str_replace('-', '', $name));    
$target_dir = "./assets/game_uploads/";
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
$permanent_path = "./assets/game_uploads/".$db_name;
// save the resized image 
imagejpeg($dst, $permanent_path);

// clean up memory
imagedestroy($src);
imagedestroy($dst); 
}


//start cover here.............
    
$target_dir_cover = "./assets/game_uploads/";
$target_file_cover = $target_dir_cover.basename($_FILES["cover"]["name"]);
$uploadOk_cover = 1;
$imageFileType_cover = strtolower(pathinfo($target_file_cover,PATHINFO_EXTENSION));

if ($imageFileType_cover !== '') {
    // start:  file rename
$fileName_cover = basename($_FILES["cover"]["name"]);
$fileNameNoExtension_cover = preg_replace("/\.[^.]+$/", "", $fileName_cover);
$newfilename_cover = $str .'cover'. rand(0000,9999) . '.' . $imageFileType_cover;
// end: file rename
$target_file_cover = $target_dir_cover.basename($newfilename_cover);
$db_name_cover = basename($newfilename_cover);

echo $db_name_cover;
    // get the temporary path of the uploaded image
$tmp_path_cover = $_FILES["cover"]["tmp_name"];
$image_cover = imagecreatefromstring(file_get_contents($_FILES['cover']['tmp_name']));
$width_cover = imagesx($image_cover);
$height_cover = imagesy($image_cover);

$maxWidth_cover = 512;
$maxHeight_cover = 512;
$ratio_cover = $width_cover/$height_cover;

if ($width_cover > $height_cover) {
  $newWidth_cover = $maxWidth_cover;
  $newHeight_cover = $maxWidth_cover/$ratio_cover;
} else {
  $newHeight_cover = $maxHeight_cover;
  $newWidth_cover = $maxHeight_cover*$ratio_cover;
}

// set the desired width and height of the resized image
$width_cover = $newWidth_cover;
$height_cover = $newHeight_cover;


// read the image data
$src_cover = imagecreatefromjpeg($tmp_path_cover);

// create a new image with the desired size
$dst_cover = imagecreatetruecolor($width_cover, $height_cover);

// copy and resize the image data from the original image to the new image
imagecopyresampled($dst_cover, $src_cover, 0, 0, 0, 0, $width_cover, $height_cover, imagesx($src_cover), imagesy($src_cover));

// specify the permanent location to save the resized image
/* $permanent_path = "./assets/uploads/resized_image.jpg"; */
$permanent_path_cover = "./assets/game_uploads/".$db_name_cover;
// save the resized image 
imagejpeg($dst_cover, $permanent_path_cover);

// clean up memory
imagedestroy($src_cover);
imagedestroy($dst_cover); 
}
//end cover here...............
// end_image_upload_code

if (isset($_POST['game_update'])) {
    if ($imageFileType_cover !== '') {        
        $sql = 'UPDATE `movie_detailtb` SET `movie_cover`="'.$db_name_cover.'"WHERE `id`="'.$_POST['id'].'"';
    mysqli_query($conn, $sql);
    }
    if ($imageFileType !== '') {        
        $sql = 'UPDATE `movie_detailtb` SET  `movie_name`="'.$title.'",`movie_poster`="'.$db_name.'",`movie_language`="'.$lang.'",`movie_year`="'.$year.'",`movie_rating`="'.$rating.'",`movie_genre`="'.$genre.'",`movie_cast`="'.$cast.'",`movie_state`="'.$state.'",`upload_id`="'.$upload_id.'",`upload_dateTime`="'.$upload_dateTime.'",`webseries`="'.$webseries.'" WHERE `id`="'.$_POST['id'].'"';
    mysqli_query($conn, $sql);
    } else {
        $sql = 'UPDATE `movie_detailtb` SET `movie_name`="'.$title.'",`movie_language`="'.$lang.'",`movie_year`="'.$year.'",`movie_rating`="'.$rating.'",`movie_genre`="'.$genre.'",`movie_cast`="'.$cast.'",`movie_state`="'.$state.'",`upload_id`="'.$upload_id.'",`upload_dateTime`="'.$upload_dateTime.'",`webseries`="'.$webseries.'" WHERE `id`="'.$_POST['id'].'"';
    mysqli_query($conn, $sql);
    }
    
    // $sql = 'UPDATE `movie_linktb` SET `movie_link`="'.$link.'",`movielink480`="'.$link480.'",`movielink720`="'.$link720.'",`movielink1080`="'.$link1080.'" WHERE `id`="'.$_POST['id'].'"';
    $sql = "UPDATE `movie_linktb` SET `movie_link`='".$link."',`movielink480`='".$link480."',`movielink720`='".$link720."',`movielink1080`='".$link1080."' WHERE `id`='".$_POST['id']."'";
    mysqli_query($conn, $sql);
    
   } else {
    $sql = "INSERT INTO `game_tb`(`name`, `size`, `poster`, `cover`, `year`, `genre`, `torrent_link`, `upload_date`, `upload_id`) VALUES ('".$name."','".$size."','".$db_name."','".$db_name_cover."','".$year."','".$genre."','".$db_name_torrent."','".$upload_date."','".$upload_id."')";
    mysqli_query($conn, $sql); 

}

header('location:./?url=game_post');


?>