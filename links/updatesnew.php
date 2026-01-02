<?php



$updatelink = array(
//0
'<p class="links"><a href="/blog/blogricksteinleekcannelloni.php">30/12/06</a><br /><a href="/blog/blogricksteinleekcannelloni.php">Rick Stein Leek Cannelloni Nightmare</a></p>',           
//1
'<p class="links"><a href="/reviews/reviewuselesschristmaspresent.php">07/01/07</a><br /><a href="/reviews/reviewuselesschristmaspresent.php">Useless Christmas Present Review update</a></p>',
//2
'<p class="links"><a href="/reviews/feedbackuselesschristmaspresent.php">07/01/07</a><br /><a href="/reviews/feedbackuselesschristmaspresent.php">Present Review feedback</a></p>',
//3
'<p class="links"><a href="about.php">08/01/07</a><br /><a href="/about.php">About Cookery Corner added</a></p>',
//4
'<p class="links"><a href="/archive/archive.php">04/06/07</a><br /><a href="/archive/archive.php">Archive now archiving stuff</a></p>',
//5
'<p class="links"><a href="/blog/blogfooddiary.php">04/06/07</a><br /><a href="/blog/blogfooddiary.php">Food Diary</a></p>',
//6
'<p class="links"><a href="/recipe/recipetunalasagna.php">04/06/07</a><br /><a href="/recipe/recipetunalasagna.php">Tuna Lasagne</a></p>',
//7
'<p class="links"><a href="/reviews/reviewsoftboiledegg.php">11/06/07</a><br /><a href="/reviews/reviewsoftboiledegg.php">Soft Boiled Egg Review</a></p>',
//8
'<p class="links"><a href="/feedback/feedback190609.php">19/06/09</a><br /><a href="/feedback/feedback190609.php">Your e-mails</a></p>',
//9
'<p class="links"><a href="/recipe/recipechickenpineapple.php">20/06/09</a><br /><a href="/recipe/recipechickenpineapple.php">Chicken Tropicano</a></p>',
//10
'<p class="links"><a href="/recipe/recipedauphinoisepotatoes.php">04/07/09</a><br /><a href="/recipe/recipedauphinoisepotatoes.php">Dauphinoise Potatoes</a></p>',
//11
'<p class="links"><a href="/reviews/reviewtransport.php">07/07/09</a><br /><a href="/reviews/reviewtransport.php">"Nightmarish Bureaucracy"</a></p>',
//12
'<p class="links"><a href="/blog/blogfoodinfrance.php">07/07/09</a><br /><a href="/blog/blogfoodinfrance.php">Le Cuisine de France</a></p>',
//13
'<p class="links"><a href="/reviews/reviewplymoutharchitecture.php">27/07/09</a><br /><a href="/reviews/reviewplymoutharchitecture.php">Plymouth Architecture Review</a></p>',
//14
'<p class="links"><a href="/blog/blogrecessionrestaurants.php">28/07/09</a><br /><a href="/blog/blogrecessionrestaurants.php">Food Recession</a></p>',
//15
'<p class="links"><a href="/reviews/reviewscomedinewithmepreview.php">20/01/10</a><br /><a href="/reviews/reviewscomedinewithmepreview.php">"Come Dine With Me" Special - Preview</a></p>',
//16
'<p class="links"><a href="/reviews/reviewscomedinewithmespecial.php">07/02/10</a><br /><a href="/reviews/reviewscomedinewithmespecial.php">"Come Dine With Me" Special</a></p>',
//17
'<p class="links"><a href="/recipe/recipechickenlemontarragon.php">20/02/10</a><br /><a href="/recipe/recipechickenlemontarragon.php">Chicken with Lemon and Tarragon</a></p>',
);

$updatelink = update_remove($updatelink, $update);
krsort ($updatelink);


foreach ($updatelink as $a) {
    print "$a"; 

}

?>