<?php

namespace App\Services;

/**
 * Parser robots.txt sederhana untuk scraper.
 * Mendukung User-agent, Allow, Disallow (termasuk wildcard * dan $),
 * serta Crawl-delay. Aturan paling spesifik (pola terpanjang) yang menang.
 */
class RobotsTxt
{
    /** @var array<int, array{agents: array<int, string>, rules: array<int, array{allow: bool, pattern: string}>, crawlDelay: ?float}> */
    protected array $groups = [];

    protected string $userAgent;

    public function __construct(string $content = '', string $userAgent = '*')
    {
        $this->userAgent = strtolower(trim($userAgent));
        $this->parse($content);
    }

    public function parse(string $content): void
    {
        $this->groups = [];
        $current      = null;
        $inRules      = false;

        foreach (preg_split('/\r\n|\r|\n/', $content) ?: [] as $line) {
            $line = trim(preg_replace('/#.*$/', '', $line) ?? '');
            if ($line === '' || ! str_contains($line, ':')) {
                continue;
            }

            [$field, $value] = array_map('trim', explode(':', $line, 2));
            $field           = strtolower($field);

            if ($field === 'user-agent') {
                if ($inRules) {
                    $this->groups[] = $current;
                    $current        = null;
                    $inRules        = false;
                }
                if ($current === null) {
                    $current = ['agents' => [], 'rules' => [], 'crawlDelay' => null];
                }
                $current['agents'][] = strtolower($value);

                continue;
            }

            if ($current === null) {
                $current = ['agents' => ['*'], 'rules' => [], 'crawlDelay' => null];
            }

            if ($field === 'allow' || $field === 'disallow') {
                $inRules = true;
                if ($value === '') {
                    continue;
                }
                $current['rules'][] = ['allow' => $field === 'allow', 'pattern' => $value];
            } elseif ($field === 'crawl-delay') {
                $inRules = true;
                if (is_numeric($value)) {
                    $current['crawlDelay'] = max((float) ($current['crawlDelay'] ?? 0), (float) $value);
                }
            }
        }

        if ($current !== null) {
            $this->groups[] = $current;
        }
    }

    public function isAllowed(string $path): bool
    {
        $path = $this->normalizePath($path);
        $best = null;

        foreach ($this->matchingGroups() as $group) {
            foreach ($group['rules'] as $rule) {
                if (! $this->ruleMatches($rule['pattern'], $path)) {
                    continue;
                }

                $length = strlen($rule['pattern']);
                if ($best === null || $length > $best['length'] || ($length === $best['length'] && $rule['allow'])) {
                    $best = ['allow' => $rule['allow'], 'length' => $length];
                }
            }
        }

        return $best === null ? true : $best['allow'];
    }

    public function crawlDelay(): ?float
    {
        $delay = null;
        foreach ($this->matchingGroups() as $group) {
            if ($group['crawlDelay'] !== null) {
                $delay = max($delay ?? 0.0, $group['crawlDelay']);
            }
        }

        return $delay;
    }

    /**
     * @return array<int, array{agents: array<int, string>, rules: array<int, array{allow: bool, pattern: string}>, crawlDelay: ?float}>
     */
    protected function matchingGroups(): array
    {
        $specific = [];
        $wildcard = [];

        foreach ($this->groups as $group) {
            $matchedSpecific = false;
            foreach ($group['agents'] as $agent) {
                if ($agent === '') {
                    continue;
                }
                if ($agent === '*') {
                    $wildcard[] = $group;
                } elseif ($this->userAgent !== '' && str_contains($this->userAgent, $agent)) {
                    $matchedSpecific = true;
                }
            }
            if ($matchedSpecific && ! in_array($group, $specific, true)) {
                $specific[] = $group;
            }
        }

        return $specific !== [] ? $specific : $wildcard;
    }

    protected function normalizePath(string $path): string
    {
        if (preg_match('#^https?://#i', $path)) {
            $parts = parse_url($path);
            $path  = ($parts['path'] ?? '/') . (isset($parts['query']) ? '?' . $parts['query'] : '');
        }

        if ($path === '') {
            $path = '/';
        }

        return str_starts_with($path, '/') ? $path : '/' . $path;
    }

    protected function ruleMatches(string $pattern, string $path): bool
    {
        $anchored = str_ends_with($pattern, '$');
        if ($anchored) {
            $pattern = substr($pattern, 0, -1);
        }

        $regex = preg_quote($pattern, '#');
        $regex = str_replace('\*', '.*', $regex);

        return preg_match('#^' . $regex . ($anchored ? '$' : '') . '#', $path) === 1;
    }
}
