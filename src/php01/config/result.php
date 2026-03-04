<?php
$person = htmlspecialchars($_GET['person'], ENT_QUOTES);
print "私の名前は、". $person ;
echo "<br />";
$set = htmlspecialchars($_GET['set'], ENT_QUOTES);
print "ご希望の商品は、". $set ;
echo "<br />" ;
$quantity = htmlspecialchars($_GET['quantity'], ENT_QUOTES);
print "注文数は、". $quantity ;
