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
											<h1><?php echo single_cat_title();?></h1>
										</header>
										<p><?php echo category_description();?></p>

									</div>
								</section>

							<!-- Section 2: posts are listed here-->
								<section>
									<header class="major">
										<h2>Posts in <?php echo single_cat_title();?>:</h2>
									</header>
									<div class="posts">
										<?php 
										$post_counter_2 = 0;
                                        while(have_posts()){
                                            the_post();
											$post_counter_2 ++;
											if ($post_counter_2 > 9) break;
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