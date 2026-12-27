<?php
/**
 * Plugin Name: Classic Font for Block Editor
 * Description: Return old Sans-Serif editor font to new block editor
 * Version: 1.1
 * Author: N3oBlog
 * License: GPLv2 or later
 */

if( !defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'enqueue_block_assets' , function () {
    if(is_admin ()) {
        wp_register_style( 'classic-block-editor-font' , false, array(), '1.0.0');
        wp_enqueue_style( 'classic-block-editor-font' );
        wp_add_inline_style( 'classic-block-editor-font' ,'
			body.editor-styles-wrapper {
				font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif !important;
				font-size: 16px !important;
				line-height: 1.75 !important;
				color: #1e1e1e !important;
			},
            .editor-styles-wrapper p,
            .editor-styles-wrapper li,
			.editor-styles-wrapper blockquote {
				font-family: inherit !important;
				font-size: 16px !important;
				line-height: 1.75 !important;
			},
            .editor-styles-wrapper h1,
            .editor-styles-wrapper h2,
            .editor-styles-wrapper h3,
            .editor-styles-wrapper h4,
            .editor-styles-wrapper h5,
            .editor-styles-wrapper h6,
			.editor-post-title__input {
				font-family: inherit !important;
				line-height: 1.35 !important;
			}
        ');
    }
});

?>
