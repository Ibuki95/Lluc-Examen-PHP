<?php

use Core\App;
use Core\Container;
use Core\FactoryPattern\DatabaseDAOFactory;
use Core\FactoryPattern\DatabaseDAOImpl;

$container = new Container();

$container->bind('Core\FactoryPattern\DatabaseDAOImpl', function () {
    $config = require base_path('config.php');

    return DatabaseDAOFactory::create('database', $config['database']);
});

App::setContainer($container);
