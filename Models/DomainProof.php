<?php

namespace App\Models\Plugins\TemplateCloudHost;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/** Memeriksa bahwa permintaan pendaftaran benar datang dari situs di domain tersebut. */
class DomainProof
{
    private const MAX_BYTES = 4096;

    /** Pencari alamat IP; bisa diganti di tes. */
    public static ?\Closure $resolver = null;

    public static function host(string $domain): ?string
    {
        $host = parse_url(preg_match('#^https?://#i', $domain) ? $domain : 'http://' . $domain, PHP_URL_HOST);

        return is_string($host) && $host !== '' ? strtolower($host) : null;
    }

    /** Domain yang hanya ada di komputer atau jaringan sendiri, jadi tidak mungkin diperiksa dari sini. */
    public static function isLocal(string $domain): bool
    {
        $host = (string) self::host($domain);

        return $host === 'localhost' || Str::endsWith($host, ['.localhost', '.test', '.local'])
            || (filter_var($host, FILTER_VALIDATE_IP) && !self::isPublicIp($host));
    }

    public static function check(string $domain, string $code): bool
    {
        $host = self::host($domain);
        $port = parse_url(preg_match('#^https?://#i', $domain) ? $domain : 'http://' . $domain, PHP_URL_PORT);
        if (!$host || self::isLocal($domain) || ($port && !in_array($port, [80, 443], true))) {
            return false;
        }

        // Domainnya diisi pengirim. Alamat jaringan internal ditolak, dan IP yang sudah diperiksa dikunci
        // supaya tidak bisa berganti saat permintaan dikirim.
        $ips = self::resolve($host);
        if (!$ips || array_filter($ips, fn ($ip) => !self::isPublicIp($ip))) {
            return false;
        }
        $ip = str_contains($ips[0], ':') ? '[' . $ips[0] . ']' : $ips[0];

        foreach (['https', 'http'] as $scheme) {
            try {
                $response = Http::withOptions([
                    'allow_redirects' => false,
                    'proxy' => '',
                    'curl' => [CURLOPT_RESOLVE => ["$host:443:$ip", "$host:80:$ip"]],
                    'progress' => function ($total, $received) {
                        if ($received > self::MAX_BYTES) {
                            throw new \RuntimeException('Jawaban bukti domain terlalu besar.');
                        }
                    },
                ])->withUserAgent('LeazyCMS-Cloud/1.0')->connectTimeout(4)->timeout(6)->get("$scheme://$host/cloud-proof/$code");

                if ($response->status() === 200 && hash_equals(hash('sha256', 'leazycms-cloud|' . $code), trim($response->body()))) {
                    return true;
                }
            } catch (\Throwable) {
                // Dicoba lagi lewat http; bila tetap gagal, domain dianggap belum terbukti
            }
        }

        return false;
    }

    private static function resolve(string $host): array
    {
        if (self::$resolver) {
            return (self::$resolver)($host);
        }
        if (filter_var($host, FILTER_VALIDATE_IP)) {
            return [$host];
        }
        $records = @dns_get_record($host . '.', DNS_A | DNS_AAAA) ?: [];
        $ips = array_filter(array_map(fn ($record) => $record['ip'] ?? $record['ipv6'] ?? null, $records));
        // IPv4 didahulukan karena tidak semua server punya jalur IPv6
        usort($ips, fn ($a, $b) => str_contains($a, ':') <=> str_contains($b, ':'));

        return $ips;
    }

    private static function isPublicIp(string $ip): bool
    {
        return filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE | FILTER_FLAG_GLOBAL_RANGE) !== false
            // IPv4 yang dibungkus IPv6 bisa menunjuk ke jaringan internal
            && !preg_match('/^(::ffff:|64:ff9b:|2002:)/i', $ip);
    }
}
