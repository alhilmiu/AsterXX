<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Database\Eloquent\Relations\Relation;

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
        if (config('filesystems.aster_https')) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        // Super Admin bypasses all permission checks per PRD section 4
        Gate::before(function ($user, $ability) {
            return $user->hasRole('Super Admin') ? true : null;
        });

        // Register morph map for polymorphic relationships.
        Relation::morphMap([
            'lead'        => \App\Models\Lead::class,
            'client'      => \App\Models\Client::class,
            'order'       => \App\Models\Order::class,
            'project'     => \App\Models\Project::class,
            'invoice'     => \App\Models\Invoice::class,
            'expense'     => \App\Models\Expense::class,
            'payment'     => \App\Models\Payment::class,
            'quotation'   => \App\Models\Quotation::class,
            'media'       => \App\Models\Media::class,
            'post'        => \App\Models\Post::class,
            'page'        => \App\Models\Page::class,
            'service'     => \App\Models\Service::class,
            'portfolio'   => \App\Models\Portfolio::class,
            'testimonial' => \App\Models\Testimonial::class,
            'faq'         => \App\Models\Faq::class,
            'user'        => \App\Models\User::class,
        ]);
    }
}
