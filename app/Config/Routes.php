<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Crawler::index');

$routes->post('crawler/start', 'Crawler::start');

$routes->get('crawler/analyze', 'Crawler::analyze');