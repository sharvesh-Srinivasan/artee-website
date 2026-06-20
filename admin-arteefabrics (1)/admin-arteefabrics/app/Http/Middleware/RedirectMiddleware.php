<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Spatie\MissingPageRedirector\Redirector\Redirector;
use Symfony\Component\HttpFoundation\Response;

class RedirectMiddleware
{
    protected $redirector;

    public function __construct(Redirector $redirector)
    {
        $this->redirector = $redirector;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Only redirect on 404 responses
        if ($response->getStatusCode() === Response::HTTP_NOT_FOUND) {
            $redirectUrl = $this->redirector->getRedirectsFor($request->getRequestUri());
            
            if ($redirectUrl) {
                return redirect($redirectUrl, 301);
            }
        }

        return $response;
    }
}
