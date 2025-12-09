<?php

namespace App\Http\Middleware;

use App\Helpers\ResponseHelper;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JwtAuth
{
    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param Closure $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next): mixed
    {
        // Priority 1: Check if user is authenticated via session (for web requests calling API)
        // This works because we added StartSession middleware to API group
        try {
            $sessionUser = Auth::guard('web')->user();
            if ($sessionUser) {
                $request->merge(['user' => $sessionUser]);
                Auth::setUser($sessionUser);
                
                // Log activity
                $this->logActivity($sessionUser->id, $sessionUser->shop_id, $request);
                
                return $next($request);
            }
        } catch (\Exception $e) {
            // Continue to JWT check if session auth fails
        }
        
        // Priority 2: Try JWT authentication
        $token = null;
        
        // Check Authorization header first
        $authHeader = $request->header('Authorization');
        if ($authHeader && preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
            $token = $matches[1];
        }
        
        // If no token in header, check bearerToken() method
        if (!$token) {
            $token = $request->bearerToken();
        }
        
        // If still no token, check session (for web requests)
        if (!$token && $request->hasSession()) {
            $token = $request->session()->get('jwt_token');
        }
        
        // If no token found, return unauthorized
        if (!$token) {
            return ResponseHelper::unauthorized('Authorization token not provided');
        }
        
        // Validate and authenticate with JWT token
        try {
            \Tymon\JWTAuth\Facades\JWTAuth::setToken($token);
            $user = \Tymon\JWTAuth\Facades\JWTAuth::authenticate();
            
            if (!$user) {
                return ResponseHelper::unauthorized('Invalid token');
            }
            
            $request->merge(['user' => $user]);
            Auth::setUser($user);
        } catch (\Tymon\JWTAuth\Exceptions\TokenInvalidException $e) {
            return ResponseHelper::unauthorized('Token is Invalid');
        } catch (\Tymon\JWTAuth\Exceptions\TokenExpiredException $e) {
            return ResponseHelper::unauthorized('Token is Expired');
        } catch (\Tymon\JWTAuth\Exceptions\JWTException $e) {
            return ResponseHelper::unauthorized('JWT Error: ' . $e->getMessage());
        } catch (\Exception $e) {
            return ResponseHelper::unauthorized('Authentication failed: ' . $e->getMessage());
        }
        
        // Log activity for JWT authenticated users
        if (Auth::check()) {
            $this->logActivity(Auth::id(), Auth::user()->shop_id, $request);
        }
        
        return $next($request);
    }

    /**
     * Log user activity
     *
     * @param string $userId
     * @param string|null $shopId
     * @param Request $request
     * @return void
     */
    private function logActivity(string $userId, ?string $shopId, Request $request): void
    {
        try {
            $action = $request->method() . ' ' . $request->path();
            $ip = $request->ip();
            $userAgent = $request->userAgent() ?? 'Unknown';
            
            app(\App\Interfaces\ActivityLogServiceInterface::class)->log(
                $userId,
                $shopId,
                $action,
                $ip,
                $userAgent
            );
        } catch (\Exception $e) {
            // Silently fail activity logging to not break the request
            \Log::error('Failed to log activity: ' . $e->getMessage());
        }
    }
}

