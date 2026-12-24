<?php
/**
 * Reusable Royal Technologies About Page Renderer.
 * Drop-in companion to class-royal-hub-client.php (guarded by class_exists).
 *
 * Works cleanly inside ANY WordPress admin tab, submenu page, or standalone settings page.
 *
 * Usage:
 *   Royal_Hub_About::render([
 *       'slug'       => 'royal-carrybee',
 *       'name'       => 'Royal Carrybee',
 *       'version'    => '1.0.0',
 *       'logo_url'   => '', // optional local logo URL
 *       'plugin_url' => 'https://www.royaltechbd.com/plugins/',
 *       'license'    => 'free', // 'active', 'inactive', 'free'
 *   ]);
 */
if (!defined('ABSPATH')) {
    exit;
}

if (!class_exists('Royal_Hub_About')) {
    class Royal_Hub_About {

        /**
         * Inline Lucide-style SVG icon helper.
         *
         * @param string $name Icon key.
         * @return string
         */
        private static function icon($name) {
            static $icons = [
                'globe'        => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>',
                'code'         => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>',
                'layers'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>',
                'plug'         => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22v-5"/><path d="M9 8V2"/><path d="M15 8V2"/><path d="M18 8v5a4 4 0 0 1-4 4h-4a4 4 0 0 1-4-4V8Z"/></svg>',
                'server'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="8" rx="2"/><rect x="2" y="14" width="20" height="8" rx="2"/><line x1="6" y1="6" x2="6.01" y2="6"/><line x1="6" y1="18" x2="6.01" y2="18"/></svg>',
                'mail'         => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>',
                'trend'        => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg>',
                'phone'        => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>',
                'pin'          => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>',
                'clock'        => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>',
                'check'        => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>',
                'shield'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
                'arrowUpRight' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>',
                'copy'         => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>',
                'whatsapp'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>',
                'users'        => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
                'search'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>',
                'palette'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="13.5" cy="6.5" r=".5" fill="currentColor"/><circle cx="17.5" cy="10.5" r=".5" fill="currentColor"/><circle cx="8.5" cy="7.5" r=".5" fill="currentColor"/><circle cx="6.5" cy="12.5" r=".5" fill="currentColor"/><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 0 1 1.668-1.668h1.996c3.051 0 5.555-2.503 5.555-5.554C21.965 6.012 17.461 2 12 2z"/></svg>',
                'rocket'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"/><path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z"/></svg>',
            ];
            $svg = isset($icons[$name]) ? $icons[$name] : $icons['globe'];
            return '<span class="rhub-ico" aria-hidden="true">' . $svg . '</span>';
        }

        /**
         * Output scoped CSS once per request.
         */
        private static function print_styles() {
            static $printed = false;
            if ($printed) {
                return;
            }
            $printed = true;
            ?>
            <style id="royal-hub-about-css">
            .rhub-about{--rh-bg:#f4f7f6;--rh-card:#fff;--rh-border:#dce5e0;--rh-text:#14231c;--rh-muted:#54655d;--rh-accent:#0b6b4f;--rh-soft:#e8f5ef;--rh-ok-bg:#dcfce7;--rh-ok:#15803d;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;display:flex;flex-direction:column;gap:18px;max-width:1260px;margin:12px 0;color:var(--rh-text)}
            .rhub-about *,.rhub-about *::before,.rhub-about *::after{box-sizing:border-box}
            .rhub-ico{display:inline-flex;align-items:center;justify-content:center;flex-shrink:0}
            .rhub-ico svg{width:17px;height:17px;display:block}
            .rhub-hero{position:relative;border-radius:18px;overflow:hidden;padding:28px;color:#f4fbf8;background:linear-gradient(135deg,#072e22 0%,#0b5a45 48%,#094382 100%);box-shadow:0 18px 42px rgba(7,46,34,.2);border:1px solid rgba(255,255,255,.12)}
            .rhub-hero-bg{position:absolute;inset:0;pointer-events:none;background:radial-gradient(circle at 88% 18%,rgba(56,189,248,.34),transparent 42%),radial-gradient(circle at 12% 92%,rgba(52,211,153,.26),transparent 46%)}
            .rhub-hero-grid{position:relative;z-index:1;display:grid;grid-template-columns:minmax(0,1.55fr) minmax(250px,.85fr);gap:24px;align-items:center}
            .rhub-hero-brand{display:flex;flex-direction:column;align-items:flex-start;gap:12px;margin-bottom:14px}
            .rhub-logo-box{display:inline-flex;align-items:center;background:#fff;border-radius:12px;padding:9px 15px;box-shadow:0 8px 22px rgba(0,0,0,.18)}
            .rhub-logo-box img{height:38px;width:auto;display:block;object-fit:contain}
            .rhub-logo-fallback{font-size:18px;font-weight:800;color:#0080ff;letter-spacing:-.02em}
            .rhub-eyebrow{display:inline-flex;align-items:center;gap:7px;padding:5px 12px;border-radius:999px;background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);font-size:12px;font-weight:600;color:#e6fff5}
            .rhub-eyebrow .rhub-ico svg{width:14px;height:14px}
            .rhub-hero-content h2{color:#fff;font-size:27px;line-height:1.22;margin:0 0 10px;letter-spacing:-.02em;font-weight:800}
            .rhub-hero-content p{margin:0 0 20px;color:rgba(240,253,248,.9);font-size:14px;line-height:1.65;max-width:650px}
            .rhub-hero-actions{display:flex;gap:10px;flex-wrap:wrap}
            .rhub-btn{display:inline-flex;align-items:center;gap:8px;padding:10px 16px;border-radius:11px;font-size:13px;font-weight:700;text-decoration:none;transition:all .18s ease;border:1px solid transparent;cursor:pointer}
            .rhub-btn .rhub-ico svg{width:15px;height:15px}
            .rhub-btn.primary{background:#fff;color:#073b2c;box-shadow:0 8px 20px rgba(0,0,0,.18)}
            .rhub-btn.primary:hover{background:#e9fff6;color:#052e22;transform:translateY(-1px)}
            .rhub-btn.whatsapp{background:#16a34a;color:#fff;box-shadow:0 8px 20px rgba(22,163,74,.28)}
            .rhub-btn.whatsapp:hover{background:#15803d;color:#fff;transform:translateY(-1px)}
            .rhub-btn.ghost{background:rgba(255,255,255,.11);color:#fff;border-color:rgba(255,255,255,.26)}
            .rhub-btn.ghost:hover{background:rgba(255,255,255,.2);color:#fff;transform:translateY(-1px)}
            .rhub-btn.subtle{padding:5px 11px;font-size:12px;border-radius:8px;background:var(--rh-bg);color:var(--rh-text);border:1px solid var(--rh-border)}
            .rhub-btn.subtle:hover{border-color:var(--rh-accent);color:var(--rh-accent);background:var(--rh-soft)}
            .rhub-plugin-card{background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.22);border-radius:16px;padding:18px;backdrop-filter:blur(12px);box-shadow:0 12px 28px rgba(0,0,0,.18)}
            .rhub-plugin-badge{display:inline-block;font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.07em;padding:3px 9px;border-radius:999px;background:rgba(52,211,153,.22);color:#a7f3d0;margin-bottom:8px}
            .rhub-plugin-card h3{margin:0;color:#fff;font-size:19px;font-weight:800}
            .rhub-plugin-ver{margin:3px 0 14px;font-size:12.5px;color:rgba(255,255,255,.82)}
            .rhub-plugin-row{display:flex;justify-content:space-between;align-items:center;gap:10px;padding:8px 0;border-top:1px solid rgba(255,255,255,.14);font-size:12.5px;color:rgba(255,255,255,.86)}
            .rhub-plugin-row strong{color:#fff;font-weight:700;text-align:right}
            .rhub-pill{display:inline-block;padding:2px 9px;border-radius:999px;font-size:11px;font-weight:700;text-transform:capitalize}
            .rhub-pill.active{background:var(--rh-ok-bg);color:var(--rh-ok)}
            .rhub-pill.inactive{background:#fee2e2;color:#b91c1c}
            .rhub-pill.free{background:#dbeafe;color:#1d4ed8}.rhub-pill.pro{background:#ede9fe;color:#6d28d9}
            .rhub-plugin-link{display:inline-flex;align-items:center;justify-content:center;gap:6px;width:100%;margin-top:14px;padding:9px 12px;border-radius:10px;background:rgba(255,255,255,.16);border:1px solid rgba(255,255,255,.24);color:#fff;font-weight:700;font-size:12.5px;text-decoration:none}
            .rhub-plugin-link:hover{background:#fff;color:#073b2c}
            .rhub-promo{display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;border-radius:16px;padding:16px 20px;background:linear-gradient(120deg,#0f172a 0%,#0b5a45 100%);color:#f8fafc;border:1px solid rgba(52,211,153,.35);box-shadow:0 10px 28px rgba(7,46,34,.16)}
            .rhub-promo-main{flex:1;min-width:220px}
            .rhub-promo-badge{display:inline-block;font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;padding:3px 9px;border-radius:999px;background:rgba(52,211,153,.22);color:#a7f3d0;margin-bottom:6px}
            .rhub-promo h4{margin:0 0 4px;font-size:16px;font-weight:800;color:#fff}
            .rhub-promo p{margin:0;font-size:13px;color:rgba(241,245,249,.86)}
            .rhub-promo img{max-height:72px;width:auto;border-radius:10px;object-fit:cover}
            .rhub-stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px}
            .rhub-stat{background:var(--rh-card);border:1px solid var(--rh-border);border-radius:14px;padding:18px 20px;box-shadow:0 4px 16px rgba(20,40,30,.04);transition:all .18s ease}
            .rhub-stat:hover{transform:translateY(-2px);border-color:var(--rh-accent)}
            .rhub-stat-num{font-size:30px;font-weight:800;line-height:1.05;color:var(--rh-accent);letter-spacing:-.02em}
            .rhub-stat-lbl{margin-top:6px;font-size:12.5px;color:var(--rh-muted);font-weight:600}
            .rhub-split{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}
            .rhub-panel{background:var(--rh-card);border:1px solid var(--rh-border);border-radius:16px;padding:20px 22px;box-shadow:0 4px 16px rgba(20,40,30,.04)}
            .rhub-panel p{margin:0 0 12px;font-size:13.5px;line-height:1.68;color:var(--rh-muted)}
            .rhub-panel-head{display:flex;align-items:center;gap:10px;margin-bottom:14px}
            .rhub-panel-head.between{justify-content:space-between}
            .rhub-panel-title{display:flex;align-items:center;gap:10px}
            .rhub-panel-head>.rhub-ico,.rhub-panel-title>.rhub-ico{width:34px;height:34px;border-radius:10px;background:var(--rh-soft);color:var(--rh-accent)}
            .rhub-panel-head h3{margin:0;font-size:16.5px;font-weight:750;color:var(--rh-text)}
            .rhub-textlink{display:inline-flex;align-items:center;gap:4px;font-size:12.5px;font-weight:700;color:var(--rh-accent);text-decoration:none}
            .rhub-textlink:hover{text-decoration:underline}
            .rhub-tags{display:flex;flex-wrap:wrap;gap:7px;margin-top:14px}
            .rhub-tags span{font-size:11.5px;font-weight:650;padding:4px 10px;border-radius:999px;background:var(--rh-soft);color:var(--rh-accent);border:1px solid var(--rh-border)}
            .rhub-check-list{list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:10px}
            .rhub-check-list li{display:flex;align-items:flex-start;gap:10px;font-size:13.5px;line-height:1.5;color:var(--rh-text)}
            .rhub-check-list .rhub-ico{width:20px;height:20px;border-radius:999px;background:var(--rh-ok-bg);color:var(--rh-ok);margin-top:1px}
            .rhub-check-list .rhub-ico svg{width:12px;height:12px}
            .rhub-sec-head{display:flex;justify-content:space-between;align-items:flex-end;gap:12px;flex-wrap:wrap;margin-bottom:14px}
            .rhub-sec-head h3{margin:0;font-size:18px;font-weight:800;color:var(--rh-text)}
            .rhub-sec-head p{margin:4px 0 0;font-size:13px;color:var(--rh-muted)}
            .rhub-services{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}
            .rhub-svc{display:flex;flex-direction:column;background:var(--rh-card);border:1px solid var(--rh-border);border-radius:16px;padding:18px;text-decoration:none;color:var(--rh-text);box-shadow:0 4px 14px rgba(20,40,30,.04);transition:all .18s ease}
            .rhub-svc:hover{transform:translateY(-3px);border-color:var(--rh-accent);color:var(--rh-text)}
            .rhub-svc-top{display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:12px}
            .rhub-svc-ico{width:40px;height:40px;border-radius:12px;background:linear-gradient(135deg,var(--rh-soft),rgba(0,128,255,.1));color:var(--rh-accent);display:grid;place-items:center}
            .rhub-svc-tag{font-size:11px;font-weight:700;padding:3px 9px;border-radius:999px;background:var(--rh-bg);color:var(--rh-muted);border:1px solid var(--rh-border)}
            .rhub-svc h4{margin:0 0 6px;font-size:15.5px;font-weight:750;color:var(--rh-text)}
            .rhub-svc p{margin:0 0 14px;font-size:13px;line-height:1.58;color:var(--rh-muted);flex:1}
            .rhub-svc-more{display:inline-flex;align-items:center;gap:5px;font-size:12.5px;font-weight:700;color:var(--rh-accent)}
            .rhub-svc-more .rhub-ico svg{width:14px;height:14px}
            .rhub-prod-list{display:flex;flex-direction:column;gap:8px}
            .rhub-prod{padding:11px 13px;border-radius:11px;background:var(--rh-bg);border:1px solid var(--rh-border)}
            .rhub-prod.current{background:var(--rh-soft);border-color:var(--rh-accent)}
            .rhub-prod strong{display:flex;align-items:center;gap:8px;font-size:13.5px;color:var(--rh-text)}
            .rhub-prod strong a{color:inherit;text-decoration:none}
            .rhub-prod strong a:hover{color:var(--rh-accent)}
            .rhub-prod span{display:block;font-size:12px;color:var(--rh-muted);margin-top:2px}
            .rhub-posts{display:flex;flex-direction:column;gap:8px}
            .rhub-post{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:10px 13px;border-radius:11px;background:var(--rh-bg);border:1px solid var(--rh-border);text-decoration:none;color:var(--rh-text)}
            .rhub-post:hover{border-color:var(--rh-accent);color:var(--rh-accent)}
            .rhub-post strong{font-size:13.5px;font-weight:650}
            .rhub-post span{font-size:11.5px;color:var(--rh-muted);white-space:nowrap}
            .rhub-process{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px}
            .rhub-step{background:var(--rh-bg);border:1px solid var(--rh-border);border-radius:14px;padding:16px}
            .rhub-step-top{display:flex;justify-content:space-between;align-items:center;margin-bottom:10px}
            .rhub-step-ico{width:36px;height:36px;border-radius:10px;background:var(--rh-card);border:1px solid var(--rh-border);color:var(--rh-accent);display:grid;place-items:center}
            .rhub-step-num{font-size:20px;font-weight:800;color:var(--rh-border)}
            .rhub-step h4{margin:0 0 4px;font-size:14.5px;font-weight:750;color:var(--rh-text)}
            .rhub-step p{margin:0;font-size:12.5px;line-height:1.5;color:var(--rh-muted)}
            .rhub-team{display:flex;flex-direction:column;gap:10px;margin-bottom:14px}
            .rhub-member{display:flex;align-items:center;gap:12px;padding:11px 13px;border-radius:12px;background:var(--rh-bg);border:1px solid var(--rh-border)}
            .rhub-avatar{width:42px;height:42px;border-radius:12px;color:#fff;font-weight:800;font-size:14px;display:grid;place-items:center;flex-shrink:0}
            .rhub-member strong{display:block;font-size:14px;color:var(--rh-text)}
            .rhub-member span{display:block;font-size:12.5px;color:var(--rh-muted);margin-top:1px}
            .rhub-note{padding:12px 14px;border-radius:12px;background:var(--rh-soft);border:1px solid var(--rh-border)}
            .rhub-note strong{display:block;font-size:12.5px;color:var(--rh-accent);margin-bottom:4px}
            .rhub-note p{margin:0;font-size:12.5px;line-height:1.55;color:var(--rh-text)}
            .rhub-contact-list{display:flex;flex-direction:column;gap:10px}
            .rhub-contact-row{display:flex;align-items:center;gap:12px;padding:11px 13px;border-radius:12px;background:var(--rh-bg);border:1px solid var(--rh-border)}
            .rhub-contact-row>.rhub-ico{width:34px;height:34px;border-radius:10px;background:var(--rh-card);border:1px solid var(--rh-border);color:var(--rh-accent)}
            .rhub-contact-row>div{flex:1;min-width:0}
            .rhub-contact-row small{display:block;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.04em;color:var(--rh-muted)}
            .rhub-contact-row strong,.rhub-contact-row a{display:block;font-size:13.5px;font-weight:650;color:var(--rh-text);text-decoration:none;word-break:break-word;margin-top:1px}
            .rhub-copy{width:32px;height:32px;border-radius:9px;border:1px solid var(--rh-border);background:var(--rh-card);color:var(--rh-muted);display:grid;place-items:center;cursor:pointer;flex-shrink:0}
            .rhub-copy:hover{border-color:var(--rh-accent);color:var(--rh-accent);background:var(--rh-soft)}
            .rhub-copy .rhub-ico svg{width:15px;height:15px}
            .rhub-socials{display:flex;flex-wrap:wrap;gap:8px;margin-top:14px}
            .rhub-socials a{font-size:12.5px;font-weight:700;padding:7px 13px;border-radius:999px;background:var(--rh-soft);color:var(--rh-accent);border:1px solid var(--rh-border);text-decoration:none}
            .rhub-socials a:hover{background:var(--rh-accent);color:#fff;border-color:var(--rh-accent)}
            .rhub-footer{background:var(--rh-card);border:1px solid var(--rh-border);border-radius:16px;padding:16px 20px;display:flex;flex-direction:column;gap:12px}
            .rhub-qlinks{display:flex;flex-wrap:wrap;gap:7px}
            .rhub-qlinks a{font-size:12px;font-weight:650;padding:5px 11px;border-radius:999px;background:var(--rh-bg);border:1px solid var(--rh-border);color:var(--rh-muted);text-decoration:none}
            .rhub-qlinks a:hover{border-color:var(--rh-accent);color:var(--rh-accent);background:var(--rh-soft)}
            .rhub-copyline{display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;padding-top:10px;border-top:1px solid var(--rh-border);font-size:12px;color:var(--rh-muted)}
            @media(max-width:1024px){.rhub-hero-grid,.rhub-split{grid-template-columns:1fr}.rhub-services{grid-template-columns:repeat(2,minmax(0,1fr))}.rhub-stats,.rhub-process{grid-template-columns:repeat(2,minmax(0,1fr))}}
            @media(max-width:600px){.rhub-services,.rhub-stats,.rhub-process{grid-template-columns:1fr}.rhub-hero{padding:20px}}
            </style>
            <?php
        }

        /**
         * Render the Hub-powered About page HTML directly.
         *
         * @param array<string, mixed> $args Plugin metadata.
         */
        public static function render($args = []) {
            $slug       = sanitize_key((string) ($args['slug'] ?? 'royal-plugin'));
            $name       = sanitize_text_field((string) ($args['name'] ?? 'Royal Plugin'));
            $version    = sanitize_text_field((string) ($args['version'] ?? '1.0'));
            $plugin_url = esc_url_raw((string) ($args['plugin_url'] ?? 'https://www.royaltechbd.com/plugins/'));
            $license    = sanitize_key((string) ($args['license'] ?? 'free'));
            $local_logo = esc_url_raw((string) ($args['logo_url'] ?? ''));

            $force = false;
            if (isset($_GET['rhub_refresh']) && $_GET['rhub_refresh'] === '1' && current_user_can('manage_options')) {
                $nonce = isset($_GET['_rhub_nonce']) ? sanitize_text_field(wp_unslash($_GET['_rhub_nonce'])) : '';
                if ($nonce && wp_verify_nonce($nonce, 'rhub_refresh_' . $slug)) {
                    $force = true;
                }
            }

            $hub = class_exists('Royal_Hub_Client') ? Royal_Hub_Client::get($slug, $force, 'wp-plugin') : null;
            if (!is_array($hub)) {
                $hub = [];
            }

            $comp     = isset($hub['company']) && is_array($hub['company']) ? $hub['company'] : [];
            $contact  = isset($hub['contact']) && is_array($hub['contact']) ? $hub['contact'] : [];
            $socials  = isset($contact['socials']) && is_array($contact['socials']) ? $contact['socials'] : [];

            $comp_name     = $comp['name'] ?? 'Royal Technologies';
            $est_year      = !empty($comp['established_year']) ? (int) $comp['established_year'] : 2008;
            $tagline       = !empty($comp['tagline']) ? $comp['tagline'] : 'Your Trusted IT Partner';
            $hero_desc     = !empty($comp['description']) ? $comp['description'] : 'Royal Technologies is a complete System Integration house specializing in Web Design, Custom Software, WordPress Plugins, Domain & Next-Generation Hosting, Email, SEO, IT Consulting, and dedicated support services since 2008.';
            $website_url   = !empty($comp['website_url']) ? $comp['website_url'] : 'https://www.royaltechbd.com/';
            $logo_url      = $local_logo !== '' ? $local_logo : (!empty($comp['logo_url']) ? $comp['logo_url'] : '');
            $whatsapp_url  = !empty($contact['whatsapp_url']) ? $contact['whatsapp_url'] : 'https://wa.me/8801552333272';
            $phone_text    = !empty($contact['phone']) ? $contact['phone'] : '+8801552333272';
            $email_text    = !empty($contact['email']) ? $contact['email'] : 'info@royaltechbd.com';
            $address_text  = !empty($contact['address']) ? $contact['address'] : 'Royal House, D-408, Housing Estate, Kushtia, Bangladesh';
            $support_hours = !empty($contact['support_hours']) ? $contact['support_hours'] : 'Saturday – Thursday: 10:00 AM – 6:00 PM';
            $support_short = !empty($contact['support_hours_short']) ? $contact['support_hours_short'] : 'Sat–Thu, 10am–6pm';

            $plugins_lbl   = !empty($hub['meta']['plugins_count_label']) ? $hub['meta']['plugins_count_label'] : '26+';
            $softwares_lbl = !empty($hub['meta']['softwares_count_label']) ? $hub['meta']['softwares_count_label'] : '13+';

            $stats = !empty($hub['stats']) ? $hub['stats'] : [
                ['num' => max(1, (int) date('Y') - $est_year) . '+', 'label' => 'Years Experience'],
                ['num' => '500+', 'label' => 'Satisfied Clients'],
                ['num' => '26+',  'label' => 'WordPress Plugins'],
                ['num' => '13+',  'label' => 'Laravel Software Suites'],
            ];

            $services = !empty($hub['services']) ? $hub['services'] : [
                ['ico' => 'code',   'title' => 'Web & Theme Development',     'desc' => 'Responsive corporate websites, custom web apps, and functional themes tailored to your brand.', 'url' => 'https://www.royaltechbd.com/services/',  'tag' => 'Web Solutions'],
                ['ico' => 'layers', 'title' => 'Custom Software & ERP',       'desc' => 'Enterprise Laravel systems for ERP, POS, School, Healthcare, Accounting, and Legal Tech.',      'url' => 'https://www.royaltechbd.com/softwares/', 'tag' => 'Laravel Suites'],
                ['ico' => 'plug',   'title' => 'WordPress Plugins',           'desc' => 'Production-tested plugins for automation, edge security, CRM, WooCommerce, and media.',         'url' => 'https://www.royaltechbd.com/plugins/',   'tag' => $plugins_lbl . ' Plugins'],
                ['ico' => 'server', 'title' => 'Domain & Web Hosting',        'desc' => 'High-speed CyberPanel & cPanel hosting with free SSL in Germany, USA & Singapore.',            'url' => 'https://www.royaltechbd.com/hosting/',   'tag' => 'Free SSL & Migration'],
                ['ico' => 'mail',   'title' => 'Business Email Hosting',      'desc' => 'Reliable, professional domain email hosting built for business communication.',                'url' => 'https://www.royaltechbd.com/email/',     'tag' => 'Enterprise Email'],
                ['ico' => 'trend',  'title' => 'Marketing, SEO & IT Support', 'desc' => 'Facebook marketing, SEO, office networking, IT consulting, and dedicated support.',            'url' => 'https://www.royaltechbd.com/services/',  'tag' => 'Dedicated Support'],
            ];

            $plugins_list = !empty($hub['plugins']) ? $hub['plugins'] : [
                ['slug' => 'royal-post2social',  'name' => 'Royal Post2Social',  'desc' => 'Auto-publish to 7+ social platforms',        'url' => 'https://www.royaltechbd.com/plugins/'],
                ['slug' => 'royal-lead-manager', 'name' => 'Royal Lead Manager', 'desc' => 'CRM, WhatsApp batch & follow-ups',           'url' => 'https://www.royaltechbd.com/plugins/'],
                ['slug' => 'royal-woo2pdf',      'name' => 'Royal Woo2PDF',      'desc' => 'Printable PDF catalogs with Bangla support', 'url' => 'https://www.royaltechbd.com/plugins/'],
                ['slug' => 'royal-wp2buffer',    'name' => 'Royal WP2Buffer',    'desc' => 'Buffer automation & scheduling',             'url' => 'https://www.royaltechbd.com/plugins/'],
                ['slug' => 'royal-sentinel',     'name' => 'Royal Sentinel',     'desc' => 'Edge security & protection',                 'url' => 'https://www.royaltechbd.com/plugins/'],
                ['slug' => 'royal-news-pilot',   'name' => 'Royal News Pilot',   'desc' => 'AI News Automation & Facebook publishing',   'url' => 'https://www.royaltechbd.com/plugins/royal-news-pilot/'],
            ];

            $softwares_list = !empty($hub['softwares']) ? $hub['softwares'] : [
                ['name' => 'Biz Suite Starter', 'desc' => 'All-in-one ERP, BOM, payroll & double-entry accounts', 'url' => 'https://www.royaltechbd.com/softwares/'],
                ['name' => 'DoctorRxPro',       'desc' => 'AI digital prescriptions with 31,000+ drugs',          'url' => 'https://www.royaltechbd.com/softwares/'],
                ['name' => 'EduPark',           'desc' => 'School ERP, attendance & bKash/Nagad fees',            'url' => 'https://www.royaltechbd.com/softwares/'],
                ['name' => 'POS & Inventory',   'desc' => 'Barcode, multi-store sales & billing',                 'url' => 'https://www.royaltechbd.com/softwares/'],
                ['name' => 'Legal ERP',         'desc' => 'Law firm cases, diary & hearing alerts',               'url' => 'https://www.royaltechbd.com/softwares/'],
            ];

            $team = !empty($hub['team']) ? $hub['team'] : [
                ['initials' => 'MA', 'name' => 'S M Mehdi Akram', 'role' => 'CEO & Director',               'color' => 'linear-gradient(135deg,#0080ff,#0050b3)'],
                ['initials' => 'MR', 'name' => 'Md Masud Rana',   'role' => 'Operations & Support Manager', 'color' => 'linear-gradient(135deg,#0b6b4f,#084c38)'],
                ['initials' => 'MH', 'name' => 'Md Mehedi Hasan', 'role' => 'Lead Developer',               'color' => 'linear-gradient(135deg,#5636d1,#341f97)'],
            ];

            $quick_links = !empty($hub['quick_links']) ? $hub['quick_links'] : [
                ['label' => 'Home',          'url' => 'https://www.royaltechbd.com/'],
                ['label' => 'About Us',      'url' => 'https://www.royaltechbd.com/about-us/'],
                ['label' => 'Services',      'url' => 'https://www.royaltechbd.com/services/'],
                ['label' => 'Softwares',     'url' => 'https://www.royaltechbd.com/softwares/'],
                ['label' => 'Plugins',       'url' => 'https://www.royaltechbd.com/plugins/'],
                ['label' => 'Hosting',       'url' => 'https://www.royaltechbd.com/hosting/'],
                ['label' => 'Email Hosting', 'url' => 'https://www.royaltechbd.com/email/'],
                ['label' => 'Portfolio',     'url' => 'https://www.royaltechbd.com/portfolio/'],
                ['label' => 'Training',      'url' => 'https://www.royaltechbd.com/training/'],
                ['label' => 'Free Tools',    'url' => 'https://www.royaltechbd.com/free-tools/'],
                ['label' => 'Blog',          'url' => 'https://www.royaltechbd.com/blog/'],
                ['label' => 'Contact Us',    'url' => 'https://www.royaltechbd.com/contact-us/'],
            ];

            $refresh_url = wp_nonce_url(add_query_arg('rhub_refresh', '1'), 'rhub_refresh_' . $slug, '_rhub_nonce');
            $slug_cmp    = preg_replace('/[^a-z0-9]/', '', strtolower($slug));

            self::print_styles();
            ?>
            <div class="rhub-about">
                <!-- Hero -->
                <section class="rhub-hero">
                    <div class="rhub-hero-bg"></div>
                    <div class="rhub-hero-grid">
                        <div class="rhub-hero-content">
                            <div class="rhub-hero-brand">
                                <div class="rhub-logo-box">
                                    <?php if ($logo_url !== '') : ?>
                                        <img src="<?php echo esc_url($logo_url); ?>" alt="<?php echo esc_attr($comp_name); ?>" onerror="this.style.display='none';this.nextElementSibling.style.display='inline-flex';">
                                        <span class="rhub-logo-fallback" style="display:none"><?php echo esc_html($comp_name); ?></span>
                                    <?php else : ?>
                                        <span class="rhub-logo-fallback"><?php echo esc_html($comp_name); ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="rhub-eyebrow"><?php echo self::icon('shield'); ?><span><?php echo esc_html($comp_name . ' · Established ' . $est_year); ?></span></div>
                            </div>
                            <h2><?php echo esc_html($tagline); ?></h2>
                            <p><?php echo esc_html($hero_desc); ?></p>
                            <div class="rhub-hero-actions">
                                <a class="rhub-btn primary" href="<?php echo esc_url($website_url); ?>" target="_blank" rel="noopener"><?php echo self::icon('globe'); ?><span>Visit Website</span><?php echo self::icon('arrowUpRight'); ?></a>
                                <a class="rhub-btn whatsapp" href="<?php echo esc_url($whatsapp_url); ?>" target="_blank" rel="noopener"><?php echo self::icon('whatsapp'); ?><span>WhatsApp Support</span></a>
                                <a class="rhub-btn ghost" href="https://www.royaltechbd.com/plugins/" target="_blank" rel="noopener"><?php echo self::icon('plug'); ?><span>Explore Plugins</span></a>
                            </div>
                        </div>
                        <div>
                            <div class="rhub-plugin-card">
                                <div class="rhub-plugin-badge">Current Plugin</div>
                                <h3><?php echo esc_html($name); ?></h3>
                                <p class="rhub-plugin-ver">Version <strong>v<?php echo esc_html($version); ?></strong></p>
                                <div class="rhub-plugin-row"><span>Edition</span><span class="rhub-pill <?php echo esc_attr($license === 'active' ? 'active' : ($license === 'inactive' ? 'inactive' : ($license === 'pro' ? 'pro' : 'free'))); ?>"><?php echo esc_html($license); ?></span></div>
                                <div class="rhub-plugin-row"><span>Support</span><strong><?php echo esc_html($support_short); ?></strong></div>
                                <div class="rhub-plugin-row"><span>Author</span><strong><?php echo esc_html($comp_name); ?></strong></div>
                                <a class="rhub-plugin-link" href="<?php echo esc_url($plugin_url); ?>" target="_blank" rel="noopener">View Plugin Page <?php echo self::icon('arrowUpRight'); ?></a>
                            </div>
                        </div>
                    </div>
                </section>

                <?php if (!empty($hub['promo_banners'][0])) : $promo = $hub['promo_banners'][0]; ?>
                    <section class="rhub-promo">
                        <?php if (!empty($promo['image_url'])) : ?>
                            <img src="<?php echo esc_url($promo['image_url']); ?>" alt="<?php echo esc_attr($promo['title']); ?>">
                        <?php endif; ?>
                        <div class="rhub-promo-main">
                            <?php if (!empty($promo['badge'])) : ?><span class="rhub-promo-badge"><?php echo esc_html($promo['badge']); ?></span><?php endif; ?>
                            <h4><?php echo esc_html($promo['title']); ?></h4>
                            <?php if (!empty($promo['subtitle'])) : ?><p><?php echo esc_html($promo['subtitle']); ?></p><?php endif; ?>
                        </div>
                        <?php if (!empty($promo['cta_url'])) : ?>
                            <a class="rhub-btn primary" href="<?php echo esc_url($promo['cta_url']); ?>" target="_blank" rel="noopener"><span><?php echo esc_html($promo['cta_text'] ?: 'Learn More'); ?></span><?php echo self::icon('arrowUpRight'); ?></a>
                        <?php endif; ?>
                    </section>
                <?php endif; ?>

                <!-- Stats -->
                <section class="rhub-stats">
                    <?php foreach ($stats as $st) : ?>
                        <div class="rhub-stat">
                            <div class="rhub-stat-num"><?php echo esc_html((string) ($st['num'] ?? '')); ?></div>
                            <div class="rhub-stat-lbl"><?php echo esc_html((string) ($st['label'] ?? '')); ?></div>
                        </div>
                    <?php endforeach; ?>
                </section>

                <!-- Who We Are + Why Choose Us -->
                <section class="rhub-split">
                    <div class="rhub-panel">
                        <div class="rhub-panel-head"><?php echo self::icon('users'); ?><h3>Who We Are</h3></div>
                        <p>Royal Technologies is a System Integration house covering Web Design, Web Hosting, Domain Registration, Email Marketing, Web Display Advertising, SEO, Office Networking, IT Consulting, Corporate Branding, Remote or Telephone Support, and Software Development.</p>
                        <p>The key to our success has been our dedication to support-services. Our customers are our partners in success, and years of trusted performance speak for us.</p>
                        <div class="rhub-tags">
                            <span>System Integration</span><span>Laravel ERP</span><span>WordPress Plugins</span><span>CyberPanel &amp; cPanel</span><span>30-Day Guarantee</span><span>Free SSL</span>
                        </div>
                    </div>
                    <div class="rhub-panel">
                        <div class="rhub-panel-head"><?php echo self::icon('check'); ?><h3>Why Choose Us</h3></div>
                        <ul class="rhub-check-list">
                            <li><?php echo self::icon('check'); ?><span>Passed the test of time with proven experience since <?php echo esc_html((string) $est_year); ?>.</span></li>
                            <li><?php echo self::icon('check'); ?><span>Complete IT company ready to supply, install, and support at any level.</span></li>
                            <li><?php echo self::icon('check'); ?><span>High-spirited team of IT professionals with clear vision and goals.</span></li>
                            <li><?php echo self::icon('check'); ?><span>Solid customer base with global establishment networks.</span></li>
                            <li><?php echo self::icon('check'); ?><span>Renowned as one of the best support-service IT companies in the country.</span></li>
                            <li><?php echo self::icon('check'); ?><span>Lives up to commitments with skill, trust, and professionalism.</span></li>
                        </ul>
                    </div>
                </section>

                <!-- Core Services -->
                <section>
                    <div class="rhub-sec-head">
                        <div><h3>Core Services &amp; Solutions</h3><p>From web platforms and custom ERP software to next-gen hosting and digital growth.</p></div>
                        <a class="rhub-btn subtle" href="https://www.royaltechbd.com/services/" target="_blank" rel="noopener">All Services <?php echo self::icon('arrowUpRight'); ?></a>
                    </div>
                    <div class="rhub-services">
                        <?php foreach ($services as $sv) : ?>
                            <a class="rhub-svc" href="<?php echo esc_url($sv['url'] ?? 'https://www.royaltechbd.com/services/'); ?>" target="_blank" rel="noopener">
                                <div class="rhub-svc-top"><div class="rhub-svc-ico"><?php echo self::icon($sv['ico'] ?? 'globe'); ?></div><span class="rhub-svc-tag"><?php echo esc_html($sv['tag'] ?? ''); ?></span></div>
                                <h4><?php echo esc_html($sv['title'] ?? ''); ?></h4>
                                <p><?php echo esc_html($sv['desc'] ?? ''); ?></p>
                                <span class="rhub-svc-more">Learn more <?php echo self::icon('arrowUpRight'); ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </section>

                <!-- Plugins & Softwares -->
                <section class="rhub-split">
                    <div class="rhub-panel">
                        <div class="rhub-panel-head between">
                            <div class="rhub-panel-title"><?php echo self::icon('plug'); ?><h3>Featured WordPress Plugins</h3></div>
                            <a class="rhub-textlink" href="https://www.royaltechbd.com/plugins/" target="_blank" rel="noopener">View <?php echo esc_html($plugins_lbl); ?> <?php echo self::icon('arrowUpRight'); ?></a>
                        </div>
                        <div class="rhub-prod-list">
                            <?php foreach ($plugins_list as $pr) :
                                $pcmp = preg_replace('/[^a-z0-9]/', '', strtolower((string) ($pr['slug'] ?? ($pr['name'] ?? ''))));
                                $is_active = !empty($pr['is_current']) || ($slug_cmp !== '' && $pcmp !== '' && ($pcmp === $slug_cmp || strpos($pcmp, $slug_cmp) !== false || strpos($slug_cmp, $pcmp) !== false));
                            ?>
                                <div class="rhub-prod <?php echo $is_active ? 'current' : ''; ?>">
                                    <div>
                                        <strong>
                                            <?php if (!empty($pr['url'])) : ?><a href="<?php echo esc_url($pr['url']); ?>" target="_blank" rel="noopener"><?php echo esc_html($pr['name'] ?? ''); ?></a><?php else : echo esc_html($pr['name'] ?? ''); endif; ?>
                                            <?php if ($is_active) : ?><span class="rhub-pill active">Active</span><?php endif; ?>
                                        </strong>
                                        <span><?php echo esc_html($pr['desc'] ?? ''); ?></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="rhub-panel">
                        <div class="rhub-panel-head between">
                            <div class="rhub-panel-title"><?php echo self::icon('layers'); ?><h3>Enterprise Laravel Softwares</h3></div>
                            <a class="rhub-textlink" href="https://www.royaltechbd.com/softwares/" target="_blank" rel="noopener">View <?php echo esc_html($softwares_lbl); ?> <?php echo self::icon('arrowUpRight'); ?></a>
                        </div>
                        <div class="rhub-prod-list">
                            <?php foreach ($softwares_list as $sw) : ?>
                                <div class="rhub-prod">
                                    <div>
                                        <strong><?php if (!empty($sw['url'])) : ?><a href="<?php echo esc_url($sw['url']); ?>" target="_blank" rel="noopener"><?php echo esc_html($sw['name'] ?? ''); ?></a><?php else : echo esc_html($sw['name'] ?? ''); endif; ?></strong>
                                        <span><?php echo esc_html($sw['desc'] ?? ''); ?></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </section>

                <?php if (!empty($hub['latest_posts'])) : ?>
                    <section class="rhub-panel">
                        <div class="rhub-panel-head between">
                            <div class="rhub-panel-title"><?php echo self::icon('globe'); ?><h3>Latest Plugin Updates &amp; News</h3></div>
                            <a class="rhub-textlink" href="https://www.royaltechbd.com/blog/" target="_blank" rel="noopener">Visit Blog <?php echo self::icon('arrowUpRight'); ?></a>
                        </div>
                        <div class="rhub-posts">
                            <?php foreach ($hub['latest_posts'] as $lp) : ?>
                                <a class="rhub-post" href="<?php echo esc_url($lp['url']); ?>" target="_blank" rel="noopener">
                                    <strong><?php echo esc_html($lp['title']); ?></strong>
                                    <span><?php echo esc_html($lp['date'] ?? ''); ?></span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </section>
                <?php endif; ?>

                <!-- Process -->
                <section class="rhub-panel">
                    <div class="rhub-sec-head"><div><h3>Our Process</h3><p>Four structured phases from idea discovery to launch and ongoing support.</p></div></div>
                    <div class="rhub-process">
                        <div class="rhub-step"><div class="rhub-step-top"><div class="rhub-step-ico"><?php echo self::icon('search'); ?></div><span class="rhub-step-num">01</span></div><h4>Research</h4><p>Understanding business goals &amp; requirements</p></div>
                        <div class="rhub-step"><div class="rhub-step-top"><div class="rhub-step-ico"><?php echo self::icon('palette'); ?></div><span class="rhub-step-num">02</span></div><h4>Design</h4><p>Modern UI/UX &amp; clean system architecture</p></div>
                        <div class="rhub-step"><div class="rhub-step-top"><div class="rhub-step-ico"><?php echo self::icon('code'); ?></div><span class="rhub-step-num">03</span></div><h4>Develop</h4><p>Secure, fast &amp; scalable implementation</p></div>
                        <div class="rhub-step"><div class="rhub-step-top"><div class="rhub-step-ico"><?php echo self::icon('rocket'); ?></div><span class="rhub-step-num">04</span></div><h4>Delivery</h4><p>Launch, onboarding &amp; dedicated support</p></div>
                    </div>
                </section>

                <!-- Leadership + Contact -->
                <section class="rhub-split">
                    <div class="rhub-panel">
                        <div class="rhub-panel-head"><?php echo self::icon('users'); ?><h3>Leadership Team</h3></div>
                        <div class="rhub-team">
                            <?php foreach ($team as $tm) : ?>
                                <div class="rhub-member">
                                    <div class="rhub-avatar" style="background:<?php echo esc_attr($tm['color'] ?? 'linear-gradient(135deg,#0b6b4f,#084c38)'); ?>"><?php echo esc_html($tm['initials'] ?? 'RT'); ?></div>
                                    <div><strong><?php echo esc_html($tm['name'] ?? ''); ?></strong><span><?php echo esc_html($tm['role'] ?? ''); ?></span></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="rhub-note">
                            <strong>Server Locations &amp; Guarantee</strong>
                            <p>Servers in Germany, USA &amp; Singapore. Free migration, free standard SSL, and 30-day satisfaction guarantee.</p>
                        </div>
                    </div>
                    <div class="rhub-panel">
                        <div class="rhub-panel-head"><?php echo self::icon('pin'); ?><h3>Contact &amp; Office</h3></div>
                        <div class="rhub-contact-list">
                            <div class="rhub-contact-row">
                                <?php echo self::icon('pin'); ?>
                                <div><small>Office Address</small><strong><?php echo esc_html($address_text); ?></strong></div>
                                <button type="button" class="rhub-copy" title="Copy" onclick="if(navigator.clipboard){navigator.clipboard.writeText(this.dataset.v);}this.style.opacity='.5';setTimeout(()=>this.style.opacity='1',700);" data-v="<?php echo esc_attr($address_text); ?>"><?php echo self::icon('copy'); ?></button>
                            </div>
                            <div class="rhub-contact-row">
                                <?php echo self::icon('phone'); ?>
                                <div><small>Phone / WhatsApp</small><a href="tel:<?php echo esc_attr(preg_replace('/[^+0-9]/', '', $phone_text)); ?>"><?php echo esc_html($phone_text); ?></a></div>
                                <button type="button" class="rhub-copy" title="Copy" onclick="if(navigator.clipboard){navigator.clipboard.writeText(this.dataset.v);}this.style.opacity='.5';setTimeout(()=>this.style.opacity='1',700);" data-v="<?php echo esc_attr($phone_text); ?>"><?php echo self::icon('copy'); ?></button>
                            </div>
                            <div class="rhub-contact-row">
                                <?php echo self::icon('mail'); ?>
                                <div><small>Email</small><a href="mailto:<?php echo esc_attr($email_text); ?>"><?php echo esc_html($email_text); ?></a></div>
                                <button type="button" class="rhub-copy" title="Copy" onclick="if(navigator.clipboard){navigator.clipboard.writeText(this.dataset.v);}this.style.opacity='.5';setTimeout(()=>this.style.opacity='1',700);" data-v="<?php echo esc_attr($email_text); ?>"><?php echo self::icon('copy'); ?></button>
                            </div>
                            <div class="rhub-contact-row">
                                <?php echo self::icon('clock'); ?>
                                <div><small>Support Hours</small><strong><?php echo esc_html($support_hours); ?></strong></div>
                            </div>
                        </div>
                        <div class="rhub-socials">
                            <a href="<?php echo esc_url($socials['contact'] ?? 'https://www.royaltechbd.com/contact-us/'); ?>" target="_blank" rel="noopener">Contact Page</a>
                            <a href="<?php echo esc_url($socials['facebook'] ?? 'https://www.facebook.com/RoyalTechnologies'); ?>" target="_blank" rel="noopener">Facebook</a>
                            <a href="<?php echo esc_url($socials['linkedin'] ?? 'https://www.linkedin.com/company/royal-technologies'); ?>" target="_blank" rel="noopener">LinkedIn</a>
                        </div>
                    </div>
                </section>

                <!-- Footer -->
                <section class="rhub-footer">
                    <div class="rhub-qlinks">
                        <?php foreach ($quick_links as $ql) : ?>
                            <a href="<?php echo esc_url($ql['url']); ?>" target="_blank" rel="noopener"><?php echo esc_html($ql['label']); ?></a>
                        <?php endforeach; ?>
                    </div>
                    <div class="rhub-copyline">
                        <span>Copyright &copy; <?php echo esc_html((string) $est_year); ?>–<?php echo esc_html((string) date('Y')); ?> <a href="<?php echo esc_url($website_url); ?>" target="_blank" rel="noopener"><?php echo esc_html($comp_name); ?></a>. All rights reserved.</span>
                        <span style="display:inline-flex;align-items:center;gap:8px;">
                            <a class="rhub-btn subtle" href="<?php echo esc_url($refresh_url); ?>"><?php echo !empty($hub) ? 'Sync Latest' : 'Refresh Live Info'; ?></a>
                            <span><?php echo esc_html($name . ' v' . $version); ?></span>
                        </span>
                    </div>
                </section>
            </div>
            <?php
        }
    }
}
