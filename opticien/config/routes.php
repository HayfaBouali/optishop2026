<?php
// config/routes.php
// Définition de la table de correspondance des routes

$routes = [
    '/'                 => 'ProductController@index',
    '/product'          => 'ProductController@show',
    '/products'         => 'ProductController@filter',
    
    // Phase 3 : Routes du Panier
    '/cart'             => 'CartController@index',
    '/cart/add'         => 'CartController@add',
    '/cart/update'      => 'CartController@update',
    '/cart/remove'      => 'CartController@remove',
    '/cart/clear'       => 'CartController@clear',
    '/cart/data'        => 'CartController@getCartData',
    
    // Phase 3 : Routes du Processus de Commande & Paiement
    '/checkout'         => 'OrderController@checkout',
    '/checkout/process' => 'OrderController@process',
    '/payment/konnect'  => 'OrderController@simulateKonnect',
    '/payment/paymee'   => 'OrderController@simulatePaymee',
    '/payment/confirm'  => 'OrderController@confirmPayment',
    '/order/confirmation' => 'OrderController@confirmation',
    
    // Authentification & Profil
    '/profile'          => 'UserController@profile',
    '/login'            => 'UserController@login',
    '/register'         => 'UserController@register',
    '/logout'           => 'UserController@logout',
    
    // Administration
    '/admin'            => 'AdminController@dashboard',
    '/admin/products'   => 'AdminController@products',
    '/admin/products/save' => 'AdminController@saveProduct',
    '/admin/products/delete' => 'AdminController@deleteProduct',
    '/admin/orders'     => 'AdminController@orders',
    '/admin/orders/update-status' => 'AdminController@updateOrderStatus',
    '/admin/categories' => 'AdminController@categories',
    '/admin/categories/save' => 'AdminController@saveCategory',
    '/admin/categories/delete' => 'AdminController@deleteCategory',
    '/admin/promotions' => 'AdminController@promotions',
    '/admin/promotions/save' => 'AdminController@savePromotion',
    '/admin/promotions/delete' => 'AdminController@deletePromotion',
    '/admin/clients'    => 'AdminController@clients',
    '/product/review'   => 'ProductController@addReview',
];

