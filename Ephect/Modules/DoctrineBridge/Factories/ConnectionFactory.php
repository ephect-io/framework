<?php

namespace Ephect\Modules\DoctrineBridge\Factories;

use Doctrine\ORM\Configuration;
use Doctrine\DBAL\Connection as DBALConnection;
use Ephect\Modules\DoctrineBridge\DBAL\Connection;
use Ephect\Modules\DoctrineBridge\ORM\MetadataConfig;

use function Ephect\Modules\DataAccess\Hooks\useConfig;

class ConnectionFactory
{
    public static function create(string $name): DBALConnection
    {
        $connectionConfig = useConfig($name);
        $config = MetadataConfig::create();
        return Connection::create($connectionConfig, $config);
    }
}
