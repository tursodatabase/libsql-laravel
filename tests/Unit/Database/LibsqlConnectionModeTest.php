<?php

use Libsql\Laravel\Database\LibsqlDatabase;

test('it detects memory mode for :memory: database', function () {
    $config = [
        'database' => ':memory:',
        'url' => '',
        'password' => '',
    ];

    $db = new LibsqlDatabase($config);

    expect($db->getConnectionMode())->toBe('memory');
})->group('LibsqlConnectionModeTest', 'UnitTest');

test('it detects memory mode when both database and url are empty', function () {
    $config = [
        'database' => '',
        'url' => '',
        'password' => '',
    ];

    $db = new LibsqlDatabase($config);

    expect($db->getConnectionMode())->toBe('memory');
})->group('LibsqlConnectionModeTest', 'UnitTest');

test('it detects local mode for local file database without url', function () {
    $dbPath = test_database_path('local_test.db');
    
    $config = [
        'database' => $dbPath,
        'url' => '',
        'password' => '',
    ];

    $db = new LibsqlDatabase($config);

    expect($db->getConnectionMode())->toBe('local');
    
    // Cleanup
    if (file_exists($dbPath)) {
        unlink($dbPath);
    }
})->group('LibsqlConnectionModeTest', 'UnitTest');



test('it correctly handles local database with empty url instead of treating it as memory', function () {
    // This tests the fix for the bug where local databases were incorrectly detected as memory mode
    $dbPath = test_database_path('bugfix_test.db');
    
    $config = [
        'database' => $dbPath,
        'url' => '',  // Empty URL should not force memory mode
        'password' => '',
    ];

    $db = new LibsqlDatabase($config);

    expect($db->getConnectionMode())->toBe('local');
    
    // Cleanup
    if (file_exists($dbPath)) {
        unlink($dbPath);
    }
})->group('LibsqlConnectionModeTest', 'UnitTest');
