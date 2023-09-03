<?php
// var_dump($row);
?>
<section class="new_details">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                             
            <img src="./assets/uploads/<?= $row['movie_poster']; ?>" alt="<?= $row['movie_poster']; ?>">           
                
                          
            </div>
            <div class="col-lg-6">
            <h1 class="mt-5 mb-3 name"><?= $row['movie_name'];?></h1>   
            <h2 class="mt-2 language"><?= $row['movie_state']; ?> | Language: <?= $row['movie_language']; ?> | Year: <?= $row['movie_year']; ?> | Rating: <?= $row['movie_rating']; ?></h2>
                <h2 class="genre">Genre: <?= $row['movie_genre']; ?></h2>
                <h2 class="cast">Movie Cast: <?= $row['movie_cast']; ?></h2>
                
                <h2>Download Quality:</h2>
                      
                
                <?php
                echo $row['movielink480'] ? '<a href="./download.php?id='.$row['id'].'&d_480=1" target="_blank" rel="noopener noreferrer"><div class="form-control mb-2 download_btn"><i class="fa-solid fa-download"></i> 480 '.$row['movie_name'].'</div></a>':'';

                echo $row['movielink720'] ? '<a href="./download.php?id='.$row['id'].'&d_720=1" target="_blank" rel="noopener noreferrer"><div class="form-control mb-2 download_btn"><i class="fa-solid fa-download"></i> 720 '.$row['movie_name'].'</div></a>':'';

                echo $row['movielink1080'] ? '<a href="./download.php?id='.$row['id'].'&d_1080=1" target="_blank" rel="noopener noreferrer"><div class="form-control mb-2 download_btn"><i class="fa-solid fa-download"></i> 1080 '.$row['movie_name'].'</div></a>':'';
                
                if($row['webseries']){
                    echo $row['movie_link'] ? '<a href="./download.php?id='.$row['id'].'&webseries=1" target="_blank" rel="noopener noreferrer"><div class="form-control mb-2 download_btn"><i class="fa-solid fa-cloud-arrow-down"></i> HQ</div></a>':'';
                }else if($row['movielink480'] =='' and $row['movielink720'] =='' and $row['movielink1080'] =='' and $row['movie_link'] ==''){
                    echo "<p>Coming soon... ".$row['movie_name']."</p>";
                    
                }else {
                    echo $row['movie_link'] ? '<a href="./download.php?id='.$row['id'].'&d_other=1" target="_blank" rel="noopener noreferrer"><div class="form-control mb-2 download_btn"><i class="fa-solid fa-download"></i> 4k '.$row['movie_name'].'</div></a>':'';
                }
                ?>

                <a href="https://www.youtube.com/results?search_query=<?= $row['movie_name'] ?>+trailer" target="_blank" rel="noopener noreferrer">
                    <button class="btn btn-danger mt-3">Watch Trailer </button>
                </a>
            </div>
        </div>
    </div>
</section>


<hr><hr><hr>