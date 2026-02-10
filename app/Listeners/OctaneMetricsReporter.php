<?php

namespace App\Listeners;

use Spiral\RoadRunner\Metrics\MetricsInterface;

class OctaneMetricsReporter
{
    protected MetricsInterface $metrics;

    public function __construct(MetricsInterface $metrics)
    {
        $this->metrics = $metrics;
    }

    public function handle($event): void
    {
        // If there is no Response object, return immediately
        if (!$event->response) {
            return;
        }

        $method = $event->request->getMethod();

        // Use the route URI if it matches a defined route; otherwise, use "unmatched"
        $path = optional($event->request->route())->uri() ?? 'unmatched';
        $labels = [$method, $path];

        // Increment api_requests_total by 1 for every request
        $this->metrics->add('api_requests_total', 1, $labels);

        // If the status code is not 2xx, increment api_request_failures_total
        $statusCode = $event->response->getStatusCode();
        if ($statusCode < 200 || $statusCode >= 300) {
            $this->metrics->add('api_request_failures_total', 1, $labels);
        }

        // Measure request duration and record api_request_duration_seconds
        $startTime = $event->request->server('REQUEST_TIME_FLOAT');

        if ($startTime) {
            $latencyInSeconds = (microtime(true) - $startTime);
            $this->metrics->observe('api_request_duration_seconds', $latencyInSeconds, $labels);
        }
    }
}
