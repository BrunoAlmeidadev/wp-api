<?php

class TransactionModel {

    public function get_transaction($post_id) {
        $post = get_post($post_id);
        if (!$post || $post->post_type !== 'transacao') {
            return new WP_Error('not_found', 'Transaction not found.', array('status' => 404));
        }

        $meta = get_post_meta($post_id);

        return array(
            'id'          => $post->ID,
            'buyer_id'    => $meta['buyer_id'][0] ?? '',
            'seller_id'   => $meta['seller_id'][0] ?? '',
            'address'     => json_decode($meta['address'][0] ?? ''),
            'product'     => json_decode($meta['product'][0] ?? ''),
            'date'        => $post->post_date,
        );
    }

    public function get_transactions($user_id, $type) {
        $user_login = get_userdata($user_id)->user_login;

        $query_args = array(
            'post_type'      => 'transacao',
            'orderby'        => 'date',
            'posts_per_page' => -1,
            'meta_query'     => array(
                array(
                    'key'   => $type,
                    'value' => $user_login,
                ),
            ),
        );

        $loop = new WP_Query($query_args);
        $posts = $loop->posts;

        $transactions = [];
        foreach ($posts as $post) {
            $transactions[] = $this->get_transaction($post->ID);
        }

        return $transactions;
    }

    public function create_transaction($data, $buyer_id) {
        $product_post = get_page_by_path($data['product']['id'], OBJECT, 'produto');
        if (!$product_post) {
            return new WP_Error('product_not_found', 'Product not found.', array('status' => 404));
        }

        $product_id = $product_post->ID;
        $is_sold = get_post_meta($product_id, 'sold', true);
        if ($is_sold === 'true') {
            return new WP_Error('product_sold', 'This product has already been sold.', array('status' => 403));
        }

        update_post_meta($product_id, 'sold', 'true');

        $post_data = array(
            'post_author' => $buyer_id,
            'post_type'   => 'transacao',
            'post_title'  => $data['buyer_id'] . ' - ' . $data['product']['name'],
            'post_status' => 'publish',
            'meta_input'  => array(
                'buyer_id'  => $data['buyer_id'],
                'seller_id' => $data['seller_id'],
                'address'   => json_encode($data['address'], JSON_UNESCAPED_UNICODE),
                'product'   => json_encode($data['product'], JSON_UNESCAPED_UNICODE),
            ),
        );

        $transaction_id = wp_insert_post($post_data);
        if ($transaction_id === 0 || is_wp_error($transaction_id)) {
            update_post_meta($product_id, 'sold', 'false');
            return new WP_Error('create_error', 'Error creating transaction.', array('status' => 500));
        }

        return $this->get_transaction($transaction_id);
    }
}
