<?php
	$file=fopen("data.txt","r");
	//charecter by charecter
	// while(!(feof($file))){
	// 	echo fgetc($file);
	// }


	//line by line
	// while(!(feof($file))){
	// 	echo fgets($file);
	// }

	//entire content at once
	echo fread($file, filesize("data.txt"));
	fclose($file);


?>