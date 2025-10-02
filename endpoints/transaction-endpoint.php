<?php

class TransactionEndpoint {
    private $transaction_model;

    public function __construct() {
        $this->transaction_model = new TransactionModel();
        add_action('rest_api_init', array($this, 'register_routes'));
    }

    public function register_routes() {
        register_rest_route('api', '/transaction', array(
            array(
                'methods'             => WP_REST_Server::CREATABLE,
                'callback'            => array($this, 'handle_create_transaction'),
                'permission_callback' => array($this, 'check_permissions'),
            ),
            array(
                'methods'             => WP_REST_Server::READABLE,
                'callback'            => array($this, 'handle_get_transactions'),
                'permission_callback' => array($this, 'check_permissions'),
            ),
        ));
    }

    public function check_permissions() {
        return is_user_logged_in();
    }

    public function handle_get_transactions($request) {
        $user_id = get_current_user_id();
        $type = $request['type'] ?: 'buyer_id';
        if ($type !== 'buyer_id' && $type !== 'seller_id') {
            $type = 'buyer_id';
        }

        $response = $this->transaction_model->get_transactions($user_id, $type);
        return rest_ensure_response($response);
    }

    public function handle_create_transaction($request) {
    $buyer_id = get_current_user_id();
    $data = [
        'product'   => $request['product'],
        'buyer_id'  => $request['buyer_id'],
        'seller_id' => $request['seller_id'],
        'address'   => $request['address'],
    ];

    $response = $this->transaction_model->create_transaction($data, $buyer_id);
        return rest_ensure_response($response);
    }
}

new TransactionEndpoint();
