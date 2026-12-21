<?php
namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Safety net: RefreshDatabase runs migrate:fresh, which DROPS every table.
     * Refuse to run unless the connection is a local database whose name ends in "_test".
     * (This protects the Supabase production database from an accidental `php artisan test`.)
     */
    protected function setUpTraits()
    {
        $conn = config('database.default');
        $db   = (string) config("database.connections.$conn.database");
        $host = (string) config("database.connections.$conn.host");

        if (! str_ends_with($db, '_test') || str_contains($host, 'supabase')) {
            throw new \RuntimeException(
                "Refusing to run tests against [$host / $db]. Create .env.testing (see .env.testing.example) "
                ."pointing to a LOCAL PostgreSQL database named ojt_test."
            );
        }

        return parent::setUpTraits();
    }
}
