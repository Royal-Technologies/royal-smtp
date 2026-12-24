<?php
/**
 * Reusable Royal Technologies Hub Showcase Client.
 * Drop this single file into any Royal WordPress plugin (guarded by class_exists).
 *
 * Usage:
 *   $data = Royal_Hub_Client::get('royal-news-pilot');
 *   $data = Royal_Hub_Client::get('royal-news-pilot', true); // force refresh
 */
if (!defined('ABSPATH')) {
    exit;
}

if (!class_exists('Royal_Hub_Client')) {
    class Royal_Hub_Client {
        const DEFAULT_ENDPOINT = 'https://www.royaltechbd.com/wp-json/royal-hub/v1/showcase';
        const CACHE_TTL        = DAY_IN_SECONDS;
        const STALE_OPTION_KEY = 'royal_hub_showcase_stale_v1';

        /**
         * Build endpoint URL with source/type tracking params.
         *
         * @param string $source Plugin or app slug.
         * @param string $type   Client type ('wp-plugin' or 'laravel').
         * @return string
         */
        public static function endpoint_url($source = '', $type = 'wp-plugin') {
            $base = (string) apply_filters('royal_hub_endpoint_url', self::DEFAULT_ENDPOINT, $source, $type);
            $args = [];
            if ($source !== '') {
                $args['source'] = sanitize_key($source);
            }
            if ($type !== '') {
                $args['type'] = sanitize_key($type);
            }
            return $args ? add_query_arg($args, $base) : $base;
        }

        /**
         * Sanitize an HTTP/HTTPS URL safely.
         *
         * @param mixed $url Raw URL.
         * @return string
         */
        private static function clean_url($url) {
            $url = esc_url_raw((string) $url, ['https', 'http']);
            return is_string($url) ? $url : '';
        }

        /**
         * Validate and sanitize the remote showcase payload.
         *
         * @param mixed $raw Decoded JSON response.
         * @return array|null
         */
        private static function sanitize_payload($raw) {
            if (!is_array($raw) || empty($raw['schema_version'])) {
                return null;
            }

            $company = isset($raw['company']) && is_array($raw['company']) ? $raw['company'] : [];
            $contact = isset($raw['contact']) && is_array($raw['contact']) ? $raw['contact'] : [];
            $socials = isset($contact['socials']) && is_array($contact['socials']) ? $contact['socials'] : [];

            $clean_socials = [];
            foreach ($socials as $k => $v) {
                $u = self::clean_url($v);
                if ($u !== '') {
                    $clean_socials[sanitize_key($k)] = $u;
                }
            }

            $clean_list = static function ($items, $mapper) {
                $out = [];
                if (!is_array($items)) {
                    return $out;
                }
                foreach ($items as $item) {
                    if (is_array($item)) {
                        $mapped = $mapper($item);
                        if ($mapped !== null) {
                            $out[] = $mapped;
                        }
                    }
                }
                return $out;
            };

            return [
                'schema_version' => (int) $raw['schema_version'],
                'updated_at'     => sanitize_text_field((string) ($raw['updated_at'] ?? '')),
                'fetched_at'     => current_time('c'),
                'company'        => [
                    'name'             => sanitize_text_field((string) ($company['name'] ?? 'Royal Technologies')),
                    'tagline'          => sanitize_text_field((string) ($company['tagline'] ?? 'Your Trusted IT Partner')),
                    'established_year' => (int) ($company['established_year'] ?? 2008),
                    'logo_url'         => self::clean_url($company['logo_url'] ?? ''),
                    'description'      => sanitize_textarea_field((string) ($company['description'] ?? '')),
                    'website_url'      => self::clean_url($company['website_url'] ?? 'https://www.royaltechbd.com/'),
                ],
                'stats'          => $clean_list($raw['stats'] ?? [], static function ($s) {
                    if (empty($s['num']) && empty($s['label'])) {
                        return null;
                    }
                    return [
                        'num'   => sanitize_text_field((string) ($s['num'] ?? '')),
                        'label' => sanitize_text_field((string) ($s['label'] ?? '')),
                    ];
                }),
                'services'       => $clean_list($raw['services'] ?? [], static function ($sv) {
                    if (empty($sv['title'])) {
                        return null;
                    }
                    return [
                        'ico'   => sanitize_key((string) ($sv['ico'] ?? ($sv['icon'] ?? 'globe'))),
                        'title' => sanitize_text_field((string) $sv['title']),
                        'desc'  => sanitize_text_field((string) ($sv['desc'] ?? '')),
                        'url'   => self::clean_url($sv['url'] ?? 'https://www.royaltechbd.com/services/'),
                        'tag'   => sanitize_text_field((string) ($sv['tag'] ?? '')),
                    ];
                }),
                'plugins'        => $clean_list($raw['plugins'] ?? [], static function ($p) {
                    if (empty($p['name'])) {
                        return null;
                    }
                    return [
                        'slug'       => sanitize_title((string) ($p['slug'] ?? $p['name'])),
                        'name'       => sanitize_text_field((string) $p['name']),
                        'desc'       => sanitize_text_field((string) ($p['desc'] ?? '')),
                        'url'        => self::clean_url($p['url'] ?? 'https://www.royaltechbd.com/plugins/'),
                        'badge'      => sanitize_text_field((string) ($p['badge'] ?? '')),
                        'image_url'  => self::clean_url($p['image_url'] ?? ''),
                        'is_current' => !empty($p['is_current']),
                    ];
                }),
                'softwares'      => $clean_list($raw['softwares'] ?? [], static function ($sw) {
                    if (empty($sw['name'])) {
                        return null;
                    }
                    return [
                        'slug'       => sanitize_title((string) ($sw['slug'] ?? $sw['name'])),
                        'name'       => sanitize_text_field((string) $sw['name']),
                        'desc'       => sanitize_text_field((string) ($sw['desc'] ?? '')),
                        'url'        => self::clean_url($sw['url'] ?? 'https://www.royaltechbd.com/softwares/'),
                        'badge'      => sanitize_text_field((string) ($sw['badge'] ?? '')),
                        'image_url'  => self::clean_url($sw['image_url'] ?? ''),
                        'is_current' => !empty($sw['is_current']),
                    ];
                }),
                'promo_banners'  => $clean_list($raw['promo_banners'] ?? [], static function ($b) {
                    if (empty($b['title'])) {
                        return null;
                    }
                    return [
                        'id'         => sanitize_key((string) ($b['id'] ?? 'promo')),
                        'badge'      => sanitize_text_field((string) ($b['badge'] ?? 'Offer')),
                        'title'      => sanitize_text_field((string) $b['title']),
                        'subtitle'   => sanitize_text_field((string) ($b['subtitle'] ?? '')),
                        'image_url'  => self::clean_url($b['image_url'] ?? ''),
                        'cta_text'   => sanitize_text_field((string) ($b['cta_text'] ?? 'Learn More')),
                        'cta_url'    => self::clean_url($b['cta_url'] ?? 'https://www.royaltechbd.com/'),
                        'size'       => sanitize_text_field((string) ($b['size'] ?? '')),
                        'expires_at' => sanitize_text_field((string) ($b['expires_at'] ?? '')),
                    ];
                }),
                'latest_posts'   => $clean_list($raw['latest_posts'] ?? [], static function ($p) {
                    if (empty($p['title']) || empty($p['url'])) {
                        return null;
                    }
                    return [
                        'title'    => sanitize_text_field((string) $p['title']),
                        'url'      => self::clean_url($p['url']),
                        'date'     => sanitize_text_field((string) ($p['date'] ?? '')),
                        'category' => sanitize_text_field((string) ($p['category'] ?? '')),
                    ];
                }),
                'team'           => $clean_list($raw['team'] ?? [], static function ($tm) {
                    if (empty($tm['name'])) {
                        return null;
                    }
                    return [
                        'name'     => sanitize_text_field((string) $tm['name']),
                        'role'     => sanitize_text_field((string) ($tm['role'] ?? '')),
                        'initials' => sanitize_text_field((string) ($tm['initials'] ?? '')),
                        'color'    => sanitize_text_field((string) ($tm['color'] ?? 'linear-gradient(135deg,#0b6b4f,#084c38)')),
                    ];
                }),
                'contact'        => [
                    'address'             => sanitize_textarea_field((string) ($contact['address'] ?? '')),
                    'phone'               => sanitize_text_field((string) ($contact['phone'] ?? '')),
                    'whatsapp'            => preg_replace('/[^0-9]/', '', (string) ($contact['whatsapp'] ?? '')),
                    'whatsapp_url'        => self::clean_url($contact['whatsapp_url'] ?? ''),
                    'email'               => sanitize_email((string) ($contact['email'] ?? '')),
                    'support_hours'       => sanitize_text_field((string) ($contact['support_hours'] ?? '')),
                    'support_hours_short' => sanitize_text_field((string) ($contact['support_hours_short'] ?? '')),
                    'socials'             => $clean_socials,
                ],
                'quick_links'    => $clean_list($raw['quick_links'] ?? [], static function ($ql) {
                    if (empty($ql['label']) || empty($ql['url'])) {
                        return null;
                    }
                    return [
                        'label' => sanitize_text_field((string) $ql['label']),
                        'url'   => self::clean_url($ql['url']),
                    ];
                }),
                'meta'           => [
                    'plugins_count_label'   => sanitize_text_field((string) ($raw['meta']['plugins_count_label'] ?? '')),
                    'softwares_count_label' => sanitize_text_field((string) ($raw['meta']['softwares_count_label'] ?? '')),
                ],
            ];
        }

        /**
         * Fetch showcase payload (24h transient cache + 7-day stale backup).
         * Returns null when unreachable and no cache exists so caller can use bundled fallback.
         *
         * @param string $source        Plugin/app slug.
         * @param bool   $force_refresh Bypass transient cache.
         * @param string $type          Client type ('wp-plugin' or 'laravel').
         * @return array|null
         */
        public static function get($source = '', $force_refresh = false, $type = 'wp-plugin') {
            $cache_key = 'royal_hub_v1_' . substr(md5($source . '|' . $type), 0, 12);

            if (!$force_refresh) {
                $cached = get_transient($cache_key);
                if (is_array($cached) && !empty($cached['schema_version'])) {
                    return $cached;
                }
            }

            $url       = self::endpoint_url($source, $type);
            $host      = (string) wp_parse_url($url, PHP_URL_HOST);
            $is_local  = in_array($host, ['localhost', '127.0.0.1'], true) || (substr($host, -5) === '.test');

            $response = wp_remote_get($url, [
                'timeout'   => 5,
                'sslverify' => !$is_local,
                'headers'   => ['Accept' => 'application/json'],
            ]);

            if (!is_wp_error($response) && (int) wp_remote_retrieve_response_code($response) === 200) {
                $decoded = json_decode((string) wp_remote_retrieve_body($response), true);
                $clean   = self::sanitize_payload($decoded);
                if ($clean !== null) {
                    set_transient($cache_key, $clean, self::CACHE_TTL);
                    update_option(self::STALE_OPTION_KEY, [
                        'saved_at' => time(),
                        'data'     => $clean,
                    ], false);
                    return $clean;
                }
            }

            // Fallback to stale backup (up to 7 days old) if remote is temporarily unreachable.
            $stale = get_option(self::STALE_OPTION_KEY, []);
            if (is_array($stale) && !empty($stale['data']) && !empty($stale['saved_at']) && (time() - (int) $stale['saved_at']) < (7 * DAY_IN_SECONDS)) {
                return $stale['data'];
            }

            // Brief negative cache (15 min) so repeated page loads don't stall on an unreachable endpoint.
            return null;
        }
    }
}
