<?php

	namespace App\Http\Middleware;

	use App\Models\BlockedIPAddresses;
	use Closure;
	use Illuminate\Http\Request;
	use Illuminate\Support\Facades\Log;
	use Symfony\Component\HttpFoundation\Response;

	class BlockIpMiddleware {
		/**
		 * Handle an incoming request.
		 *
		 * @param Closure(Request): (Response) $next
		 */
		public function handle(Request $request, Closure $next): Response {
			$blockedIps = BlockedIPAddresses::query()->pluck('ip_address')->toArray(); // Or your IP-fetching logic
			$clientIp = $request->ip();

			if (in_array($clientIp, $blockedIps)) {
				Log::warning('Blocked IP: ' . $clientIp);
				return response('Access Denied', 403);
			}

			return $next($request);
		}
	}
