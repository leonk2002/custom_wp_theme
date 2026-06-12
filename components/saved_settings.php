<?php
$categories = get_categories( [
	'taxonomy'     => 'category',
] );
$options = get_option('editorial_theme_options');
$accent_color = get_option('accent_color');
$main_image = $options['image_upload_test'];
$top_left_image = $options['image_banner_top_left'];
$phone_num = $options['phone_num'];
$has_sidebar = get_option('has_sidebar');
# Splits the hex values to be used as rgb values for the faded version in some buttons
# Keeps the original look while still allowing for customizing the accent color.
$accent_color_sanitized = str_replace('#','', $accent_color);
$split_hex_color = str_split( $accent_color_sanitized, strlen($accent_color_sanitized)/3 );
$rgb1 = strval(hexdec( $split_hex_color[0] ));
$rgb2 = strval(hexdec( $split_hex_color[1] ));
$rgb3 = strval(hexdec( $split_hex_color[2] ));
$accent_color_rgba = $rgb1 . ',' . $rgb2 . ',' . $rgb3;
?>

<script>
var $toggle = "<?php echo $has_sidebar?>";
</script>