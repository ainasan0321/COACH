<?php
function triangle ($a , $b)
{
    return $a * $b /2 ;
}
function square ($a , $b)
{
    return $a * $b ;
}
function trapezoid ($c , $d , $b)
{
    return ($c + $d) *$b /2 ;
}

echo triangle (4 , 5) ;
echo "<br />";
echo square (4 , 5);
echo "<br />";
echo trapezoid ( 4, 5, 6) ;