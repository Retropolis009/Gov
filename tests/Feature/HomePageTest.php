<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_returns_success(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_gulberg360_returns_success(): void
    {
        $this->get('/gulberg360')->assertOk();
    }

    public function test_complaint_centre_returns_success(): void
    {
        $this->get('/complaint-centre')->assertOk();
    }

    public function test_advance_search_returns_success(): void
    {
        $this->get('/advance-search')->assertOk();
    }

    public function test_unknown_page_returns_404(): void
    {
        $this->get('/this-page-does-not-exist')->assertNotFound();
    }
}
