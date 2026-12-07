<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_root_redirects_to_public_attendance_page(): void
    {
        $this->get('/')->assertRedirect(route('attendance.index'));
    }

    public function test_public_attendance_page_is_accessible(): void
    {
        $this->get(route('attendance.index'))->assertOk();
    }
}
