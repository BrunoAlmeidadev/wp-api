<?php

$template_directory = get_template_directory();

require_once($template_directory . '/custom-post-type/product.php');
require_once($template_directory . '/custom-post-type/transaction.php');

require_once($template_directory . '/models/user-model.php');
require_once($template_directory . '/models/product-model.php');
require_once($template_directory . '/models/transaction-model.php');

require_once($template_directory . '/endpoints/user-endpoint.php');
require_once($template_directory . '/endpoints/product-endpoint.php');
require_once($template_directory . '/endpoints/transaction-endpoint.php');


function expire_token() {
    return time() + 1800;
}
add_action( 'jwt_auth_expire', 'expire_token' );
