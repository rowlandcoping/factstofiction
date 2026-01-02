<?php


$articles = array (


'<p class="links"><a href="http://www.cookery-corner.co.uk/" target="blank" >Cookery Corner</a></p>',
'<p class="links"><a href="/stories/other/bureaucracy.php">Nightmarish Bureaucracy</a></p>',
'<p class="links"><a href="/novels/literary/reluctant/extract1.php">The Reluctant Salesman</a></p>',
'<p class="links"><a href="http://rovingrowland.blogspot.co.uk/2008/07/departure-and-arrival.html" target="blank">American Adventure</a></p>',
'<p class="links"><a href="/novels/literary/obsession/extract1.php">Obsession</a></p>',
'<p class="links"><a href="/novels/scifi/genesis/extract1.php">Genesis - Part I</a></p>',
'<p class="links"><a href="/stories/novellas/throughwings/prologue.php">Through the Wings</a></p>',
'<p class="links"><a href="/articles/politics/deathofliberals.php">4th April 2011</a><br /><a href="/articles/politics/deathofliberals.php">Death of The Liberals</a></p>',
'<p class="links"><a href="/stories/scifi/bounty/1.php">The Bounty Hunter</a></p>',
'<p class="links"><a href="/articles/politics/atheism.php">April 2011</a><br /><a href="/articles/politics/atheism.php">Evangelical Atheists are just as bad</a></p>',
'<p class="links"><a href="/articles/lifestyle/fiveaday.php">December 2011</a><br /><a href="/articles/lifestyle/fiveaday.php">Jamie Oliver is wrong</a></p>',
'<p class="links"><a href="/articles/sport/footballfans.php">4th March 2012</a><br /><a href="/articles/sport/footballfans.php">Football fans should stand together</a></p>',
'<p class="links"><a href="/articles/sport/cityunited.php">1st May 2012</a><br /><a href="/articles/sport/cityunited.php">Report - City vs United</a></p>',


) ;



krsort ($articles);


foreach ($articles as $a) 

{
    print "$a"; 
}

?>