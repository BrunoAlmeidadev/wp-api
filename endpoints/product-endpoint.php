<?php

class ProductEndpoint {
    private $product_model;

    public function __construct() {
        $this->product_model = new ProductModel();
        add_action('rest_api_init', array($this, 'register_routes'));
    }

    public function register_routes() {
        register_rest_route('api', '/product', array(
            'methods'  => WP_REST_Server::CREATABLE,
            'callback' => array($this, 'handle_create_product'),
            'permission_callback' => array($this, 'check_permissions'),
        ));

        register_rest_route('api', '/product', array(
            'methods'  => WP_REST_Server::READABLE,
            'callback' => array($this, 'handle_get_products'),
        ));

        register_rest_route('api', '/product/(?P<slug>[-\w]+)', array(
            'methods'  => WP_REST_Server::READABLE,
            'callback' => array($this, 'handle_get_product'),
        ));

        register_rest_route('api', '/product/(?P<slug>[-\w]+)', array(
            'methods'  => WP_REST_Server::DELETABLE,
            'callback' => array($this, 'handle_delete_product'),
            'permission_callback' => array($this, 'check_permissions'),
        ));
    }

    public function check_permissions() {
        return is_user_logged_in();
    }

    public function handle_get_products($request) {
        $filters = [
            'q'       => sanitize_text_field($request['q']),
            'page'    => sanitize_text_field($request['_page']),
            'limit'   => sanitize_text_field($request['_limit']),
            'user_id' => sanitize_text_field($request['usuario_id']),
        ];

        $result = $this->product_model->get_products($filters);

        $response = rest_ensure_response($result['data']);
        $response->header('X-Total-Count', $result['total']);

        return $response;
    }

    public function handle_get_product($request) {
        $slug = $request['slug'];
        $response = $this->product_model->get_product_by_slug($slug);
        return rest_ensure_response($response);
    }

    public function handle_create_product($request) {
        $user_id = get_current_user_id();
        $files = $request->get_file_params();
        $data = [
            'name'        => sanitize_text_field($request['nome']),
            'price'       => sanitize_text_field($request['preco']),
            'description' => sanitize_text_field($request['descricao']),
        ];

        $response = $this->product_model->create_product($data, $files, $user_id);
        return rest_ensure_response($response);
    }

    public function handle_delete_product($request) {
        $slug = $request['slug'];
        $user_id = get_current_user_id();
        $response = $this->product_model->delete_product($slug, $user_id);
        return rest_ensure_response($response);
    }
}

new ProductEndpoint();
