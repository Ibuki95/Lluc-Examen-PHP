<?php

namespace Core\FactoryPattern;

class DatabaseDAOFactory
{
    public static function create($type, $config, $username = 'admin', $password = 'secret') {
        switch ($type) {
            case 'database':
                return new DatabaseDAOImpl($config, $username, $password);
        }
    }
}