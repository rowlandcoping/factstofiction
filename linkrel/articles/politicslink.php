<p class="links"><img src="/links/images/recipeweek.bmp" alt="More Recipes" /></p>




<?php
$recipe = array (

//0
'<p class="links"><a href="recipetunalasagna.php">04/06/07</a><br /><a href="recipetunalasagna.php">Tuna Lasagna</a></p>',
//1
'<p class="links"><a href="recipechickenpineapple.php">20/06/09</a><br /><a href="recipechickenpineapple.php">Chicken Tropicano</a></p>',
//2
'<p class="links"><a href="recipedauphinoisepotatoes.php">04/07/09</a><br /><a href="recipedauphinoisepotatoes.php">Dauphinoise Potatoes</a></p>',
//3
'<p class="links"><a href="recipechickenlemontarragon.php">20/02/10</a><br /><a href="recipechickenlemontarragon.php">Chicken with Lemon and Tarragon</a></p>',
) ;


$recipe = link_remove($recipe, $pieceno);
krsort ($recipe);
foreach ($recipe as $a) {
    print "$a"; 

}

?>


