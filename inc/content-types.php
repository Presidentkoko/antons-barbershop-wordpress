<?php
/** Editable services and projects. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function anton_register_content_types() {
	register_post_type(
		'anton_service',
		array(
			'labels' => array(
				'name'          => __( 'Services', 'anton-barbershop' ),
				'singular_name' => __( 'Service', 'anton-barbershop' ),
				'add_new_item'  => __( 'Add service', 'anton-barbershop' ),
				'edit_item'     => __( 'Edit service', 'anton-barbershop' ),
			),
			'public'       => true,
			'show_in_rest' => true,
			'menu_icon'    => 'dashicons-scissors',
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
			'has_archive'  => false,
			'rewrite'      => array( 'slug' => 'service' ),
		)
	);

	register_post_type(
		'anton_project',
		array(
			'labels' => array(
				'name'          => __( 'Projects', 'anton-barbershop' ),
				'singular_name' => __( 'Project', 'anton-barbershop' ),
				'add_new_item'  => __( 'Add project', 'anton-barbershop' ),
				'edit_item'     => __( 'Edit project', 'anton-barbershop' ),
			),
			'public'       => true,
			'show_in_rest' => true,
			'menu_icon'    => 'dashicons-format-gallery',
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
			'has_archive'  => false,
			'rewrite'      => array( 'slug' => 'project' ),
		)
	);
}
add_action( 'init', 'anton_register_content_types' );

function anton_add_meta_boxes() {
	add_meta_box( 'anton_service_details', __( 'Service details', 'anton-barbershop' ), 'anton_service_meta_box', 'anton_service', 'side' );
	add_meta_box( 'anton_project_details', __( 'Project details', 'anton-barbershop' ), 'anton_project_meta_box', 'anton_project', 'side' );
}
add_action( 'add_meta_boxes', 'anton_add_meta_boxes' );

function anton_service_meta_box( $post ) {
	wp_nonce_field( 'anton_save_meta', 'anton_meta_nonce' );
	$price = get_post_meta( $post->ID, '_anton_price', true );
	$note  = get_post_meta( $post->ID, '_anton_service_note', true );
	?>
	<p><label for="anton_price"><?php esc_html_e( 'Price label', 'anton-barbershop' ); ?></label></p>
	<input class="widefat" id="anton_price" name="anton_price" value="<?php echo esc_attr( $price ); ?>" placeholder="<?php esc_attr_e( 'e.g. ₱150', 'anton-barbershop' ); ?>">
	<p><label for="anton_service_note"><?php esc_html_e( 'Short note', 'anton-barbershop' ); ?></label></p>
	<input class="widefat" id="anton_service_note" name="anton_service_note" value="<?php echo esc_attr( $note ); ?>" placeholder="<?php esc_attr_e( 'e.g. Walk-ins welcome', 'anton-barbershop' ); ?>">
	<?php
}

function anton_project_meta_box( $post ) {
	wp_nonce_field( 'anton_save_meta', 'anton_meta_nonce' );
	$style = get_post_meta( $post->ID, '_anton_project_style', true );
	?>
	<p><label for="anton_project_style"><?php esc_html_e( 'Style label', 'anton-barbershop' ); ?></label></p>
	<input class="widefat" id="anton_project_style" name="anton_project_style" value="<?php echo esc_attr( $style ); ?>" placeholder="<?php esc_attr_e( 'e.g. Fresh cut', 'anton-barbershop' ); ?>">
	<p class="description"><?php esc_html_e( 'Use the featured image as the gallery image.', 'anton-barbershop' ); ?></p>
	<?php
}

function anton_save_post_meta( $post_id ) {
	if ( ! isset( $_POST['anton_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['anton_meta_nonce'] ) ), 'anton_save_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$fields = array(
		'anton_price'         => '_anton_price',
		'anton_service_note'  => '_anton_service_note',
		'anton_project_style' => '_anton_project_style',
	);
	foreach ( $fields as $field => $meta_key ) {
		if ( isset( $_POST[ $field ] ) ) {
			update_post_meta( $post_id, $meta_key, sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) );
		}
	}
}
add_action( 'save_post_anton_service', 'anton_save_post_meta' );
add_action( 'save_post_anton_project', 'anton_save_post_meta' );
