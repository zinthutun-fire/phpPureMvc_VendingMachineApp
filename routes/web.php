<?php
// Define application routes. Keys are URL paths (relative to public/), values are

return [
    // Method-prefixed routes (optional). Keys may include a method like 'GET' or 'POST'.
    'GET /' => 'ProductsController@index',

    // Auth
    'GET /admin/login' => 'AuthController@login',
    'POST /admin/login' => 'AuthController@login',

    // Frontend user login
    'GET /user/login' => 'AuthController@userLogin',
    'POST /user/login' => 'AuthController@userLogin',
    'GET /user/register' => 'AuthController@userRegister',
    'POST /user/register' => 'AuthController@userRegister',
    'GET /logout' => 'AuthController@logout',

    // Orders
    'GET /orders' => 'OrdersController@index',
    'GET /orders/create' => 'OrdersController@create',
    'POST /orders' => 'OrdersController@create',
    'POST /orders/create' => 'OrdersController@create',
    'GET /orders/accept' => 'OrdersController@accept',

    // Admin panel

    //Orders
    'GET /admin/orders' => 'AdminOrdersController@index',
    'GET /admin/orders/show' => 'AdminOrdersController@show',
    //Products
    'GET /admin' => 'AdminProductController@index',
    'GET /admin/product/create' => 'AdminProductController@create',
    'POST /admin/product/create' => 'AdminProductController@create',
    'GET /admin/product/edit' => 'AdminProductController@edit',
    'POST /admin/product/edit' => 'AdminProductController@edit',
    'GET /admin/product/delete' => 'AdminProductController@delete',
    //Customers
    'GET /admin/customers' => 'AdminCustomersController@index',
    //Machines
    'GET /admin/machines' => 'AdminMachinesController@index',
    'GET /admin/machines/create' => 'AdminMachinesController@create',
    'POST /admin/machines/create' => 'AdminMachinesController@create',
    'GET /admin/machines/edit' => 'AdminMachinesController@edit',
    'POST /admin/machines/edit' => 'AdminMachinesController@edit',
    'GET /admin/machines/delete' => 'AdminMachinesController@delete',
    //Categories
    'GET /admin/categories' => 'AdminCategoriesController@index',
    'GET /admin/categories/create' => 'AdminCategoriesController@create',
    'POST /admin/categories/create' => 'AdminCategoriesController@create',
    'GET /admin/categories/edit' => 'AdminCategoriesController@edit',
    'POST /admin/categories/edit' => 'AdminCategoriesController@edit',
    'GET /admin/categories/delete' => 'AdminCategoriesController@delete',

    // Product update history
    'GET /admin/products/history' => 'AdminProductHistoryController@index',

    // Backend users (role_id = 1)
    'GET /admin/users' => 'AdminUsersController@index',
    'GET /admin/users/create' => 'AdminUsersController@create',
    'POST /admin/users/create' => 'AdminUsersController@create',
    'GET /admin/users/edit' => 'AdminUsersController@edit',
    'POST /admin/users/edit' => 'AdminUsersController@edit',
    'GET /admin/users/delete' => 'AdminUsersController@delete',

    // Product detail and cart
    'GET /products/show' => 'ProductsController@show',
    'POST /cart/add' => 'CartController@add',
    'POST /cart/remove' => 'CartController@remove',
    'GET /cart/checkout' => 'CartController@checkout',
    'POST /cart/checkout' => 'CartController@checkout',
    'GET /cart/confirmation' => 'CartController@confirmation',
    'POST /cart/update-qty' => 'CartController@updateQty',
    'GET /cart' => 'CartController@index',
    // 'GET /admin/logout' => 'AdminController@logout',

    // API endpoints
    'GET /api/products' => 'ApiController@products',
    'GET /api/products/filter' => 'ApiController@productsFilter',
    'GET /api/categories' => 'ApiController@categories',
    'POST /api/order' => 'ApiController@order',
    'POST /api/login' => 'ApiAuthController@login',
    'POST /api/register' => 'ApiAuthController@register',
];
