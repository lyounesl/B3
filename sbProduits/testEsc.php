<?php
	require 'vendor/autoload.php';
	use Laminas\Escaper\Escaper;
	$escaper = new Escaper('utf-8');
	echo $escaper -> escapeHTML('<b>XSS</b>');
?>
