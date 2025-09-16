<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\ClassModel;
use App\Models\Calendar;
use App\Policies\ClassPolicy;
use App\Policies\CalendarPolicy;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        \App\Models\ClassModel::class => \App\Policies\ClassPolicy::class,
        \App\Models\Calendar::class   => \App\Policies\CalendarPolicy::class,
    ];


    public function boot()
    {
        $this->registerPolicies();
    }
}