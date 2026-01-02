<?php


$updatelink = array(
//0
'<p align=center><a href="/blog/blogricksteinleekcannelloni.php">30/12/06</a><br align=center><a href="/blog/blogricksteinleekcannelloni.php">Rick Stein Leek Cannelloni Nightmare</a>',           
//1
'<p align=center><a href="/reviews/reviewuselesschristmaspresent.php">07/01/07</a><br align=center><a href="/reviews/reviewuselesschristmaspresent.php">Useless Christmas Present Review update</a>',
//2
'<p align=center><a href="/reviews/feedbackuselesschristmaspresent.php">07/01/07</a><br align=center><a href="/reviews/feedbackuselesschristmaspresent.php">Present Review feedback</a>',
//3
'<p align=center><a href="about.php">08/01/07</a><br align=center><a href="about.php">About Cookery Corner added</a>',
//4
'<p align=center><a href="/archive/archive.php">04/06/07</a><br align=center><a href="/archive/archive.php">Archive now archiving stuff</a>',
//5
'<p align=center><a href="/blog/blogfooddiary.php">04/06/07</a><br align=center><a href="/blog/blogfooddiary.php">Food Diary</a>',
//6
'<p align=center><a href="/recipe/recipetunalasagna.php">04/06/07</a><br align=center><a href="/recipe/recipetunalasagna.php">Tuna Lasagne</a>',
//7
'<p align=center><a href="/reviews/reviewsoftboiledegg.php">11/06/07</a><br align=center><a href="/reviews/reviewsoftboiledegg.php">Soft Boiled Egg Review</a>',
//8
'<p align=center><a href="/feedback/feedback190609.php">19/06/09</a><br align=center><a href="/feedback/feedback190609.php">Your e-mails</a>',
//9
'<p align=center><a href="/recipe/recipechickenpineapple.php">20/06/09</a><br align=center><a href="/recipe/recipechickenpineapple.php">Chicken Tropicano</a>',
//10
'<p align=center><a href="/recipe/recipedauphinoisepotatoes.php">04/07/09</a><br align=center><a href="/recipe/recipedauphinoisepotatoes.php">Dauphinoise Potatoes</a>',
//11
'<p align=center><a href="/reviews/reviewtransport.php">07/07/09</a><br align=center><a href="/reviews/reviewtransport.php">"Nightmarish Bureaucracy"</a>',
//12
'<p align=center><a href="/blog/blogfoodinfrance.php">07/07/09</a><br align=center><a href="/blog/blogfoodinfrance.php">Le Cuisine de France</a>',
//13
'<p align=center><a href="/reviews/reviewplymoutharchitecture.php">27/07/09</a><br align=center><a href="/reviews/reviewplymoutharchitecture.php">Plymouth Architecture Review</a>',
//14
'<p align=center><a href="/blog/blogrecessionrestaurants.php">28/07/09</a><br align=center><a href="/blog/blogrecessionrestaurants.php">Food Recession</a>',
//15
'<p align=center><a href="/reviews/reviewscomedinewithmepreview.php">20/01/10</a><br align=center><a href="/reviews/reviewscomedinewithmepreview.php">"Come Dine With Me" Special - Preview</a>',
//16
'<p align=center><a href="/reviews/reviewscomedinewithmespecial.php">07/02/10</a><br align=center><a href="/reviews/reviewscomedinewithmespecial.php">"Come Dine With Me" Special</a>',
);



$updatelink = update_remove($updatelink, $update);
krsort ($updatelink);


foreach ($updatelink as $a) {
    print "$a"; 

}

?>