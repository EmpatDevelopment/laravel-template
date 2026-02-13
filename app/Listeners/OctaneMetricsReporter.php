<?php

namespace App\Listeners;

use Laravel\Octane\Events\RequestTerminated;
use Spiral\RoadRunner\Metrics\MetricsInterface;

class OctaneMetricsReporter
{
    protected MetricsInterface $metrics;

    public function __construct(MetricsInterface $metrics)
    {
        $this->metrics = $metrics;
    }

    public function handle(RequestTerminated $event): void
    {
        $method = $event->request->getMethod();

        $path = optional($event->request->route())->uri() ?? 'unmatched';

        $status = (string) $event->response->getStatusCode();

        /** @var non-empty-string[] $labels */
        $labels = [$method, $path, $status];

        $this->metrics->add('api_http_request_total', 1, $labels);

        /** @var float $startTime */
        $startTime = $event->request->server('REQUEST_TIME_FLOAT');

        if ($startTime) {
            $latencyInSeconds = ((float) microtime(true) - $startTime);

            /** @var non-empty-string[] $histogramLabels */
            $histogramLabels = [$method, $path];

            $this->metrics->observe('api_http_request_duration_seconds', $latencyInSeconds, $histogramLabels);
        }
    }
}
