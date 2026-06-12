<?php


function theme_features(){
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
}
add_action('after_setup_theme', 'theme_features');

function files_link() {
    wp_enqueue_script(
        'breakpoints.min.js',
        get_template_directory_uri() . '/js/breakpoints.min.js',
        array('jquery'),
        '1.0',
        true
    );
    wp_enqueue_script(
        'browser.min.js',
        get_template_directory_uri() . '/js/browser.min.js',
        array('jquery'),
        '1.0',
        true
    );
    wp_enqueue_script(
        'jquery.min.js',
        get_template_directory_uri() . '/js/jquery.min.js',
        array('jquery'),
        '1.0',
        true
    );
    wp_enqueue_script(
        'main.js',
        get_template_directory_uri() . '/js/main.js',
        array('jquery'),
        '1.0',
        true
    );
    wp_enqueue_script(
        'uti;.js',
        get_template_directory_uri() . '/js/util.js',
        array('jquery'),
        '1.0',
        true
    );
    //adds the css
    wp_enqueue_style('theme-style', get_stylesheet_uri());

}
add_action('wp_enqueue_scripts', 'files_link');




########################################################
# Customizer Settings
########################################################
function Ari_customize_register( $wp_customize ) {
  //All sections, settings, and controls will be added here
$colors = array();
$colors[] = array(
  'slug'=>'accent_color',
  'default' => '#f56a6a',
  'label' => __('Accent Color:', 'Theme')
);

  // SECTION COLOR SETTINGS
$wp_customize->add_section('editorial_layout_settings', array(
        'title'    => __('Layout Settings', 'themename'),
        'description' => '',
        'priority' => 120,
));
  //SETTINGS
foreach( $colors as $color ) {

  $wp_customize->add_setting($color['slug'], array(
      'default' => $color['default'],
      'type' => 'option',
      'capability' => 'edit_theme_options',
    )
  );

};
$wp_customize->add_setting('has_sidebar', array(
  'type'       => 'option',
'capability' => 'edit_theme_options',
));
  //CONTROLS
foreach( $colors as $color ) {
  $wp_customize->add_control(
    new WP_Customize_Color_Control(
      $wp_customize,
      $color['slug'],
      array('label' => $color['label'],
      'section' => 'editorial_layout_settings',
      'settings' => $color['slug'])
    )
  );
};
$wp_customize->add_control('has_sidebar', array(
'label'    => __('Sidebar mode:'),
'section'  => 'editorial_layout_settings',
        'type'    => 'select',
        'choices'    => array(
        'disabled' => 'Disabled',
        'fixed' => 'Fixed',
        'toggle' => 'Toggled',
        ),
'settings' => 'has_sidebar',
));
  // SECTION IMAGE SETTINGS
  $wp_customize->add_section('editorial_image_settings', array(
        'title'    => __('Image Settings', 'themename'),
        'description' => '',
        'priority' => 120,
));
  // SETTINGS
  $wp_customize->add_setting('editorial_theme_options[image_upload_test]', array(
        'default'           => 'image.jpg',
        'capability'        => 'edit_theme_options',
        'type'           => 'option',
    )
);
  // CONTROLS
$wp_customize->add_control( new WP_Customize_Image_Control($wp_customize, 'image_upload_test', array(
        'label'    => __('Banner Image', 'Editorial'),
        'section'  => 'editorial_image_settings',
        'settings' => 'editorial_theme_options[image_upload_test]',
))
);
};
add_action( 'customize_register', 'Ari_customize_register' );

########################################################
# Admin panel settings.
########################################################

function theme_add_admin_panel() {
    add_menu_page(
        'Theme Settings',     // Page title
        'Theme Settings',         // Menu title
        'manage_options',        // Capability
        'theme-admin',         // Menu slug
        'theme_admin_options',// Callback
        'dashicons-edit-large', // Icon
        60                       // Position
    );
}
add_action('admin_menu', 'theme_add_admin_panel');


function admin_settings_register(){
  //SETTINGS SECTIONS
	add_settings_section(
		'links_settings', // section ID
		'Links Settings:', // title (optional)
		'link_section_callback', // callback function to display the section (optional)
		'theme_admin'
	);
	add_settings_section(
		'contact_settings', // section ID
		'Contact Settings:', // title (optional)
		'', // callback function to display the section (optional)
		'theme_admin'
	);

  //SETTINGS REGISTRATION

  register_setting('links_settings', 'link_twitter');
  register_setting('links_settings', 'link_fb');
  register_setting('links_settings', 'link_snap');
  register_setting('links_settings', 'link_insta');
  register_setting('links_settings', 'link_med');
  register_setting('contact_settings', 'contact_phone');
  register_setting('contact_settings', 'contact_adr');
  register_setting('contact_settings', 'contact_mail');
  //SETTINGS FIELDS

  add_settings_field(
        'link_twitter',
        'Twitter Link',
        'link_twitter_callback', // The callback function
        'theme_admin',
        'links_settings'
    );
  add_settings_field(
        'link_fb',
        'Facebook Link',
        'link_fb_callback', // The callback function
        'theme_admin',
        'links_settings'
    );
  add_settings_field(
        'link_snap',
        'Snapchat Link',
        'link_snap_callback', // The callback function
        'theme_admin',
        'links_settings'
    );
  add_settings_field(
        'link_insta',
        'Instagram Link',
        'link_insta_callback', // The callback function
        'theme_admin',
        'links_settings'
    );
  add_settings_field(
        'link_med',
        'Medium Link',
        'link_med_callback', // The callback function
        'theme_admin',
        'links_settings'
    );
  add_settings_field(
        'contact_phone',
        'Phone Number:',
        'contact_phone_callback', // The callback function
        'theme_admin',
        'contact_settings'
    );
  add_settings_field(
        'contact_adr',
        'Adress:',
        'contact_adr_callback', // The callback function
        'theme_admin',
        'contact_settings'
    );
  add_settings_field(
        'contact_mail',
        'Mail:',
        'contact_mail_callback', // The callback function
        'theme_admin',
        'contact_settings'
    );
}
add_action('admin_init', 'admin_settings_register');

function link_section_callback() {
    echo '<p>Leave blank to disable</p>';
}
// CALLBACK FUNCTIONS FOR EACH SETTING (lazy)
function link_twitter_callback(){
      $link = get_option('link_twitter', '');
    echo '<input type="text" name="link_twitter" value="' . esc_attr($link) . '" />';
}
function link_fb_callback(){
      $link = get_option('link_fb', '');
    echo '<input type="text" name="link_fb" value="' . esc_attr($link) . '" />';
}
function link_snap_callback(){
      $link = get_option('link_snap', '');
    echo '<input type="text" name="link_snap" value="' . esc_attr($link) . '" />';
}
function link_insta_callback(){
      $link = get_option('link_inst', '');
    echo '<input type="text" name="link_insta" value="' . esc_attr($link) . '" />';
}
function link_med_callback(){
      $link = get_option('link_med', '');
    echo '<input type="text" name="link_med" value="' . esc_attr($link) . '" />';
}
function contact_phone_callback(){
      $link = get_option('contact_phone', '');
    echo '<input type="text" name="contact_phone" value="' . esc_attr($link) . '" />';
}
function contact_adr_callback(){
      $link = get_option('contact_adr', '');
    echo '<input type="text" name="contact_adr" value="' . esc_attr($link) . '" />';
}
function contact_mail_callback(){
      $link = get_option('contact_mail', '');
    echo '<input type="text" name="contact_mail" value="' . esc_attr($link) . '" />';
}

function theme_admin_options(){
echo 'What is up?';

	?>
			<h1><?php echo get_admin_page_title() ?></h1>
			<form method="post" action="options.php">
				<?php
        settings_fields('links_settings');
        settings_fields('contact_settings');
					do_settings_sections('theme_admin'); // just a page slug
					submit_button(); // "Save Changes" button
				?>
			</form>
	<?php

}

// Adds the css classes to singular post pages
// 

function wpdocs_replace_content( $text_content ) {
	if ( is_singular() ) {
		$text = array(
			'<h2' => '<hr class="major"><h2',
			'<img' => '<img class="image main"',
		);

		$text_content = str_ireplace( array_keys( $text ), $text, $text_content );
	}

	return $text_content;
}
add_filter( 'the_content', 'wpdocs_replace_content' );