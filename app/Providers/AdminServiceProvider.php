<?php

namespace App\Providers;

use App\Models\{Brief, Opportunity, User};
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

final class AdminServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::define('sales', fn (User $u) => $u->seesSales());
        Gate::define('projects', fn (User $u) => $u->seesProjects());
        Gate::define('crm', fn (User $u) => $u->usesCrm());
        Gate::define('supervise', fn (User $u) => $u->supervises());
        Gate::define('owner', fn (User $u) => $u->active && $u->role === 'owner');
        Gate::define('cms', fn (User $u) => $u->active && in_array($u->role,['owner','editor'],true));
        Gate::define('read-brief', fn (User $u, Brief $brief) => $u->seesSales()
            && ($u->supervises() || Opportunity::visibleTo($u)->where('brief_id',$brief->id)->exists()));

        RateLimiter::for('panel-auth', static function (Request $request) {
            $email = $request->input('email');
            $identity = is_string($email) ? mb_strtolower(trim($email)) : '';
            return [
                Limit::perMinute(20)->by('ip:'.$request->ip()),
                Limit::perMinute(5)->by('account:'.hash('sha256',$identity.'|'.$request->ip())),
            ];
        });
    }
}
