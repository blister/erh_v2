<?php 
	global $App;

	
	$blog_route = $App->blog_route;

	$parts = [...$App->route_parts];

	$year = $month = $day = $article = null;
	$date_object = array(
		'year'  => null,
		'month' => null,
		'day'   => null,
		'nice'  => '',
	);
	if ( count($parts) ) {
		$year = array_shift($parts);
		$date_object['year'] = $year;
		$date_object['nice'] = $year;

		$year_object = $blog_route[$year] ?? null;
		$App->objects['year'] = $year_object;
	}
	if ( count($parts) ) {
		$month = array_shift($parts);
		$date_object['month'] = $month;
		$date_object['nice'] .= "-{$month}";

		$month_object = $blog_route[$year][$month] ?? null;
		$App->objects['month'] = $month_object;
	}
	if ( count($parts) ) {
		$day = array_shift($parts);
		$date_object['day'] = $day;
		$date_object['nice'] .= "-{$day}";

		$day_object = $blog_route[$year][$month][$day] ?? null;
		$App->objects['day'] = $day_object;
	}
	if ( count($parts) ) {
		$article = array_shift($parts);
		$article_object = $blog_route[$year][$month][$day][$article] ?? null;


		$post_file = "{$App->BASE_PATH}/templates/views/blog/posts/{$article_object['file']}";
		$article_object['full-path']   = $post_file;
		$article_object['is-file']     = is_file($post_file);
		$article_object['is-readable'] = is_readable($post_file);
		if ( is_file($post_file) && is_readable($post_file) ) {
			$contents = file_get_contents($post_file);

			$article_object['contents'] = $contents;
		}
		
		$App->objects['article'] = $article_object;

		$App->title($article_object['title'], true);
	}

	$App->objects['date'] = $date_object;



	
	


