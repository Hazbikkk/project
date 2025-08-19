<?php

function polindrom($string)
{
    $revString = strrev($string);
    if($string == $revString)
    {
        $text = "$string - это полиндром";
    }
    else{
        $text = 'это не полиндром';
    }
    return $text;
}

$lol = 'lol';

echo polindrom($lol);

?>