<?php

$router->get('/', 'index.php');
$router->get('/about', 'about.php');
$router->get('/contact', 'contact.php');

$router->get('/notes', 'Http\controllers\notes\NotesController.php', 'index')->only('auth');
$router->get('/note', 'Http\controllers\notes\NotesController.php', 'show')->only('auth');
$router->delete('/note', 'Http\controllers\notes\NotesController.php', 'destroy')->only('auth');

$router->get('/note/edit', 'Http\controllers\notes\NotesController.php', 'edit')->only('auth');
$router->patch('/note', 'Http\controllers\notes\NotesController.php', 'update')->only('auth');

$router->get('/notes/create', 'Http\controllers\notes\NotesController.php', 'create')->only('auth');
$router->post('/notes', 'Http\controllers\notes\NotesController.php', 'store')->only('auth');

$router->get('/register', 'registration/create.php')->only('guest');
$router->post('/register', 'registration/store.php')->only('guest');

$router->get('/login', 'session/create.php')->only('guest');
$router->post('/session', 'session/store.php')->only('guest');
$router->delete('/session', 'session/destroy.php')->only('auth');