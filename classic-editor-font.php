<?php
/**
 * Plugin Name: Classic Font for Block Editor
 * Description: Return old Sans-Serif editor font to new block editor
 * Version: 1.0.0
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
            body.editor-styles-wrapper,
            .editor-styles-wrapper p,
            .editor-styles-wrapper li,
            .editor-styles-wrapper blockquote,
            .editor-styles-wrapper h1,
            .editor-styles-wrapper h2,
            .editor-styles-wrapper h3,
            .editor-styles-wrapper h4,
            .editor-styles-wrapper h5,
            .editor-styles-wrapper h6,
            .editor-post-title__input {
                font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helveticca Neue", sans-serif !important;
            }
        ');
    }
});

?>
