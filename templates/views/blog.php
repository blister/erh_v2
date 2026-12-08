<?php 
	global $App;


	$article = $App->objects['article'];
	$day     = $App->objects['day'];
	$month   = $App->objects['month'];
	$year    = $App->objects['year'];

	if ( $article ) {
		include 'blog/article.php';
		include 'blog/404.php';
	} else if ( $day ) {
		// include 'blog/day.php';
	} else if ( $month ) {
		// include 'blog/month.php';
	} else if ( $year ) {
		// include 'blog/year.php';
	} else {
		include 'blog/404.php';
	}
?> 
