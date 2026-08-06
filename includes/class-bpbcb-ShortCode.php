<?php
if (!class_exists('BPBCB_ShortCode')) {
  class BPBCB_ShortCode{
    public function __construct(){
      add_shortcode('bpbcb_chart', [$this, 'bpbcb_shortcode']);
      add_action('admin_enqueue_scripts', [$this, 'bpbcb_adminEnqueueScripts']);
    }
    public function bpbcb_shortcode($atts) {
      if (isset($atts['id'])) {
          $atts = shortcode_atts([ 'id' => 0 ], $atts, 'bpbcb_chart');
          $post_id = absint($atts['id']);
          $post = $post_id ? get_post($post_id) : null;

          if ($post && 'bpbcb_chart' === $post->post_type && 'publish' === $post->post_status) {
              $blocks = parse_blocks($post->post_content);
              foreach ($blocks as $block) {
                  if ($block['blockName'] === 'bpbcb/b-chart') {
                    return render_block($block);
                  }
              }
          } else {
              return 'Post not found or invalid post type.';
          }
      }
    }
    public function bpbcb_adminEnqueueScripts( $hook ){
      // global $pagenow;
      if( 'edit.php' === $hook || 'post.php' === $hook ){
        wp_enqueue_style( 'bpbcb-admin-post', BPBCB_DIR_URL . 'build/admin-post.css', [], BPBCB_VERSION );
        wp_enqueue_script( 'bpbcb-admin-post', BPBCB_DIR_URL . 'build/admin-post.js', [], BPBCB_VERSION, true );
        wp_set_script_translations( 'bpbcb-admin-post', 'b-chart', BPBCB_DIR_PATH . 'languages' );
      }
	  }
  }
  new BPBCB_ShortCode();
}