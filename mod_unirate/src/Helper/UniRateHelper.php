<?php

/**
 * @package     UniRate.Module
 * @copyright   (C) 2026 UniRate API
 * @license     GNU General Public License version 2 or later
 */

namespace UniRate\Module\UniRate\Site\Helper;

use Joomla\CMS\Cache\CacheControllerFactoryInterface;
use Joomla\CMS\Factory;
use Joomla\CMS\Http\HttpFactory;
use Joomla\Registry\Registry;

\defined('_JEXEC') or die;

class UniRateHelper
{
    public const API = 'https://api.unirateapi.com/api/rates';

    public function normaliseCode(string $code): string
    {
        $code = strtoupper(trim($code));

        return preg_match('/^[A-Z0-9]{2,10}$/', $code) ? $code : '';
    }

    /** @return string[] */
    public function parseTargets(string $list): array
    {
        $out = [];
        foreach (explode(',', $list) as $code) {
            $code = $this->normaliseCode($code);
            if ($code !== '' && !\in_array($code, $out, true)) {
                $out[] = $code;
            }
        }

        return \array_slice($out, 0, 20);
    }

    /**
     * Returns ['rates' => [code => float], 'error' => string|null].
     */
    public function getRates(Registry $params): array
    {
        $key     = trim((string) $params->get('api_key', ''));
        $base    = $this->normaliseCode((string) $params->get('base', 'USD')) ?: 'USD';
        $targets = $this->parseTargets((string) $params->get('targets', 'EUR,GBP,JPY,CHF'));

        if ($key === '') {
            return ['rates' => [], 'error' => 'MOD_UNIRATE_ERROR_NO_KEY'];
        }

        $lifetime = max(1, (int) $params->get('cache_minutes', 30));
        $cache    = Factory::getContainer()->get(CacheControllerFactoryInterface::class)
            ->createCacheController('output', ['defaultgroup' => 'mod_unirate', 'lifetime' => $lifetime, 'caching' => true]);
        $cacheId  = md5($base . '|' . $key);

        $all = $cache->get($cacheId);

        if (!\is_array($all)) {
            $all = $this->fetch($base, $key);
            if (isset($all['error'])) {
                return ['rates' => [], 'error' => $all['error']];
            }
            $cache->store($all, $cacheId);
        }

        $rates = [];
        foreach ($targets as $code) {
            if (isset($all[$code]) && is_numeric($all[$code])) {
                $rates[$code] = (float) $all[$code];
            }
        }

        return ['rates' => $rates, 'error' => null];
    }

    /** @return array<string, float>|array{error: string} */
    protected function fetch(string $base, string $key): array
    {
        try {
            $http     = HttpFactory::getHttp();
            $url      = self::API . '?' . http_build_query(['from' => $base, 'api_key' => $key]);
            $response = $http->get($url, ['Accept' => 'application/json', 'User-Agent' => 'mod_unirate/0.1.0'], 10);
        } catch (\Throwable $e) {
            // Never echo the exception: its message may contain the request URL with the key.
            return ['error' => 'MOD_UNIRATE_ERROR_UNAVAILABLE'];
        }

        $status = (int) $response->code;

        if ($status === 401) {
            return ['error' => 'MOD_UNIRATE_ERROR_BAD_KEY'];
        }

        if ($status !== 200) {
            return ['error' => 'MOD_UNIRATE_ERROR_UNAVAILABLE'];
        }

        $json = json_decode((string) $response->body, true);

        if (!\is_array($json) || !isset($json['rates']) || !\is_array($json['rates'])) {
            return ['error' => 'MOD_UNIRATE_ERROR_UNAVAILABLE'];
        }

        return $json['rates'];
    }
}
