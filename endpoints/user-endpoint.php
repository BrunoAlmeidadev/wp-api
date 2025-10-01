<?php

class UserEndpoint {
    private $user_model;

    public function __construct() {
        $this->user_model = new UserModel();
        add_action('rest_api_init', array($this, 'register_routes'));
    }

    public function register_routes() {
        register_rest_route('api', '/user', array(
            array(
                'methods' => WP_REST_Server::CREATABLE,
                'callback' => array($this, 'handle_create_user'),
            ),
            array(
                'methods' => WP_REST_Server::READABLE,
                'callback' => array($this, 'handle_get_user'),
                'permission_callback' => array($this, 'check_permissions'),
            ),
            array(
                'methods' => WP_REST_Server::EDITABLE,
                'callback' => array($this, 'handle_update_user'),
                'permission_callback' => array($this, 'check_permissions'),
            ),
        ));
    }

    public function check_permissions() {
        return is_user_logged_in();
    }

    public function handle_create_user($request) {
        $data = array(
            'email'        => sanitize_email($request['email']),
            'password'     => sanitize_text_field($request['password']),
            'name'         => sanitize_text_field($request['name']),
            'street'       => sanitize_text_field($request['street']),
            'zipcode'      => sanitize_text_field($request['zipcode']),
            'number'       => sanitize_text_field($request['number']),
            'neighborhood' => sanitize_text_field($request['neighborhood']),
            'city'         => sanitize_text_field($request['city']),
            'state'        => sanitize_text_field($request['state']),
        );
        $response = $this->user_model->create_user($data);
        return rest_ensure_response($response);
    }

    public function handle_get_user($request) {
        $user_id = get_current_user_id();
        $response = $this->user_model->get_user($user_id);
        return rest_ensure_response($response);
    }

    public function handle_update_user($request) {
        $user_id = get_current_user_id();
        $data = [];

        $possible_fields = ['email', 'password', 'name', 'street', 'zipcode', 'number', 'neighborhood', 'city', 'state'];

        foreach ($possible_fields as $field) {
            if (isset($request[$field])) {
                $data[$field] = sanitize_text_field($request[$field]);
            }
        }

        if (isset($data['email'])) {
            $data['email'] = sanitize_email($data['email']);
        }

        $response = $this->user_model->update_user($user_id, $data);
        return rest_ensure_response($response);
    }
}

new UserEndpoint();
