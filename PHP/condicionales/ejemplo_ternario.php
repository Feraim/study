<?php

$camisetas=8;
$precio=10;
($camisetas>=3)?$precio=$precio-($precio*0.20):$precio=$precio-($precio*0.10);

echo "Me compre $camisetas camisetas, me costó ".$camisetas*$precio;
?>