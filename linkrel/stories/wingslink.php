<?php set_include_path( get_include_path() . PATH_SEPARATOR . $_SERVER['DOCUMENT_ROOT'] ); ?>

<?php

$articles = array (

//0
'<a href="stories/novellas/throughwings/prologue.php">Prologue</a>',
//1
'<a href="stories/novellas/throughwings/one.php">1</a>',
'<a href="stories/novellas/throughwings/2.php">2</a>',
'<a href="stories/novellas/throughwings/3.php">3</a>',
'<a href="stories/novellas/throughwings/4.php">4</a>',
'<a href="stories/novellas/throughwings/5.php">5</a>',
'<a href="stories/novellas/throughwings/6.php">6</a>',
'<a href="stories/novellas/throughwings/7.php">7</a>',
'<a href="stories/novellas/throughwings/8.php">8</a>',
'<a href="stories/novellas/throughwings/9.php">9</a>',
'<a href="stories/novellas/throughwings/10.php">10</a>',
'<a href="stories/novellas/throughwings/11.php">11</a>',
'<a href="stories/novellas/throughwings/12.php">12</a>',
'<a href="stories/novellas/throughwings/13.php">13</a>',
'<a href="stories/novellas/throughwings/14.php">14</a>',
'<a href="stories/novellas/throughwings/15.php">15</a>',
'<a href="stories/novellas/throughwings/16.php">16</a>',
'<a href="stories/novellas/throughwings/17.php">17</a>',
'<a href="stories/novellas/throughwings/18.php">18</a>',
'<a href="stories/novellas/throughwings/19.php">19</a>',
'<a href="stories/novellas/throughwings/20.php">20</a>',
'<a href="stories/novellas/throughwings/21.php">21</a>',
'<a href="stories/novellas/throughwings/22.php">22</a>',
'<a href="stories/novellas/throughwings/epilogue.php>epilogue</a>',


) ;




$articles = link_remove($articles, $pieceno);



foreach ($articles as $a) 

{
    echo "$a"; 
}

?>