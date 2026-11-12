<?php
if (!defined('ABSPATH')) { exit; }
if (!class_exists('BPBCB_B_Chart')) {
    class BPBCB_B_Chart{
      function __construct(){
        add_action( 'init', [ $this, 'onInit' ] );
        add_action( 'enqueue_block_editor_assets', [$this, 'enqueueBlockEditorAssets'] );
        add_action( 'enqueue_block_assets', [ $this, 'pinBlockStyleVersions' ], 5 );
        }

        /**
         * Version the block's stylesheets against the build instead of block.json.
         *
         * WordPress versions block.json-registered styles with the static "version"
         * field, so index.css kept loading as ?ver=1.0.2 across rebuilds. index.js
         * meanwhile busts correctly from the content hash in index.asset.php, so the
         * editor could end up running new markup against a stale cached stylesheet.
         *
         * @return void
         */
        public function pinBlockStyleVersions(){
          $handles = [ 'bpbcb-b-chart-editor-style', 'bpbcb-b-chart-style' ];
          $styles  = wp_styles();

          foreach ( $handles as $handle ) {
            if ( isset( $styles->registered[ $handle ] ) ) {
              $styles->registered[ $handle ]->ver = BPBCB_VERSION;
            }
          }
        }
        public function enqueueBlockEditorAssets(){
          wp_add_inline_script( 'wp-data', sprintf(
              'const bpcbpricingurl = %s;',
              wp_json_encode( admin_url( 'edit.php?post_type=bpbcb_chart&page=block-dashboard#/pricing' ) )
          ), 'before' );
        }
      function onInit(){
        register_block_type( __DIR__ . '/build' );
      }

    }
    new BPBCB_B_Chart();
}
