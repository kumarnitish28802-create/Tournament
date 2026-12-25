<?php
/**
 * Booyah Esports — JSON-LD structured data builders (SEO / AEO / GEO)
 */

function booyah_jsonld_organization()
{
    $s    = booyah_settings();
    $base = booyah_base_url();
    $sameAs = array();
    foreach (array('instagram', 'telegram', 'youtube', 'discord') as $net) {
        $u = booyah_social_url($net);
        if ($u) {
            $sameAs[] = $u;
        }
    }
    $org = array(
        '@context'    => 'https://schema.org',
        '@type'       => 'Organization',
        'name'        => $s['siteName'],
        'url'         => $base . '/',
        'logo'        => $base . '/assets/img/icon-192.png',
        'description' => $s['about'],
        'contactPoint' => array(
            '@type'       => 'ContactPoint',
            'contactType' => 'customer support',
            'email'       => $s['contactEmail'],
            'availableLanguage' => array('English', 'Hindi'),
        ),
        'areaServed'  => array('@type' => 'Country', 'name' => 'India'),
    );
    if ($sameAs) {
        $org['sameAs'] = $sameAs;
    }
    return wp_json_encode_ld($org);
}

function booyah_jsonld_website()
{
    $s    = booyah_settings();
    $base = booyah_base_url();
    return wp_json_encode_ld(array(
        '@context'      => 'https://schema.org',
        '@type'         => 'WebSite',
        'name'          => $s['siteName'],
        'alternateName' => $s['shortName'],
        'url'           => $base . '/',
        'inLanguage'    => 'en',
    ));
}

function booyah_jsonld_app()
{
    $s    = booyah_settings();
    $base = booyah_base_url();
    $dl   = $s['download'];
    $app  = array(
        '@context'            => 'https://schema.org',
        '@type'               => 'SoftwareApplication',
        'name'                => $s['siteName'],
        'applicationCategory' => 'GameApplication',
        'operatingSystem'     => 'Android ' . $dl['minAndroid'] . '+',
        'softwareVersion'     => $dl['version'],
        'description'         => $s['heroSubtitle'],
        'url'                 => $base . '/download.php',
        'image'               => $base . '/assets/img/og-image.png',
        'author'              => array('@type' => 'Organization', 'name' => $s['siteName']),
        'offers'              => array('@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'INR'),
    );
    if ($dl['mode'] !== 'none') {
        $app['downloadUrl'] = $base . '/download.php';
    }
    return wp_json_encode_ld($app);
}

function booyah_jsonld_faq($faqs)
{
    $entities = array();
    foreach ($faqs as $f) {
        $entities[] = array(
            '@type'          => 'Question',
            'name'           => $f['q'],
            'acceptedAnswer' => array('@type' => 'Answer', 'text' => $f['a']),
        );
    }
    return wp_json_encode_ld(array(
        '@context'   => 'https://schema.org',
        '@type'      => 'FAQPage',
        'mainEntity' => $entities,
    ));
}

function booyah_jsonld_breadcrumb($items)
{
    $list = array();
    $i = 1;
    foreach ($items as $name => $url) {
        $list[] = array('@type' => 'ListItem', 'position' => $i++, 'name' => $name, 'item' => $url);
    }
    return wp_json_encode_ld(array(
        '@context'        => 'https://schema.org',
        '@type'           => 'BreadcrumbList',
        'itemListElement' => $list,
    ));
}

function booyah_jsonld_itemlist($name, $items)
{
    $list = array();
    $i = 1;
    foreach ($items as $t) {
        $list[] = array(
            '@type'    => 'ListItem',
            'position' => $i++,
            'item'     => array(
                '@type' => 'Event',
                'name'  => $t['title'],
                'startDate' => date('c', (int) $t['start']),
                'eventAttendanceMode' => 'https://schema.org/OnlineEventAttendanceMode',
                'eventStatus' => 'https://schema.org/EventScheduled',
                'location' => array('@type' => 'VirtualLocation', 'url' => booyah_base_url() . '/tournaments.php'),
            ),
        );
    }
    return wp_json_encode_ld(array(
        '@context'        => 'https://schema.org',
        '@type'           => 'ItemList',
        'name'            => $name,
        'itemListElement' => $list,
    ));
}

function wp_json_encode_ld($data)
{
    $json = json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    return $json === false ? '{}' : $json;
}
