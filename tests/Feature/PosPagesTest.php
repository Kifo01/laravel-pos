<?php

namespace Tests\Feature;

use Tests\TestCase;

class PosPagesTest extends TestCase
{
    public function test_home_page_loads(): void
    {
        $this->get('/')->assertOk()->assertSee('Northstar POS');
    }

    public function test_about_page_identifies_the_developer(): void
    {
        $this->get('/about')
            ->assertOk()
            ->assertSee('About Northstar POS')
            ->assertSee('Virgilio Marquez Jr.');
    }

    public function test_customer_page_lists_sample_records(): void
    {
        $this->get('/customers')
            ->assertOk()
            ->assertSee('Julian Gaspar')
            ->assertSee('Sheuka Magadia')
            ->assertSee('Bjork Maniego')
            ->assertSee('Paul Agapay')
            ->assertSee('Drei Hernandez');
    }

    public function test_user_page_lists_sample_records(): void
    {
        $this->get('/users')
            ->assertOk()
            ->assertSee('Virgilio Marquez Jr.')
            ->assertSee('Joro Soriano')
            ->assertSee('Harvey Espenilla')
            ->assertSee('Marc De Angel')
            ->assertSee('Iggy Durana');
    }
}
