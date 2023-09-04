<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta data-vue-meta="ssr" property="og:url" content="https://moviertx.com//movie_conn.php?search=hollywood&amp;page=1" data-vmid="og:url">
    <meta data-vue-meta="ssr" property="og:url" content="https://moviertx.com//movie_conn.php?search=bollywood&amp;page=1" data-vmid="og:url">
    <meta data-vue-meta="ssr" property="og:url" content="https://moviertx.com//movie_conn.php?search=south-india&amp;page=1" data-vmid="og:url">
    <meta data-vue-meta="ssr" property="og:url" content="https://moviertx.com//movie_conn.php?search=2023&amp;page=1" data-vmid="og:url">    
    <meta data-vue-meta="ssr" charset="utf-8" data-vmid="utf-8">
    <meta data-vue-meta="ssr" property="og:title" content=
    <?php if (isset($_GET['post_id'])) {
       echo $row['movie_name'];
    }else {
      echo "Watch &amp; download Hindi movies in 480p, 720p, 1080p, HD and 4k on moviertx.com | Moviertx";
    }  ?>
    data-vmid="og:title">    
    <meta data-vue-meta="ssr" name="description" content="Direct Download Latest Movies and Web-series, Hollywood, Bollywood, South-India, Marvel, Disney Movies, Animation, Cartoon, PC-Games, Windows-Games & Softwares." data-vmid="description">
    <meta data-vue-meta="ssr" itemprop="image" content="./assets/uploads/<?php if(isset($_GET['post_id'])){echo $row['movie_poster'];}else {
      echo "movielogo.png";
    }  ?>" data-vmid="image">    
    <meta data-vue-meta="ssr" property="og:site_name" content="Moviertx" data-vmid="og:site_name">
    <meta data-vue-meta="ssr" name="domain" content="https://www.moviertx.com" data-vmid="domain">
    <meta data-vue-meta="ssr" itemprop="keywords" content="moviertx, mrtx, latest movie download, web series, films, animation, ott, movie, tv shows, originals, music, movie download" data-vmid="keywords">
    <meta data-vue-meta="ssr" property="og:type" content="website" data-vmid="og:type">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-gH2yIJqKdNHPEq0n4Mqa/HGKIhSkIHeL5AyhkYV8i59U5AR6csBvApHHNl/vI1Bx" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!--<link rel="stylesheet" href="./assets/css/bootstrap.min.css">-->
    <!--<link rel="stylesheet" href="./assets/css/all.min.css">-->
    <link rel="stylesheet" href="./assets/css/style.css">
    <link rel="stylesheet" href="./assets/css/moviertx.css"> 
    <title><?php if (isset($_GET['post_id'])) {
       echo $row['movie_name'];
    }else {
      echo "M O V I E - R T X";
    }  ?></title>
    <link rel="shortcut icon" href="./assets/uploads/<?php if(isset($_GET['post_id'])){echo $row['movie_poster'];}else {
      echo "movielogo.png";
    }  ?>" type="image/x-icon">   
   
</head>
<body>
   

