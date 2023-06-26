<?php

$conn = mysqli_connect('localhost', 'root', '', 'coder');


if (isset($_POST['submit'])) {
    $link = $_POST['link'];

    echo gettype($link) . "<br>";

var_dump(json_encode($link));
$sql = "INSERT INTO `coder_table`(`link`) VALUES ('".$link."')";
// $sql = "INSERT INTO `movie_linktb`( `movie_link`,`movielink480`, `movielink720`, `movielink1080`) VALUES ('".$link."','".$link480."','".$link720."','".$link1080."')";
mysqli_query($conn, $sql);
    
}else {
    $sql = "SELECT * FROM `coder_table` WHERE 1";
   $result =  mysqli_query($conn, $sql);
   $result = mysqli_fetch_assoc($result);

   $row = json_decode($result['link'],true);

   foreach($row as $x => $val) {
    echo "$x = $val<br>";
  }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Php App</title>
</head>
<body>

 <form action="" method="post">
    <div>
    <input type="text" placeholder="link" name="link">

    </div>
    <div>
    <input type="submit" name="submit">
    </div>
 </form>

 <script>
    $x = {'a':'34242','b':'asdojsdijad'};
    $x= JSON.stringify($x)

    document.querySelector('input[name="link"]').value =$x;
 </script>
    
</body>
</html>