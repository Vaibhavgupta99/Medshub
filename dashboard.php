
<?php  //redirect
$conn = mysqli_connect('localhost', 'u577668149_manish', 'M@n!sh@1992', 'u577668149_movie_db'); 

if(isset($_SESSION['superadmin'])) {

$sql  = 'SELECT * FROM movie_usertb';
$result = mysqli_query($conn, $sql);

}elseif (isset($_GET['id'])) {
    $sql = 'SELECT `status` FROM movie_usertb WHERE `id` = '.$_GET['id'].'';
    $rs = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($rs);
    if ($row['status']) {
        $sql = 'UPDATE `movie_usertb` SET `status` = "0" WHERE `id` = '.$_GET['id'].'';
        mysqli_query($conn, $sql);
    }else {
        $sql = 'UPDATE `movie_usertb` SET `status` = "1" WHERE `id` = '.$_GET['id'].'';
        mysqli_query($conn, $sql);
    }
    header('location:index.php');
}
else {
    header('location:index.php');
}?>



<section class="dashboard">
    <div class="container mt-5 mb-5">
        <div class="row pb-5">        

            <?php
            if (isset($result)) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo '<div class="col-lg-3">
                    <div class="cc">
                    <h6 class="text-light">'.strtok($row['name'], " ").'</h6>
                    <p>'.$row['email'].'</p>
                    <p>'.$row['phone'].'</p>
                    <p class="cc2" >'.$row['date'].'</p>';
                    $messages = "'Are you sure you want to change ?'";
                    if ($row['status']) {
                        echo '<a onclick="return confirm('.$messages.');" href="dashboard.php?id='.$row['id'].'"  ><p class="btn btn-sm btn-danger">Disable</p></a>';
                        
                    }else {
                        echo '<a onclick="return confirm('.$messages.');" href="dashboard.php?id='.$row['id'].'"><p class="btn btn-sm btn-warning">Enable</p></a>';
                    }
                    echo '
                    <p class="btn btn-light form-control" ><b>Total</b> Upload: '.$row['upload_count'].'</p>
                    </div>
                </div>';
                }
            }    
            ?>
        </div>
    </div>
</section>

<!-- "Are you sure you want to change ?" -->