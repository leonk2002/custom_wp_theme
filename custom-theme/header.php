<header id="header">
	<a href="<?php echo home_url(); ?>" class="logo"><strong><?php echo bloginfo('name'); ?></strong> by HTML5 UP</a>
	<ul class="icons">
		<?php 
		$link_twitter = get_option('link_twitter');
		$link_fb = get_option('link_fb');
		$link_snap = get_option('link_snap ');
		$link_insta = get_option('link_insta');
		$link_med = get_option('link_med');
		if ($link_twitter !== ''){?>
		<li><a href="<?php echo $link_twitter?>" class="icon brands fa-twitter"><span class="label">Twitter(X)</span></a></li>
		<?php };
		if ($link_fb !== ''){?>
		<li><a href="<?php $link_fb?>" class="icon brands fa-facebook-f"><span class="label">Facebook</span></a></li>
		<?php };
		if ($link_snap !== ''){?>
		<li><a href="<?php echo $link_snap?>" class="icon brands fa-snapchat-ghost"><span class="label">Snapchat</span></a></li>
		<?php };
		if ($link_insta !== ''){?>
		<li><a href="<?php echo $link_insta?>" class="icon brands fa-instagram"><span class="label">Instagram</span></a></li>
		<?php };
		if ($link_med !== ''){?>
		<li><a href="<?php echo $link_med?>" class="icon brands fa-medium-m"><span class="label">Medium</span></a></li>
		<?php };?>
	</ul>
</header>

                                