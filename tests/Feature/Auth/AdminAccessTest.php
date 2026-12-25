<?php

use App\Models\User;
use Illuminate\Routing\Route as RoutingRoute;
use Illuminate\Support\Facades\Route;

test('guests are redirected to the login page from every admin route', function () {
    $openToGuests = ['login', 'login.store', 'two-factor.login', 'two-factor.login.store'];

    $protected = collect(Route::getRoutes()->getRoutes())
        ->filter(fn (RoutingRoute $route) => str_starts_with($route->uri().'/', 'admin/'))
        ->reject(fn (RoutingRoute $route) => in_array($route->getName(), $openToGuests, true));

    expect($protected)->not->toBeEmpty();

    foreach ($protected as $route) {
        $uri = preg_replace('/\{[^}]+\}/', '1', $route->uri());

        foreach (array_diff($route->methods(), ['HEAD']) as $method) {
            $this->call($method, $uri)->assertRedirect(route('login'));
        }
    }
});

test('the admin can open the panel', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('dashboard'))
        ->assertOk();
});

test('nobody can register or request a password reset', function (string $uri) {
    $this->get($uri)->assertNotFound();
    $this->post($uri)->assertNotFound();
})->with(['/register', '/admin/register', '/forgot-password', '/admin/forgot-password']);

test('admin pages are kept out of search engines', function () {
    $this->get(route('login'))->assertHeader('X-Robots-Tag', 'noindex, nofollow');

    $this->actingAs(User::factory()->create())
        ->get(route('dashboard'))
        ->assertHeader('X-Robots-Tag', 'noindex, nofollow');
});

test('the public site does not reveal the admin address', function () {
    $this->get(route('site.home', ['locale' => 'id']))
        ->assertOk()
        ->assertHeaderMissing('X-Robots-Tag')
        ->assertDontSee('/admin');

    expect(file_get_contents(public_path('robots.txt')))->not->toContain('admin');
});
