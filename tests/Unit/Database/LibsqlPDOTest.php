<?php

use Illuminate\Support\Facades\DB;

beforeEach(function () {
    $this->pdo = DB::connection()->getPdo();
});

test('it can manage the last insert id value', function () {
    $this->pdo->setLastInsertId(value: 123);

    expect($this->pdo->lastInsertId())->toBe('123');
})->group('LibsqlPDOTest', 'UnitTest');

test('getAttribute returns correct driver and version info', function () {
    expect($this->pdo->getAttribute(\PDO::ATTR_DRIVER_NAME))->toBe('sqlite')
        ->and($this->pdo->getAttribute(\PDO::ATTR_SERVER_VERSION))->toBe('3.45.1')
        ->and($this->pdo->getAttribute(\PDO::ATTR_CLIENT_VERSION))->toBe('3.45.1')
        ->and($this->pdo->getAttribute(999))->toBeNull();
})->group('LibsqlPDOTest', 'UnitTest');
