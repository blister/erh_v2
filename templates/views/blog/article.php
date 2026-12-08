<?php 
	global $App;

	$article = $App->objects['article'];
	$date = $App->objects['date'];

	$pd = new Parsedown();
?> 
		<style type="text/css">
			header {
				margin-bottom: 2em;
			}

			.two-columns {
				display: flex;
				flex-wrap: wrap;
				gap: 20px; /* Adjust the space between columns as needed */
			}

			.two-columns > div {
				flex: 1; /* Allows each child div to grow equally */
				min-width: 250px; /* Prevents the columns from getting too narrow before stacking */
			}

			@media (max-width: 600px) {
				.two-columns {
					flex-direction: column;
				}
			}

			@media (prefers-color-scheme: dark) {
				header nav ul li img {
					filter: invert(1);
				}
			}
		</style>

		<!-- <section id="fundamentals"> -->
		<!-- 	<blockquote> -->
		<!-- 		<p> -->
		<!-- 			On a long enough timeline, the survival rate of everyone -->
		<!-- 			drops to zero. -->
		<!-- 		</p> -->
		<!-- 		<footer>The Narrator, <cite>Fight Club, Chuck Palahniuk</cite>, 1996</footer> -->
		<!-- 	</blockquote> -->
		<!-- </section> -->

		<!-- Features section-->

		<!-- Businesses section-->
        <section id="details">
			<h1 style="font-family:Caveat,cursive;"><?= $article['title']; ?></h1>
			<aside>
				The Wayback Machine saved the day!
			</aside>
			<p>
				This article was originally published on <strong><?= nice_date($date['nice']); ?></strong>.
			</p>
        </section>

		<a name="blog"></a>
		<section id="blog">
			<div class="parsedown">
				<?= $pd->text($article['contents']); ?>
			</div>
		</section>
		
        <section id="introduction">
			<div class="two-columns">
				<div>
					<h1 style="font-family:Caveat,cursive;">I'm Eric!</h1>
					<figure>
						<img
							loading="lazy"
							src="/images/eric.jpg"
							alt="Picture of Eric Ryan Harrison"
						>
						<figcaption>That is me ^</figcaption>
					</figure>
				</div>
				<div>
					<h3>Hello!</h3>
					<p>
						My name is Eric Ryan Harrison and I'm a software engineer,
						<a href="https://makestartups.com">entrepreneur</a>, 
						<a href="https://a.co/d/7dVWGQi">writer</a>, Angel Investor,
						and someone that loves to create new products.
					</p>
					<p>
						I'm cofounder and CTO of <a href="https://makestartups.com">Make Startups, Inc</a>
						and help run our associated 501(c)(3) non-profit <a href="https://makestartups.org">Make Startups.org</a>
						where we try to make it easier for people to launch, run, and 
						optimize new businesses in America.
					</p>
				</div>
			</div>
        </section>
		
		<hr>
