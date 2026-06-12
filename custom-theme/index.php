<!DOCTYPE HTML>
<!--
	Editorial by HTML5 UP
	html5up.net | @ajlkn
	Free for personal and commercial use under the CCA 3.0 license (html5up.net/license)
-->
<html>
	<head>
		<?php
		 	wp_head();
			include 'components/saved_settings.php';
		?>
		<style>
			:root{
				--accent-color: <?php echo $accent_color;?>;
				--fade-color: rgba(<?php echo $accent_color_rgba?>, 0.1)
			}
		</style>
	</head>
	<body class="is-preload">

		<!-- Wrapper -->
			<div id="wrapper">

				<!-- Main -->
					<div id="main">
						<div class="inner">

							<!-- Header -->
								<?php get_header() ?>

							<!-- Banner -->
								<section id="banner">
									<div class="content">
										<header>
											<h1>Hi, I’m Editorial<br />
											by HTML5 UP<br><?php echo $has_sidebar ?></h1>
											<p>A free and fully responsive site template</p>
										</header>
										<p>Aenean ornare velit lacus, ac varius enim ullamcorper eu. Proin aliquam facilisis ante interdum congue. Integer mollis, nisl amet convallis, porttitor magna ullamcorper, amet egestas mauris. Ut magna finibus nisi nec lacinia. Nam maximus erat id euismod egestas. Pellentesque sapien ac quam. Lorem ipsum dolor sit nullam.</p>
										<ul class="actions">
											<li><a href="#" class="button big">Learn More</a></li>
										</ul>
									</div>
									<span class="image object">
										<img src="<?php echo $main_image;?>" alt="" />
									</span>
								</section>

							<!-- Section 1: Pages are listed here-->
								<section>
									<header class="major">
										<h2>Erat lacinia</h2>
									</header>
									<div class="features">
										<article>
											<span class="icon fa-gem"></span>
											
											<div class="content">
												<h3>Portitor ullamcorper</h3>
												<p>Aenean ornare velit lacus, ac varius enim lorem ullamcorper dolore. Proin aliquam facilisis ante interdum. Sed nulla amet lorem feugiat tempus aliquam.</p>
											</div>
										</article>
										<article>
											<span class="icon solid fa-paper-plane"></span>
											<div class="content">
												<h3>Sapien veroeros</h3>
												<p>Aenean ornare velit lacus, ac varius enim lorem ullamcorper dolore. Proin aliquam facilisis ante interdum. Sed nulla amet lorem feugiat tempus aliquam.</p>
											</div>
										</article>
										<article>
											<span class="icon solid fa-rocket"></span>
											<div class="content">
												<h3>Quam lorem ipsum</h3>
												<p>Aenean ornare velit lacus, ac varius enim lorem ullamcorper dolore. Proin aliquam facilisis ante interdum. Sed nulla amet lorem feugiat tempus aliquam.</p>
											</div>
										</article>
										<article>
											<span class="icon solid fa-signal"></span>
											<div class="content">
												<h3>Sed magna finibus</h3>
												<p>Aenean ornare velit lacus, ac varius enim lorem ullamcorper dolore. Proin aliquam facilisis ante interdum. Sed nulla amet lorem feugiat tempus aliquam.</p>
											</div>
										</article>
									</div>
								</section>

							<!-- Section 2: posts are listed here-->
								<section>
									<header class="major">
										<h2>Recent Posts:</h2>
									</header>
									<div class="posts">
										<?php 
										$post_counter_2 = 0;
                                        while(have_posts()){
                                            the_post();
											$post_counter_2 ++;
											if ($post_counter_2 > 6) break;
                                            ?>
                                            <article>
											<a href="<?php the_permalink() ?>" class="image"><?php the_post_thumbnail()?></a>
											<h3><?php the_title()?></h3>
											<p><?php the_excerpt() ?></p>
											<ul class="actions">
											<li><a href="<?php the_permalink() ?>" class="button">More</a></li>
											</ul>
										</article>
                                            <?php
                                        }
											if ((count(get_posts())) < 6){
												if ((count(get_posts())) == $post_counter_2){
													$leftover_posts = 6 - count(get_posts());
													while ($leftover_posts > 0){
														$leftover_posts -= 1;
														?><article></article><?php
													}
												}
											}
                                        ?>
									</div>
								</section>

						</div>
					</div>
				<?php if ($has_sidebar != 'disabled'){
				include ('components/sidebar.php');
				};
				?>
			</div>
                           <?php if ($has_sidebar == 'disabled'){
				get_footer();;
				};
				?>
		<!-- Scripts
        			<script src="assets/js/jquery.min.js"></script>
			<script src="assets/js/browser.min.js"></script>
			<script src="assets/js/breakpoints.min.js"></script>
			<script src="assets/js/util.js"></script>
			<script src="assets/js/main.js"></script>
        
        -->


	</body>
</html>