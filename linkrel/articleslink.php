<?php


$articles = array (

//0
'<p class="links"><a href="/articles/articles.php"></a><br /><a href="/articles/articles.php"></a></p>',
//1
'<p class="links"><a href="/articles/politics/deathofliberals.php">4th April 2011</a><br /><a href="/articles/politics/deathofliberals.php">Death of The Liberals</a></p>',
//2
'<p class="links"><a href="/articles/politics/atheism.php">April 2011</a><br /><a href="/articles/politics/atheism.php">Evangelical Atheists are just as bad</a></p>',
//3
'<p class="links"><a href="/articles/lifestyle/fiveaday.php">December 2011</a><br /><a href="/articles/lifestyle/fiveaday.php">Jamie Oliver is wrong</a></p>',
//4
'<p class="links"><a href="/articles/sport/footballfans.php">4th March 2012</a><br /><a href="/articles/sport/footballfans.php">Football fans should stand together</a></p>',
//5
'<p class="links"><a href="/articles/sport/cityunited.php">1st May 2012</a><br /><a href="/articles/sport/cityunited.php">Report - City vs United</a></p>',

) ;




$articles = link_remove($articles, $pieceno);
krsort ($articles);


foreach ($articles as $a) 

{
    print "$a"; 
}

?>