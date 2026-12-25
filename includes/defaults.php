<?php
/**
 * Booyah Esports — Default Settings
 * These are the out-of-the-box values. Everything here can be
 * changed later from the Admin Panel (Settings / Modes / Media).
 * Nothing here is invented statistics — empty values stay empty
 * on the website instead of showing made-up data.
 */

function booyah_default_settings()
{
    return array(
        'siteName'      => 'Booyah Esports',
        'shortName'     => 'Booyah',
        'tagline'       => 'Competitive mobile esports tournaments, all in one app.',
        'baseUrl'       => '', // auto-detected at runtime; set only behind proxies/CDN

        'heroBadge'     => 'Official Website · Booyah Esports App',
        'heroTitle1'    => 'PLAY HARD.',
        'heroTitle2'    => 'WIN FAIR.',
        'heroAccent'    => 'BOOYAH!',
        'heroSubtitle'  => 'Booyah Esports is a mobile esports platform for organized tournaments — register in seconds, get your room details inside the app, follow live results and climb the leaderboard.',

        'about'         => 'Booyah Esports is built for competitive mobile gamers. We organize structured tournaments with clear rules, verified results and real prize pools. From daily scrims to championship finals — every match runs on one promise: fair play and a smooth experience from registration to the final leaderboard.',

        'games'         => array('BGMI', 'Free Fire Max', 'Call of Duty: Mobile'),

        'contactEmail'  => 'support@booyahesports.com',
        'supportNote'   => 'We usually reply within 24–48 hours.',

        'socials'       => array(
            'instagram' => '',
            'telegram'  => '',
            'youtube'   => '',
            'discord'   => '',
            'whatsapp'  => '',
        ),

        'seo'           => array(
            'title'       => 'Booyah Esports — Mobile Esports Tournaments App',
            'description' => 'Download the Booyah Esports app and join organized mobile esports tournaments. Register in seconds, get room details, follow live results and climb the leaderboard.',
            'keywords'    => 'booyah esports, esports app, mobile esports tournaments, bgmi tournaments, free fire tournaments, esports registration app, tournament leaderboard',
        ),

        /* Image overrides — empty = bundled branded artwork is used.
           Replace via Admin Panel → Media.                              */
        'images'        => array(
            'logo'   => '',   // square logo mark, recommended 512×512
            'heroApp'=> '',   // phone screen art for the hero, recommended 720×1560
            'shots'  => array('', '', ''), // app screenshots for the showcase, 720×1560 each
            'og'     => '',   // social share image, 1200×630
        ),

        'download'      => array(
            'mode'        => 'none',   // none | upload | external
            'externalUrl' => '',
            'version'     => '1.0.0',
            'minAndroid'  => '8.0',
            'playStoreUrl'=> '',
            'fileName'    => '',       // uploaded APK file name in data/uploads
            'fileSize'    => '',       // human readable, filled automatically on upload
        ),

        'stats'         => array(
            'downloads'   => 0,        // real counter — increments on each APK delivery
        ),

        'comingSoon'    => array(
            'enabled' => false,
            'title'   => 'Something big is loading…',
            'message' => 'The official Booyah Esports website is launching soon. Follow our social channels and be the first to drop in.',
            'date'    => '',           // optional countdown target, e.g. 2026-01-30 18:00
        ),

        'maintenance'   => array(
            'enabled' => false,
            'title'   => 'Quick maintenance break',
            'message' => 'We are upgrading the arena. We will be back shortly — thanks for your patience.',
        ),
    );
}
