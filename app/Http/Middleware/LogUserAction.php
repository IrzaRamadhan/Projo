<?php

namespace App\Http\Middleware;

use App\Services\UserLogService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class LogUserAction
{
    protected $userLogService;

    public function __construct(UserLogService $userLogService)
    {
        $this->userLogService = $userLogService;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        Log::debug('LogUserAction middleware called', [
            'method' => $request->method(),
            'route' => $request->route()?->getName(),
            'url' => $request->url(),
        ]);

        // Skip logging for GET requests (read-only) unless explicitly needed
        // Only log mutations: POST, PUT, PATCH, DELETE
        if (!in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            Log::debug('Skipping log: not a mutation method');
            return $next($request);
        }

        // Skip logging for certain routes
        $skipRoutes = [
            'login',
            'logout', 
            'password.*',
            'user-logs.*', // avoid infinite loop
            'send-otp',
            'verify-otp*',
            'resend-otp',
        ];

        foreach ($skipRoutes as $pattern) {
            if ($request->routeIs($pattern)) {
                Log::debug('Skipping log: matched skip pattern', ['pattern' => $pattern]);
                return $next($request);
            }
        }

        // Execute the request
        $response = $next($request);

        Log::debug('Request executed', [
            'status' => $response->getStatusCode(),
            'auth_check' => Auth::check(),
            'user_id' => Auth::id(),
        ]);

        // Log after successful request (2xx and 3xx status codes - includes redirects)
        if ($response->getStatusCode() >= 200 && $response->getStatusCode() < 400 && Auth::check()) {
            Log::debug('Attempting to log action...');
            try {
                $this->logAction($request, $response);
                Log::debug('Action logged successfully');
            } catch (\Exception $e) {
                // Silent fail - don't break the application if logging fails
                Log::error('Failed to log user action: ' . $e->getMessage(), [
                    'exception' => $e,
                    'trace' => $e->getTraceAsString(),
                    'route' => $request->route()?->getName(),
                    'url' => $request->fullUrl(),
                ]);
            }
        }

        return $response;
    }

    /**
     * Log the user action
     */
    protected function logAction(Request $request, Response $response): void
    {
        try {
            $actionType = $this->determineActionType($request);
            $description = $this->generateDescription($request, $actionType);
            
            // Tentukan target_type dan target_id dari route
            [$targetType, $targetId] = $this->extractTarget($request);

            $this->userLogService->log($actionType, $description, [
                'target_type' => $targetType,
                'target_id' => $targetId,
                'meta' => [
                    'request_data' => $this->sanitizeData($request->all()),
                    'route' => $request->route()?->getName(),
                    'status_code' => $response->getStatusCode(),
                ],
            ]);
        } catch (\Exception $e) {
            // Extra safety - log but don't throw
            Log::error('LogUserAction::logAction failed: ' . $e->getMessage(), [
                'exception_class' => get_class($e),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
        }
    }
    
    /**
     * Extract target type and ID from request
     */
    protected function extractTarget(Request $request): array
    {
        $routeName = $request->route()?->getName() ?? '';
        $routeParams = $request->route()?->parameters() ?? [];
        
        // Mapping route ke target_type
        $targetMap = [
            'assets' => 'asset',
            'lokasi' => 'lokasi',
            'vendor' => 'vendor',
            'dinas' => 'dinas',
            'sub-kategori' => 'sub_kategori',
            'faq-bantuan' => 'faq',
            'users' => 'user',
            'roles' => 'role',
        ];
        
        // Extract dari route name (contoh: "assets.store" -> "assets")
        $resource = explode('.', $routeName)[0] ?? '';
        $targetType = $targetMap[$resource] ?? $resource;
        
        // Handle special cases for lifecycle
        if (str_contains($routeName, 'decommission') || str_contains($routeName, 'penghentian')) {
            $targetType = 'penghentian_asset';
        } elseif (str_contains($routeName, 'disposal') || str_contains($routeName, 'pembuangan')) {
            $targetType = 'pembuangan_asset';
        }
        
        // Get ID dari route parameter (biasanya {asset}, {lokasi}, etc)
        $targetId = null;
        foreach ($routeParams as $param) {
            if (is_numeric($param) || (is_object($param) && method_exists($param, 'getKey'))) {
                $targetId = is_object($param) ? $param->getKey() : $param;
                break;
            }
        }
        
        return [$targetType, $targetId];
    }

    /**
     * Determine action type based on HTTP method and route
     */
    protected function determineActionType(Request $request): string
    {
        $method = $request->method();
        $routeName = $request->route()?->getName() ?? '';

        // Map berdasarkan route name
        if (str_contains($routeName, 'destroy') || str_contains($routeName, 'delete')) {
            return 'delete';
        }
        if (str_contains($routeName, 'update') || str_contains($routeName, 'edit')) {
            return 'update';
        }
        if (str_contains($routeName, 'store') || str_contains($routeName, 'create')) {
            return 'create';
        }
        if (str_contains($routeName, 'export')) {
            return 'export';
        }
        if (str_contains($routeName, 'import')) {
            return 'import';
        }

        // Map berdasarkan HTTP method
        return match($method) {
            'POST' => 'create',
            'PUT', 'PATCH' => 'update',
            'DELETE' => 'delete',
            default => 'action',
        };
    }

    /**
     * Generate human-readable description
     */
    protected function generateDescription(Request $request, string $actionType): string
    {
        $user = Auth::user();
        $routeName = $request->route()?->getName() ?? $request->path();
        
        // Extract resource name from route
        $resourceName = $this->extractResourceName($routeName);

        $actionMap = [
            'create' => "membuat {$resourceName}",
            'update' => "mengubah {$resourceName}",
            'delete' => "menghapus {$resourceName}",
            'export' => "mengekspor {$resourceName}",
            'import' => "mengimpor {$resourceName}",
        ];

        $action = $actionMap[$actionType] ?? "melakukan {$actionType} pada {$resourceName}";

        return "{$user->name} {$action}";
    }

    /**
     * Extract resource name from route
     */
    protected function extractResourceName(string $routeName): string
    {
        // Extract from route name like "assets.store" -> "asset"
        $parts = explode('.', $routeName);
        if (count($parts) > 1) {
            return str_replace('-', ' ', $parts[0]);
        }

        // Fallback to route name
        return str_replace(['-', '_', '.'], ' ', $routeName);
    }

    /**
     * Sanitize sensitive data from request
     */
    protected function sanitizeData(array $data): array
    {
        $sanitized = [];
        $sensitiveFields = ['password', 'password_confirmation', 'token', 'api_key', 'secret'];
        
        foreach ($data as $key => $value) {
            // Skip files - they can't be JSON encoded
            if ($value instanceof \Illuminate\Http\UploadedFile) {
                $sanitized[$key] = [
                    'type' => 'file',
                    'name' => $value->getClientOriginalName(),
                    'size' => $value->getSize(),
                    'mime' => $value->getMimeType(),
                ];
                continue;
            }
            
            // Hide sensitive fields
            if (in_array($key, $sensitiveFields)) {
                $sanitized[$key] = '***HIDDEN***';
                continue;
            }
            
            // Handle arrays recursively
            if (is_array($value)) {
                $sanitized[$key] = $this->sanitizeData($value);
                continue;
            }
            
            // Keep other values as is
            $sanitized[$key] = $value;
        }

        return $sanitized;
    }
}
