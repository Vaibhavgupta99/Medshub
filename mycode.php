<?php
error_reporting(E_ERROR | E_PARSE);
function get_title($url){     

    if(strlen(file_get_contents($url))>0){
      $str = trim(preg_replace('/\s+/', ' ', file_get_contents($url))); // supports line breaks inside <title>
      preg_match("/\<title\>(.*)\<\/title\>/i",$str,$title); // ignore case
      return $title[1];
    }
  }   
$i = 297492;
$j = $i+10 ;

$a=array();
/* for ($i; $i < $j ; $i++) {   
  array_push($a,get_title("https://vgmlinks.fun/thcmvj000".$i."/"));      
} */
for ($i; $i < $j ; $i++) {   
  echo get_title("https://vgmlinks.fun/thcmvj000".$i."/");   
  echo '<br>';   
}
?>

