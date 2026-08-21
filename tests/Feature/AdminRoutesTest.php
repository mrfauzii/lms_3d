<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Tests\TestCase;

class AdminRoutesTest extends TestCase
{
    public function test_admin_can_access_all_admin_pages()
    {
        $admin = User::where('role', 'admin')->first();
        if (!$admin) {
            $admin = User::factory()->create(['role' => 'admin']);
        }

        $this->actingAs($admin);

        $response = $this->get(route('admin.dashboard'));
        $response->assertStatus(200);

        $response = $this->get(route('admin.users.index'));
        $response->assertStatus(200);

        $response = $this->get(route('admin.courses.index'));
        $response->assertStatus(200);

        $response = $this->get(route('admin.courses.create'));
        $response->assertStatus(200);

        $course = Course::first();
        if ($course) {
            $response = $this->get(route('admin.courses.edit', $course));
            $response->assertStatus(200);

            $response = $this->get(route('admin.courses.enrollment', $course));
            $response->assertStatus(200);
        }

        $response = $this->get(route('admin.ar-assets.index'));
        $response->assertStatus(200);

        $response = $this->get(route('admin.reports.index'));
        $response->assertStatus(200);
    }
}
