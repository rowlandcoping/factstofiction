<?php


$articles = array (

//0
'<p class="links"><a href="/articles/articles.php">04/04/11</a><br /><a href="/articles/articles.php">The Death of the Liberals</a></p>',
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