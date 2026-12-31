<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('manage-studio', fn (User $user) => $user->isAdmin());
        Gate::define('verify-payments', fn (User $user) => $user->isAdmin());
        Gate::define('create-booking', fn (User $user) => $user->role === 'customer');

        // Kepemilikan data
        Gate::define('manage-own-review', fn (User $user, $review) => $review->user_id === $user->id);
        Gate::define('delete-review', fn (User $user, $review) => $user->isAdmin() || $review->user_id === $user->id);
        Gate::define('access-booking', fn (User $user, $booking) => $user->isAdmin() || $booking->user_id === $user->id);
        Gate::define('access-booking-item', fn (User $user, $bookingItem) => $user->isAdmin() || $bookingItem->booking->user_id === $user->id);
        Gate::define('access-payment', fn (User $user, $payment) => $user->isAdmin() || $payment->booking->user_id === $user->id);
    }
}