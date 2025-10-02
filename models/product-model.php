<?php

class ProductModel {

    private function format_product_data($post_object) {
        $post_id = $post_object->ID;
        $slug = $post_object->post_name;
        $meta = get_post_meta($post_id);
        $images = get_attached_media('image', $post_id);
        $formatted_images = [];

        if ($images) {
            foreach ($images as $image) {
                $formatted_images[] = array(
                    'title' => $image->post_title,
                    'src'   => wp_get_attachment_url($image->ID),
                );
            }
        }

        return array(
            'id'          => $slug,
            'photos'      => $formatted_images,
            'name'        => $meta['name'][0] ?? '',
            'price'       => $meta['price'][0] ?? '',
            'description' => $meta['description'][0] ?? '',
            'sold'        => $meta['sold'][0] ?? '',
            'user_id'     => $meta['user_id'][0] ?? '',
        );
    }

    public function get_products($filters) {
        $meta_query = [];
        if (!empty($filters['user_id'])) {
            $meta_query[] = [
                'key'   => 'user_id',
                'value' => $filters['user_id'],
            ];
        }
        $meta_query[] = [
            'key'   => 'sold',
            'value' => 'false',
        ];

        $query_args = array(
            'post_type'      => 'produto',
            'posts_per_page' => $filters['limit'] ?: 9,
            'paged'          => $filters['page'] ?: 0,
            's'              => $filters['q'] ?: '',
            'meta_query'     => $meta_query,
        );

        $loop = new WP_Query($query_args);
        $posts = $loop->posts;
        $total = $loop->found_posts;

        $products = [];
        foreach ($posts as $post) {
            $products[] = $this->format_product_data($post);
        }

        return ['data' => $products, 'total' => $total];
    }

    public function get_product_by_slug($slug) {
        $post = get_page_by_path($slug, OBJECT, 'produto');
        if (!$post) {
            return new WP_Error('not_found', 'Product not found.', array('status' => 404));
        }
        return $this->format_product_data($post);
    }

    public function create_product($data, $files, $author_id) {
        $user = get_user_by('id', $author_id);

        $post_data = array(
            'post_author' => $author_id,
            'post_type'   => 'produto',
            'post_title'  => $data['name'],
            'post_status' => 'publish',
            'meta_input'  => array(
                'name'        => $data['name'],
                'price'       => $data['price'],
                'description' => $data['description'],
                'user_id'     => $user->user_login,
                'sold'        => 'false',
            ),
        );

        $product_id = wp_insert_post($post_data);
        if ($product_id === 0 || is_wp_error($product_id)) {
            return new WP_Error('create_error', 'Error creating product.', array('status' => 500));
        }

        if ($files) {
            require_once(ABSPATH . 'wp-admin/includes/image.php');
            require_once(ABSPATH . 'wp-admin/includes/file.php');
            require_once(ABSPATH . 'wp-admin/includes/media.php');

            foreach ($files as $file_key => $file_info) {
                media_handle_upload($file_key, $product_id);
            }
        }

        $post_object = get_post($product_id);
        return $this->format_product_data($post_object);
    }

    public function delete_product($slug, $user_id) {
        $post = get_page_by_path($slug, OBJECT, 'produto');
        if (!$post) {
            return new WP_Error('not_found', 'Product not found.', array('status' => 404));
        }

        $product_id = $post->ID;
        $author_id = (int)$post->post_author;
        $current_user_id = (int)$user_id;

        if ($current_user_id !== $author_id) {
            return new WP_Error('permission_denied', 'User does not have permission.', array('status' => 401));
        }

        $images = get_attached_media('image', $product_id);
        if ($images) {
            foreach ($images as $image) {
                wp_delete_attachment($image->ID, true);
            }
        }

        return wp_delete_post($product_id, true);
    }
}
