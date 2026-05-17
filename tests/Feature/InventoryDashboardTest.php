<?php

use App\Models\Ingredient;
use App\Models\User;

test('public pages are accessible', function (string $routeName) {
    $this->get(route($routeName))->assertSuccessful();
})->with([
    'home' => 'home',
    'solutions' => 'marketing.solutions',
    'features' => 'marketing.features',
    'about' => 'marketing.about',
    'contact' => 'marketing.contact',
    'register' => 'register',
]);

test('main website displays live stock from dashboard data', function () {
    Ingredient::factory()->create([
        'name' => 'Gula Aren',
        'unit' => 'kg',
        'current_stock' => 1,
        'minimum_stock' => 3,
        'unit_cost' => 15000,
    ]);

    $this->get(route('home'))
        ->assertSuccessful()
        ->assertSee('Kondisi stok')
        ->assertSee('Gula Aren')
        ->assertSee('Harga satuan')
        ->assertSee('Rp 15.000')
        ->assertSee('Stok menipis');
});

test('live stock endpoint returns latest ingredient stock', function () {
    Ingredient::factory()->create([
        'name' => 'Susu UHT',
        'unit' => 'liter',
        'current_stock' => 1,
        'minimum_stock' => 2,
        'unit_cost' => 18000,
    ]);

    $this->getJson(route('marketing.stock-snapshot'))
        ->assertSuccessful()
        ->assertJson([
            'items' => [
                [
                    'name' => 'Susu UHT',
                    'unit' => 'liter',
                    'current_stock' => 1,
                    'minimum_stock' => 2,
                    'unit_cost' => 18000,
                    'stock_value' => 18000,
                    'is_low_stock' => true,
                    'status' => 'Stok menipis',
                ],
            ],
            'summary' => [
                'total_items' => 1,
                'low_stock_items' => 1,
                'inventory_value' => 18000,
            ],
        ]);
});

test('guest is redirected from dashboard to login', function () {
    $this->get(route('inventory.index'))
        ->assertRedirect(route('login'));
});

test('admin can access inventory pages', function (string $routeName) {
    $admin = User::factory()->create(['is_admin' => true]);

    $this->actingAs($admin)
        ->get(route($routeName))
        ->assertSuccessful();
})->with([
    'dashboard' => 'inventory.index',
    'ingredients' => 'inventory.ingredients',
    'movements' => 'inventory.movements',
    'reports' => 'inventory.reports',
    'input' => 'inventory.input',
]);

test('regular user cannot access dashboard', function () {
    $user = User::factory()->create(['is_admin' => false]);

    $this->actingAs($user)
        ->get(route('inventory.index'))
        ->assertRedirect(route('home'));
});

test('admin can login and is redirected to main website', function () {
    User::factory()->create([
        'email' => 'admin@gmail.com',
        'password' => 'admin123',
        'is_admin' => true,
    ]);

    $this->post(route('login.store'), [
        'email' => 'admin@gmail.com',
        'password' => 'admin123',
    ])->assertRedirect(route('home'));

    $this->assertAuthenticated();
});

test('admin sees dashboard navigation on main website', function () {
    $admin = User::factory()->create(['is_admin' => true]);

    $this->actingAs($admin)
        ->get(route('home'))
        ->assertSuccessful()
        ->assertSee(route('inventory.index'), false);
});

test('regular user does not see dashboard navigation on main website', function () {
    $user = User::factory()->create(['is_admin' => false]);

    $this->actingAs($user)
        ->get(route('home'))
        ->assertSuccessful()
        ->assertDontSee(route('inventory.index'), false);
});

test('authenticated users stay on main website when opening auth pages', function () {
    $admin = User::factory()->create(['is_admin' => true]);

    $this->actingAs($admin)
        ->get(route('login'))
        ->assertRedirect(route('home'));
});

test('visitor can register as regular user', function () {
    $this->post(route('register.store'), [
        'name' => 'Pemilik Angkringan',
        'email' => 'pemilik@angkringan.test',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertRedirect(route('home'));

    $user = User::query()->where('email', 'pemilik@angkringan.test')->firstOrFail();

    $this->assertAuthenticatedAs($user);

    expect($user->is_admin)->toBeFalse();
});

test('dashboard can record ingredients stock usage and daily revenue', function () {
    $admin = User::factory()->create(['is_admin' => true]);

    $this->actingAs($admin);

    $this->post(route('ingredients.store'), [
        'name' => 'Kopi Bubuk',
        'unit' => 'kg',
        'current_stock' => 10,
        'minimum_stock' => 3,
        'unit_cost' => 40000,
    ])->assertRedirect();

    $ingredient = Ingredient::query()->firstOrFail();

    $this->post(route('stock-movements.store'), [
        'ingredient_id' => $ingredient->id,
        'movement_date' => now()->toDateString(),
        'type' => 'out',
        'quantity' => 2,
        'unit_cost' => 40000,
    ])->assertRedirect();

    $this->post(route('daily-revenues.store'), [
        'revenue_date' => now()->toDateString(),
        'amount' => 300000,
    ])->assertRedirect();

    $this->get(route('inventory.index'))
        ->assertSuccessful()
        ->assertSee('Kopi Bubuk')
        ->assertSee('220.000');

    expect($ingredient->fresh()->current_stock)->toBe('8.00');
});

test('stock usage cannot exceed current stock', function () {
    $admin = User::factory()->create(['is_admin' => true]);
    $ingredient = Ingredient::factory()->create([
        'current_stock' => 1,
        'unit_cost' => 10000,
    ]);

    $this->actingAs($admin)->post(route('stock-movements.store'), [
        'ingredient_id' => $ingredient->id,
        'movement_date' => now()->toDateString(),
        'type' => 'out',
        'quantity' => 2,
    ])->assertSessionHasErrors('quantity');

    expect($ingredient->fresh()->current_stock)->toBe('1.00');
});
