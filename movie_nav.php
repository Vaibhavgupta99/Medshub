

<section class="mynav">
<?php 
    if (isset($_SESSION['error'])) {
      echo '<script>alert("'.$_SESSION['error'].'")</script>';
      unset($_SESSION['error']);
    }if (isset($_GET['refresh'])) {
      unset($_SESSION['search_result']);
      unset($_SESSION['page']);
    }
    ?>

    <div class="container">
      <div class="row">
        <div class="col-lg-4">
        <a class="logo" href="index.php?refresh=0">Moviertx</a>
        </div>
        <div class="col-lg-4">
        <div class="search_btn">
    <input id="myInput" class="form-control" name="search" placeholder="Quick Search" type="text">
    <a href="" id="search" target="_blank" class="btn btn-danger">
    <i class="fa-brands fa-searchengin"></i>
    </a>
     </div>
    <script>
var input = document.querySelector('input[name="search"]');
input.addEventListener("keypress", function(event) {
  if (event.key === "Enter") {
    event.preventDefault();
    document.querySelector('#search').click();
  }
});

document.querySelector('input[name="search"]').addEventListener('input',()=>{
     document.querySelector('#search').href = `./movie_conn.php?search=${document.querySelector('input[name="search"]').value}&page=<?= isset($_GET['page'])? $_GET['page']:1?>`
   })
</script>
        </div>
        <div class="col-lg-4 login">
         
        <?php

if (isset($_SESSION['superadmin']) | isset($_SESSION['admin']) ) {
  echo '<a href="./index.php?url=home.php">
  <div class="btn btn-primary update_post">
      Update Post
  </div>
  </a>
  
  <a href="./logout.php">
  <div class="btn btn-primary logout">
      Log Out
  </div>
  </a>';
} else {
 echo '<div data-bs-toggle="modal" data-bs-target="#movie_Modal">
 <i id="fa-user" class="fa-solid fa-user text-light"></i>
</div>';
}
?>

        
        </div>
      </div>
      <div class="row advanced_search">
        <div class="col-lg-2 col-4">
          <p>Quality:</p>
          <select class="form-select" name="quality">
            <option value="All" selected>All</option>
          <?php
            $quality = ['480p', '720p', '1080p', '4k'];
            for ($i=0; $i < sizeof($quality) ; $i++) { 
              echo '<option value="'.$quality[$i].'">'.$quality[$i].'</option>';
            }
            ?>
          </select>
        </div>
        <div class="col-lg-2 col-4">
        <p>Genre:</p>
          <select class="form-select" name="genre">
          <option value="All" selected>All</option>
            <?php
            $genre = ['Action', 'Adventure', 'Animation', 'Comedy', 'Crime', 'Horror', 'Biography', 'Documentary', 'Drama', 'Family', 'Fantasy', 'History', 'Music', 'Musical', 'Mystery', 'Romance', 'Sci-Fi', 'Sport', 'Thriller', 'War', 'Western'];
            sort($genre);
            for ($i=0; $i < sizeof($genre) ; $i++) { 
              echo '<option value="'.$genre[$i].'">'.$genre[$i].'</option>';
            }
            ?>
          </select>
        </div>
        <div class="col-lg-2 col-4">        
          <p>Rating:</p>
          <select class="form-select" name="rating">
          <option value="All" selected>All</option>
            <?php
            for ($i=9; $i >= 1; $i--) { 
              echo '<option value="'.$i.'">'.$i.'+</option>';
            }
            ?>
          </select>
        </div>
        <div class="col-lg-2 col-4">
        <p>Year:</p>
        <select class="form-select" name="year"> 
        <option value="All" selected>All</option>                      
                <?php
              for ($i=date("Y"); $i >= 1991; $i--) { 
                echo '<option value="'.$i.'">'.$i.'</option>';
              }
                ?>
                </select>
        </div>
        <div class="col-lg-2 col-4">
        <p>Language:</p>
        <select class="form-select" name="year">  
        <option value="All" selected>All</option>

                <?php
                $language = ['English', 'Hindi', 'South', 'Chinese', 'Korean', 'japanese', 'Other'];
              for ($i=0; $i < sizeof($language); $i++) { 
                echo '<option value="'.$language[$i].'">'.$language[$i].'</option>';
              }
                ?>
                </select>
        </div>
        <div class="col-lg-2 col-4">
          <div class="btn btn-danger btn_advanced_search">
            <p>Search</p>
          </div>
        </div>
      </div>
    </div>
</section>

<!-- Button trigger modal -->
<!-- <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
  Launch demo modal
</button> -->

<!-- Modal -->
<div class="modal fade" id="movie_Modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <div class="container">
          <div class="row">
            <div onclick="show_login()" class="col logincc">
              Log in
            </div>
            <div onclick="show_register()" class="col registercc active">
              Register 
              <button type="button" class="btn-close float-end" data-bs-dismiss="modal" aria-label="Close"></button>           
            </div>            
          </div>
        </div>        
      </div>
      <form action="./movie_conn.php" method="post">
      <div class="modal-body">
        <div class="container">
          <div class="row logincc">
            <input name="li_email" placeholder="Email" type="email" class="form-control mb-2">
            <input name="li_pass" placeholder="Password" type="password" class="form-control mb-2">
          </div>
          <div class="row registercc hide">
          <input name="name" placeholder="Username" type="text" class="form-control mb-2">
          <input name="email" placeholder="E-Mail (no confirmation needed) " type="email" class="form-control mb-2">
          <input name="phone" placeholder="Phone" type="text" class="form-control mb-2">
          <input name="pass" placeholder="Password" type="password" class="form-control mb-2">
          <input name="confirm_pass" placeholder="Confirm Password" type="password" class="form-control mb-2">
          <i>By clicking Register, you agree to our <a href="">Terms and Conditions</a></i>
          </div>
        </div>        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button id="submit" type="submit" name="movie_login" class="btn btn-primary">Log in</button>
      </div>
      </form>
    </div>
  </div>
</div>