<?php
	$f=fopen("data.txt","w");
	fwrite($f, "hello,nepal");
	fclose($f);
	echo "file created."
?>