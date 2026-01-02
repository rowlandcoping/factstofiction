<p class="links"><img src="/links/images/morefeedback.bmp" alt="More Feedback" /></p>



<?php
$reviews = array (

//0
'<p class="links"><a href="/feedback/feedbackuselesschristmaspresent.php">07/01/07</a><br /><a href="/feedback/feedbackuselesschristmaspresent.php">Present Review feedback</a></p>',
//1
'<p class="links"><a href="/feedback/feedback190609.php">19/06/09</a><br /><a href="/feedback/feedback190609.php">Your e-mails</a></p>',
);

$reviews = link_remove($reviews, $pieceno);
krsort ($reviews);


foreach ($reviews as $a) {
    print "$a"; 

}


?>

