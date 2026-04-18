<?php

// Adds theme support for post formats.
if ( ! function_exists( 'saas_test_post_format_setup' ) ) :
	/**
	 * Adds theme support for post formats.
	 *
	 * @since SaaS Test 1.0
	 *
	 * @return void
	 */
	function saas_test_post_format_setup() {
		add_theme_support( 'post-formats', array( 'aside', 'audio', 'chat', 'gallery', 'image', 'link', 'quote', 'status', 'video' ) );
	}
endif;
add_action( 'after_setup_theme', 'saas_test_post_format_setup' );

/*
 * To fix cross browser issues
 */
add_action('rest_api_init', function () {
    remove_filter('rest_pre_serve_request', 'rest_send_cors_headers');
    add_filter('rest_pre_serve_request', function ($value) {
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Credentials: true');
        header('Access-Control-Allow-Headers: Authorization, Content-Type');

        return $value;
    });
}); 

/*
 * Convert Image ID to URL
 */
add_action('rest_api_init', function () {
    register_rest_field('page', 'acf', [
        'get_callback' => function ($object) {
            $fields = get_fields($object['id']);

            // Convert image IDs to URLs
            if (isset($fields['banner_image'])) {
                $fields['banner_image'] = wp_get_attachment_url($fields['banner_image']);
            }

            return $fields;
        }
    ]);
});
?>