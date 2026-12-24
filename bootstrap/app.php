<?php
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\{Exceptions,Middleware};
use Illuminate\Http\Request;
return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(web: __DIR__.'/../routes/web.php', commands: __DIR__.'/../routes/console.php')
    ->withMiddleware(function(Middleware $middleware) {
        $middleware->trustHosts(
            at: fn () => ['^'.preg_quote((string) parse_url(config('app.url'), PHP_URL_HOST), '/').'$'],
            subdomains: false,
        );
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(fn () => route('admin.dashboard'));
        $middleware->append(App\Http\Middleware\ResponseHeaders::class);
    })
    ->withExceptions(function(Exceptions $exceptions) {
        // Query exceptions may contain interpolated customer input. Keep only the class and SQLSTATE.
        $exceptions->report(function (Illuminate\Database\QueryException $error) {
            logger()->error('Database operation failed', [
                'exception' => $error::class,
                'sqlstate' => (string) $error->getCode(),
            ]);
            return false;
        });
        $exceptions->dontFlash(['password','password_confirmation','current_password']);
        $exceptions->respond(function($response){
            $response->headers->set('Cache-Control','private, no-store');
            $response->headers->set('X-Content-Type-Options','nosniff');
            $response->headers->set('X-Frame-Options','DENY');
            return $response;
        });
    })->create();
