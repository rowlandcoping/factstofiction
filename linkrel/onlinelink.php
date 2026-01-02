<?php


$articles = array (
//0
'<p class="links"><a href /></p>',
//1
'<p class="links"><a href="http://maxplenty.blogspot.com/search?updated-min=2009-01-01T00:00:00-08:00&updated-max=2010-01-01T00:00:00-08:00&max-results=6" target="blank">Money for Nothing</a></p>',
//2
'<p class="links"><a href="http://www.cookery-corner.co.uk/" target="blank" >Cookery Corner</a></p>',
//3
'<p class="links"><a href="http://rovingrowland.blogspot.co.uk/2008/07/departure-and-arrival.html" target="blank">American Adventure</a></p>',
//4

) ;




$articles = link_remove($articles, $pieceno);



foreach ($articles as $a) 

{
    print "$a"; 
}

?>
