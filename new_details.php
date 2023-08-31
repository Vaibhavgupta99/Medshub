<?php
var_dump($row);
?>
<section>
    <div class="container">
        <div class="row">
            <div class="col-lg">
                <h1><?= $row['movie_name'];?></h1>

                <img src="./assets/uploads/<?= $row['movie_poster']; ?>" alt="" srcset="">

            </div>
        </div>
    </div>
</section>