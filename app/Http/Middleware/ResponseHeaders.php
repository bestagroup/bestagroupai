<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
final class ResponseHeaders
{
    public function handle(Request $request, Closure $next)
    {
        // The application exposes scalar fields only. Upload collections live in the file bag.
        foreach([$request->query->all(),$request->isJson()?$request->json()->all():$request->request->all()] as $input){
            if($request->is('requests') && $request->isMethod('post')) unset($input['files']);
            if(array_filter($input,'is_array'))abort(422);
        }
        $response=$next($request);
        $headers=$response->headers;
        $headers->set('X-Content-Type-Options','nosniff');
        $headers->set('X-Frame-Options','DENY');
        $headers->set('Referrer-Policy','strict-origin-when-cross-origin');
        $headers->set('Permissions-Policy','camera=(), microphone=(), geolocation=()');
        $headers->set('Content-Security-Policy',"default-src 'self'; base-uri 'self'; frame-ancestors 'none'; form-action 'self'; object-src 'none'; style-src 'self' 'unsafe-inline'; img-src 'self' data: blob:; script-src 'self'; connect-src 'self'");
        if ($request->is('admin','admin/*','start-a-project','consultation','contact','receipt')) {
            $headers->set('Cache-Control','private, no-store');
            if($request->is('admin','admin/*','receipt'))$headers->set('X-Robots-Tag','noindex');
        }
        return $response;
    }
}
