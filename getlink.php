<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('location:./');
} 

$conn = mysqli_connect('localhost', 'u577668149_manish', 'M@n!sh@1992', 'u577668149_movie_db');
    if (isset($_GET['getsearch'])) {

        $sql = 'SELECT * FROM `vegamovies_tb` WHERE `name` LIKE "%'.$_GET['getsearch'].'%" ORDER BY `id` DESC';
    $row = mysqli_query($conn, $sql);
    $result = mysqli_fetch_all($row);
    $count = count($result);
    } else {
        
    $sql = 'SELECT * FROM `vegamovies_tb` ORDER BY `id` DESC LIMIT 200';
    $row = mysqli_query($conn, $sql);
    $result = mysqli_fetch_all($row);
    
    $sql_count = 'SELECT * FROM `vegamovies_tb`';
    $row_count = mysqli_query($conn, $sql_count);
    $count = count(mysqli_fetch_all($row_count));

    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate Link</title>
    <style>
        section {
            margin-bottom: 20px;
        }
        section input {
            padding-left: 10px;
            line-height: 22px;
        }
        section button {
            background: blueviolet;
            color: #fff;
            padding: 5px 30px;
            border: 2px solid blueviolet;
            border-radius: 5px;
        }

       
    body {
      background: #6cffe4;
      font-family: sans-serif;
      padding: 20px;
    }
    .cc{
      display: flex;
      width: 100%;
    }

    .h1 {
      color: blueviolet;
    }

    .mylink {
      height: 30px;
      width: 100%;
      margin-bottom: 20px;
    }

    .btn {
      background: green;
      color: white;
      border: none;
      border-radius: 5px;
      padding: 15px 25px;
      box-shadow: 1px 1px 2px gray;
      font-weight: 600;
    }

    .btn:hover {
      box-shadow: none;
      scale: 0.95;
    }

    .btn1 {
      background: #9d9d9d;
      margin-right: 15px;
    }

    .btn2 {
      margin: 20px 5px;
      background: #0909df;
    }
  </style>
    
</head>
<body>

<section>
    <input type="number" name="getlink" placeholder="Number">
    <a target="_blank" id="getlink" href=""><button>Generate <Link></Link></button></a>    
    </section>

<section>
    <input type="text" name="getsearch" placeholder="Search here...">
    <a id="getsearch" href=""><button>Search</button></a>    
    </section>

 
  
    <section>
    <?php
  
    echo $count;


    for ($i=0; $i <mysqli_num_rows($row) ; $i++) { 
      echo '<div class="cc">
              <div class="c1">
                <h3 class="h1">'.$result[$i][1].'</h3>
                <input type="text" value="'.$result[$i][2].'" class="mylink">
                <button class="btn btn1" onclick="myFunction('.$i.')">Copy link</button>
                <a href="'.$result[$i][2].'" target="_blank"><button class="btn">Visit page</button></a>
              </div>
            </div>';
    }
  
  ?>
    </section>
    <script>
        try {
            document.querySelector('input[name="getsearch"]').addEventListener('input',()=>{
            document.querySelector('#getsearch').href = `./getlink.php?getsearch=${document.querySelector('input[name="getsearch"]').value}`            
        })
        } catch (error) {
            
        }

        try {
            document.querySelector('input[name="getlink"]').addEventListener('input',()=>{
            document.querySelector('#getlink').href = `./getlinkconn.php?getlink=${document.querySelector('input[name="getlink"]').value}`
            
        })
        } catch (error) {
            
        }
        
        try {


// jk = 10
document.querySelector('#getlink').addEventListener('click',()=>{
  setTimeout(function () {
    y = document.querySelector('input[name="getlink"]')
  y.value = parseInt(y.value)+20
  document.querySelector('#getlink').href = `./getlinkconn.php?getlink=${document.querySelector('input[name="getlink"]').value}`
  }, 100)

//   for (let i = 0; i < 10; i++) {
//       if (jk){
//     document.querySelector('#getlink').click()
//     jk -=1;
//     }    
//     }     
})
  

} catch (error) {

}

        function myFunction(a) {
  // Get the text field
  var copyText = document.getElementsByClassName("mylink")[a];

  // Select the text field
  copyText.select();
  copyText.setSelectionRange(0, 99999); // For mobile devices

  // Copy the text inside the text field
  navigator.clipboard.writeText(copyText.value);
}
    </script>
     
</body>
</html>