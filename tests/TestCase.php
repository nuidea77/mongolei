<?php

namespace Tests;

use App\Models\Term;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Term::flush(); // the lists are kept per request; each test starts from its own database state
    }
}
