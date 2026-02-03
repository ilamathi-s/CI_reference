<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/','Image_controller::index');
$routes->post('gallery_dash','Image_controller::dash');
$routes->get('Store','Image_controller::storing');
$routes->post('image_store','Image_controller::index');
$routes->get('category/(:segment)','Image_controller::category/$1');