<?php
if (!class_exists('BPBCB_B_Chart')) {
    class BPBCB_B_Chart{
      function __construct(){
        add_action( 'init', [ $this, 'onInit' ] );
        add_action( 'enqueue_block_editor_assets', [$this, 'enqueueBlockEditorAssets'] );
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