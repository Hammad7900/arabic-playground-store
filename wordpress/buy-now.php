<?php
/** Plugin Name: Simple product checkout shortcut */
defined('ABSPATH') || exit;
add_action('woocommerce_after_add_to_cart_button',function(){
 global $product;
 if(!is_product()||!$product||!$product->is_type('simple')||$product->get_id()!=get_queried_object_id())return;
 printf('<button class="az-buy" type="submit" name="add-to-cart" value="%d" formaction="%s">الشراء الآن ←</button>',$product->get_id(),esc_url(add_query_arg('az_now','1',$product->get_permalink())));
 echo '<small class="az-note">الشراء الآن ينقلك إلى إتمام الطلب مع جميع منتجات السلة.</small>';
});
add_filter('woocommerce_add_to_cart_redirect',function($url,$p=null){
 if(isset($_GET['az_now'],$_POST['add-to-cart'])&&$_GET['az_now']==='1'&&$p instanceof WC_Product&&$p->get_id()===absint($_POST['add-to-cart']))return wc_get_checkout_url();
 return $url;
},99,2);
