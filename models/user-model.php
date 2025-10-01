<?php

class UserModel {

    public function create_user($data) {
        $user_exists = username_exists($data['email']);
        $email_exists = email_exists($data['email']);

        if ($user_exists || $email_exists) {
            return new WP_Error('email_exists', 'Email already registered.', array('status' => 403));
        }

        $user_id = wp_create_user($data['email'], $data['password'], $data['email']);

        if (is_wp_error($user_id)) {
            return $user_id;
        }

        $user_data = array(
            'ID'           => $user_id,
            'display_name' => $data['name'],
            'first_name'   => $data['name'],
            'role'         => 'subscriber',
        );
        wp_update_user($user_data);

        update_user_meta($user_id, 'zipcode', $data['zipcode']);
        update_user_meta($user_id, 'street', $data['street']);
        update_user_meta($user_id, 'number', $data['number']);
        update_user_meta($user_id, 'neighborhood', $data['neighborhood']);
        update_user_meta($user_id, 'city', $data['city']);
        update_user_meta($user_id, 'state', $data['state']);

        return $user_data;
    }

    public function get_user($user_id) {
        if ($user_id <= 0) {
            return new WP_Error('permission_denied', 'User not logged in.', array('status' => 401));
        }

        $user = get_user_by('id', $user_id);
        $user_meta = get_user_meta($user_id);

        $response = array(
            'id'           => $user->ID,
            'name'         => $user->display_name,
            'email'        => $user->user_email,
            'street'       => $user_meta['street'][0] ?? '',
            'zipcode'      => $user_meta['zipcode'][0] ?? '',
            'number'       => $user_meta['number'][0] ?? '',
            'neighborhood' => $user_meta['neighborhood'][0] ?? '',
            'city'         => $user_meta['city'][0] ?? '',
            'state'        => $user_meta['state'][0] ?? '',
        );

        return $response;
    }

    public function update_user($user_id, $data) {
        if (isset($data['email'])) {
            $email_exists = email_exists($data['email']);
            if ($email_exists && $email_exists !== $user_id) {
                return new WP_Error('email_exists', 'Email is already registered to another user.', array('status' => 403));
            }
        }

        $user_data = ['ID' => $user_id];

        if (isset($data['email'])) $user_data['user_email'] = $data['email'];
        if (isset($data['name'])) {
            $user_data['display_name'] = $data['name'];
            $user_data['first_name'] = $data['name'];
        }
        if (!empty($data['password'])) $user_data['user_pass'] = $data['password'];

        if (count($user_data) > 1) {
            wp_update_user($user_data);
        }

        $possible_meta = ['zipcode', 'street', 'number', 'neighborhood', 'city', 'state'];
        foreach ($possible_meta as $meta_key) {
            if (isset($data[$meta_key])) {
                update_user_meta($user_id, $meta_key, $data[$meta_key]);
            }
        }

        return $this->get_user($user_id);
    }
}
