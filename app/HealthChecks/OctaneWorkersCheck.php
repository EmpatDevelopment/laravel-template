<?php

declare(strict_types=1);

namespace App\HealthChecks;

use Exception;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Spatie\Health\Checks\Check;
use Spatie\Health\Checks\Result;

class OctaneWorkersCheck extends Check
{
    protected ?int $warningThresholdMb = null;

    protected ?int $errorThresholdMb = null;

    public function run(): Result
    {
        $result = Result::make();

        try {
            $stats = $this->getRoadRunnerStats();

            $totalMb = $stats['total_memory_mb'];
            $avgMb = $stats['average_memory_mb'];
            $maxMb = $stats['max_memory_mb'];

            $result->meta($stats);

            $result->shortSummary(
                sprintf(
                    'Total: %dMB, Avg: %dMB, Max: %dMB | Workers: %d (%d Ready, %d Working, %d Invalid)',
                    $totalMb,
                    $avgMb,
                    $maxMb,
                    $stats['worker_count'],
                    $stats['ready_count'],
                    $stats['working_count'],
                    $stats['invalid_count']
                )
            );

            // Severity Logic
            if ($this->errorThresholdMb && $totalMb > $this->errorThresholdMb) {
                return $result->failed("Critical memory: {$totalMb}MB");
            }

            if ($this->warningThresholdMb && $totalMb > $this->warningThresholdMb) {
                return $result->warning("High memory: {$totalMb}MB");
            }

            return $result->ok();

        } catch (Exception $e) {
            return $result->failed("Octane Check Error: {$e->getMessage()}");
        }
    }

    /**
     * @return array<string, mixed>
     *
     * @throws ConnectionException
     */
    protected function getRoadRunnerStats(): array
    {
        $port = config('octane.roadrunner.metrics_port', 2112);
        $response = Http::timeout(2)->get("http://127.0.0.1:{$port}/metrics");

        if (! $response->successful()) {
            throw new Exception('RoadRunner metrics unreachable');
        }

        $body = $response->body();

        $workerMemory = $this->parseMetric($body, 'rr_http_worker_memory_bytes');

        $totalWorkers = (int) ($this->parseMetric($body, 'rr_http_total_workers')[0]['value'] ?? 0);
        $readyWorkers = (int) ($this->parseMetric($body, 'rr_http_workers_ready')[0]['value'] ?? 0);
        $workingWorkers = (int) ($this->parseMetric($body, 'rr_http_workers_working')[0]['value'] ?? 0);
        $invalidCount = (int) ($this->parseMetric($body, 'rr_http_workers_invalid')[0]['value'] ?? 0);

        $workerDetails = [];
        $sumBytes = 0;
        $maxBytes = 0;

        foreach ($workerMemory as $m) {
            $pid = $m['labels']['pid'] ?? null;

            if (! $pid) {
                continue;
            }

            $bytes = $m['value'];
            $sumBytes += $bytes;
            $maxBytes = max($maxBytes, $bytes);

            $workerDetails[$pid] = [
                'memory_mb' => round($bytes / 1048576, 2),
            ];
        }

        return [
            'total_memory_mb' => round($sumBytes / 1048576),
            'average_memory_mb' => $totalWorkers > 0 ? round(($sumBytes / $totalWorkers) / 1048576) : 0,
            'max_memory_mb' => round($maxBytes / 1048576),
            'worker_count' => $totalWorkers,
            'ready_count' => $readyWorkers,
            'working_count' => $workingWorkers,
            'invalid_count' => $invalidCount,
            'worker_details' => $workerDetails,
        ];
    }

    /**
     * @return array<array-key, array{labels: array<string, string>, value: float}>
     */
    protected function parseMetric(string $text, string $target): array
    {
        $results = [];
        // This regex handles scientific notation and optional labels
        $pattern = '/^' . preg_quote($target) . '(?:\{([^}]*)\})?\s+([-+]?[0-9]*\.?[0-9]+(?:[eE][-+]?[0-9]+)?)/m';

        if (preg_match_all($pattern, $text, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $match) {
                $labels = [];

                if (! empty($match[1])) {
                    preg_match_all('/([a-z_]+)="([^"]*)"/', $match[1], $labelMatches, PREG_SET_ORDER);

                    foreach ($labelMatches as $lm) {
                        $labels[$lm[1]] = $lm[2];
                    }
                }
                $results[] = [
                    'labels' => $labels,
                    'value' => (float) $match[2],
                ];
            }
        }

        return $results;
    }
}
