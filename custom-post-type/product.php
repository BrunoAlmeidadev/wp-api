<?php

class ProductPostType {

    public function __construct() {
        add_action('init', array($this, 'register_cpt_product'));
    }

    public function register_cpt_product() {
        register_post_type('produto', array(
            'label' => 'Produto',
            'description' => 'Produto',
            'public' => true,
            'show_ui' => true,
            'capability_type' => 'post',
            'rewrite' => array('slug' => 'produto', 'with_front' => true),
            'query_var' => true,
            'supports' => array('custom-fields', 'author', 'title'),
            'publicly_queryable' => true
        ));
    }
}

new ProductPostType();
