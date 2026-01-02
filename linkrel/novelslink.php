<?php


$articles = array (

//0
'<p class="links"><a href="/articles/articles.php"></a></p>',
//1
'<p class="links"><a href="/novels/scifi/genesis/extract1.php">Genesis - Part I</a></p>',
//2
'<p class="links"><a href="/novels/literary/reluctant/extract1.php">The Reluctant Salesman</a></p>',
//3
'<p class="links"><a href="/novels/literary/obsession/extract1.php">Obsession</a></p>',
) ;




$articles = link_remove($articles, $pieceno);
krsort ($articles);


foreach ($articles as $a) 

{
    print "$a"; 
}

?>