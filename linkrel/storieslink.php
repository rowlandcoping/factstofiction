<?php


$articles = array (

//0
'<p class="links"><a href="/stories/stories.php"></a></p>',
//1
'<p class="links"><a href="/stories/other/bureaucracy.php">Nightmarish Bureaucracy</a></p>',
//2
'<p class="links"><a href="/stories/novellas/throughwings/prologue.php">Through the Wings</a></p>',
//3
'<p class="links"><a href="/stories/scifi/bounty/1.php">The Bounty Hunter</a></p>',
) ;




$articles = link_remove($articles, $pieceno);
krsort ($articles);

foreach ($articles as $a) 

{
    print "$a"; 
}

?>