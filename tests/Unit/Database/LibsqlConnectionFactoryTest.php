<?php

use Illuminate\Container\Container;
use Illuminate\Database\Connection;
use Libsql\Laravel\Database\LibsqlConnection;
use Libsql\Laravel\Database\LibsqlConnectionFactory;

beforeEach(function () {
    $this->container = new Container();
    $this->factory = new LibsqlConnectionFactory($this->container);
});

test('it creates libsql connection for libsql driver', function () {
    $config = [
        'driver' => 'libsql',
        'database' => ':memory:',
        'host' => 'localhost',
        'prefix' => '',
    ];

    $connection = $this->factory->make($config);

    expect($connection)->toBeInstanceOf(LibsqlConnection::class);
})->group('LibsqlConnectionFactoryTest', 'UnitTest');

test('it passes non-libsql drivers to parent factory', function () {
    // Configure a SQLite connection (non-libsql driver)
    config()->set('database.connections.sqlite_test', [
        'driver' => 'sqlite',
        'database' => ':memory:',
        'prefix' => '',
    ]);

    $config = [
        'driver' => 'sqlite',
        'database' => ':memory:',
        'prefix' => '',
        'name' => 'sqlite_test',
    ];

    $connection = $this->factory->make($config, 'sqlite_test');

    // Should return a standard Laravel SQLite connection, not LibsqlConnection
    expect($connection)->toBeInstanceOf(Connection::class)
        ->and($connection)->not->toBeInstanceOf(LibsqlConnection::class)
        ->and($connection->getDriverName())->toBe('sqlite');
})->group('LibsqlConnectionFactoryTest', 'UnitTest');
