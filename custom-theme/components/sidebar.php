				<!-- Sidebar -->
				<div id="sidebar">
						<div class="inner">

							<!-- Search -->
								<section id="search" class="alt" style=">.search {display:none}">
										<?php get_search_form(); ?>
								</section>

							<!-- Menu -->
								<nav id="menu">
									<header class="major">
										<h2>Menu</h2>
									</header>
									<ul>
										<li><a href="<?php echo home_url(); ?>">Homepage</a></li>
										<li>
											<span class="opener">Categories</span>
											<ul>
												<?php 
												wp_list_categories(array('title_li' => __('')));
												?>
											</ul>
										</li>
										<?php wp_list_pages(array('title_li' => __('')));?>
									</ul>
								</nav>

							<!-- Section -->
								<section>
									<header class="major">
										<h2>Recent:</h2>
									</header>
									<div class="mini-posts">
                                        <?php 
										$post_counter = 0;
                                        while(have_posts()){
                                            the_post();
											$post_counter ++;
											if ($post_counter > 2) break;
                                            ?>
                                            <article>
											<a href="<?php the_permalink() ?>" class="image"><?php the_post_thumbnail()?></a>
											<p><?php the_excerpt() ?></p>
										</article>
                                            <?php
                                        }
                                        ?>
									</div>
									<ul class="actions">
										<li><a href="<?php get_site_url(); ?>/?s=" class="button">More</a></li>
									</ul>
								</section>

							<!-- Section -->
								<section>
									<header class="major">
										<h2>Get in touch</h2>
									</header>
									<p>Sed varius enim lorem ullamcorper dolore aliquam aenean ornare velit lacus, ac varius enim lorem ullamcorper dolore. Proin sed aliquam facilisis ante interdum. Sed nulla amet lorem feugiat tempus aliquam.</p>
									<ul class="contact">
										<?php
										$contact_phone = get_option('contact_phone');
										$contact_adr = get_option('contact_adr');
										$contact_mail = get_option('contact_mail');
										if ($contact_mail !== ''){?>
										<li class="icon solid fa-envelope"><a href="mailto:<?php echo $contact_mail?>"><?php echo $contact_mail ?></a></li>
										<?php };
										if ($contact_phone !== ''){?>
										<li class="icon solid fa-phone"><a href="tel:<?php echo $contact_phone?>"><?php echo $contact_phone ?></a></li>
										<?php };
										if ($contact_adr !== ''){?>
										<li class="icon solid fa-home"><?php echo $contact_adr ?></li>
										<?php };?>
									</ul>
								</section>

							<!-- Footer -->
							<? get_footer()?>
						</div>
					</div>

			</div>