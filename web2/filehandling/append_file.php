<?php
	$f=fopen("data.txt","a");
	fwrite($f, "<br>hello bim 4th sem");
	fclose($f);
	echo "data added.";

?>