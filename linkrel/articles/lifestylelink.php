
<p class="links"><img src="/links/images/reviews.bmp" alt="More Reviews" /></p>



<?php
$reviews = array (

//0
'<p class="links"><a href="reviewuselesschristmaspresent.php">01/01/07</a><br /><a href="reviewuselesschristmaspresent.php">Useless Christmas Present Review</a></p>',
//1
'<p class="links"><a href="reviewsoftboiledegg.php">12/06/07</a><br /><a href="reviewsoftboiledegg.php">Soft Boiled Egg Review</a></p>',
//2
'<p class="links"><a href="reviewtransport.php">07/07/09</a><br /><a href="reviewtransport.php">"Nightmarish Bureaucracy"</a></p>',
//3
'<p class="links"><a href="reviewplymoutharchitecture.php">27/07/09</a><br /><a href="reviewplymoutharchitecture.php">Plymouth Architecture Review</a></p>',
//4
'<p class="links"><a href="reviewscomedinewithmepreview.php">20/01/10</a><br /><a href="reviewscomedinewithmepreview.php">"Come Dine With Me" Special - Preview</a></p>',
//5
'<p class="links"><a href="reviewscomedinewithmespecial.php">07/02/10</a><br /><a href="reviewscomedinewithmespecial.php">"Come Dine With Me" Special</a></p>',
);

$reviews = link_remove($reviews, $pieceno);
krsort ($reviews);


foreach ($reviews as $a) {
    print "$a"; 

}


?>

