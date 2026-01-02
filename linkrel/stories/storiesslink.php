<?php


$articles = array (

//0
'<p class="links"><a href="/articles/articles.php"></a><br /><a href="/articles/articles.php"></a></p>',
//1

//2


) ;




$articles = link_remove($articles, $pieceno);
krsort ($articles);


foreach ($articles as $a) 

{
    print "$a"; 
}

?>