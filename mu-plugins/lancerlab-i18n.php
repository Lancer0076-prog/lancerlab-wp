<?php
/**
 * Plugin Name: LancerLab Multilingual (UA / RU / EN) & GeoIP
 * Description: Full i18n for titles, nav, footer, pages, blog categories, and postmeta-backed UK/EN blog posts with Ukraine IP auto-detection.
 */

function ll_get_client_ip() {
    if (!empty($_SERVER['HTTP_CF_CONNECTING_IP'])) return $_SERVER['HTTP_CF_CONNECTING_IP'];
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $parts = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
        return trim($parts[0]);
    }
    return $_SERVER['REMOTE_ADDR'] ?? '';
}

function ll_detect_lang() {
    static $lang = null;
    if ($lang !== null) return $lang;

    $allowed = ['uk', 'ru', 'en'];
    if (isset($_GET['lang']) && in_array($_GET['lang'], $allowed, true)) {
        $lang = $_GET['lang'];
        if (!headers_sent()) {
            setcookie('ll_lang', $lang, time() + 86400 * 30, '/');
        }
        return $lang;
    }
    if (!empty($_COOKIE['ll_lang']) && in_array($_COOKIE['ll_lang'], $allowed, true)) {
        $lang = $_COOKIE['ll_lang'];
        return $lang;
    }

    $country = strtoupper($_SERVER['HTTP_CF_IPCOUNTRY'] ?? '');
    if ($country === 'UA') {
        $lang = 'uk';
        return $lang;
    }

    $ip = ll_get_client_ip();
    if ($ip && !filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
        $lang = 'uk';
        return $lang;
    }
    if ($ip && filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
        $cache_key = 'll_geo_' . md5($ip);
        $cached = get_transient($cache_key);
        if ($cached === false) {
            $resp = wp_remote_get('http://ip-api.com/json/' . rawurlencode($ip) . '?fields=countryCode', ['timeout' => 0.8]);
            if (!is_wp_error($resp) && wp_remote_retrieve_response_code($resp) === 200) {
                $data = json_decode(wp_remote_retrieve_body($resp), true);
                $cached = strtoupper($data['countryCode'] ?? 'OTHER');
                set_transient($cache_key, $cached, DAY_IN_SECONDS);
            } else {
                $cached = 'UNKNOWN';
                set_transient($cache_key, $cached, HOUR_IN_SECONDS);
            }
        }
        if ($cached === 'UA') {
            $lang = 'uk';
            return $lang;
        }
    }

    $accept = strtolower($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '');
    if (strpos($accept, 'uk') !== false || strpos($accept, 'ua') !== false) {
        $lang = 'uk';
    } elseif (strpos($accept, 'ru') !== false) {
        $lang = 'ru';
    } else {
        $lang = 'en';
    }
    return $lang;
}

add_action('init', function () {
    ll_detect_lang();
});

// Translate site tagline
add_filter('option_blogdescription', function ($desc) {
    $lang = ll_detect_lang();
    if ($lang === 'uk') return 'Ілля Дубовик — AI-автоматизація, локальні сервери, IoT та інженерні експерименти';
    if ($lang === 'en') return 'Illya Dubovyk — AI Automation, Local GPU Servers, IoT & Engineering Lab';
    return $desc;
});

// Translate <title> tag
add_filter('document_title_parts', function ($parts) {
    $lang = ll_detect_lang();
    if ($lang === 'ru') return $parts;

    if (is_front_page()) {
        $parts['tagline'] = $lang === 'uk'
            ? 'Ілля Дубовик — AI-автоматизація, локальні сервери, IoT та експерименти'
            : 'Illya Dubovyk — AI Automation, Local Servers, IoT & Lab';
    } elseif (is_home()) {
        $parts['title'] = $lang === 'uk' ? 'Лабораторія' : 'Lab';
    } elseif (is_page()) {
        $id = get_the_ID();
        $map = [
            13 => ['uk' => 'Проєкти', 'en' => 'Projects'],
            14 => ['uk' => 'Резюме', 'en' => 'Resume'],
            55 => ['uk' => 'AI Двійник', 'en' => 'AI Digital Twin'],
            12 => ['uk' => 'Лабораторія', 'en' => 'Lab'],
            75 => ['uk' => 'AI-Архітектор', 'en' => 'AI Architect'],
            79 => ['uk' => 'Workflows та пайплайни', 'en' => 'Workflows & Pipelines'],
        ];
        if (isset($map[$id][$lang])) $parts['title'] = $map[$id][$lang];
    } elseif (is_single()) {
        $tr = get_post_meta(get_the_ID(), '_ll_title_' . $lang, true);
        if ($tr) $parts['title'] = $tr;
    }
    return $parts;
});

// Translate H1 / post titles
add_filter('the_title', function ($title, $post_id = 0) {
    if (is_admin() || !$post_id) return $title;
    $lang = ll_detect_lang();
    if ($lang === 'ru') return $title;

    $page_map = [
        11 => ['uk' => 'Головна', 'en' => 'Home'],
        12 => ['uk' => 'Лабораторія', 'en' => 'Lab'],
        13 => ['uk' => 'Проєкти', 'en' => 'Projects'],
        14 => ['uk' => 'Резюме', 'en' => 'Resume'],
        55 => ['uk' => 'AI Двійник', 'en' => 'AI Digital Twin'],
        75 => ['uk' => 'AI-Архітектор', 'en' => 'AI Architect'],
        79 => ['uk' => 'Workflows та пайплайни', 'en' => 'Workflows & Pipelines'],
    ];
    if (isset($page_map[$post_id][$lang])) {
        return $page_map[$post_id][$lang];
    }
    $tr = get_post_meta($post_id, '_ll_title_' . $lang, true);
    return $tr ? $tr : $title;
}, 10, 2);

// Translate excerpts for uk/en posts
add_filter('get_the_excerpt', function ($excerpt, $post = null) {
    if (is_admin() || !$post) return $excerpt;
    $lang = ll_detect_lang();
    if ($lang === 'ru') return $excerpt;
    $tr = get_post_meta($post->ID, '_ll_content_' . $lang, true);
    if ($tr) {
        return wp_trim_words(wp_strip_all_tags($tr), 32, '...');
    }
    return $excerpt;
}, 10, 2);

// Translate page & post content
add_filter('the_content', function ($content) {
    if (!in_the_loop() || !is_main_query()) return $content;
    $lang = ll_detect_lang();

    if (is_page()) {
        if ($lang !== 'ru') {
            $id = get_the_ID();
            $file = WP_CONTENT_DIR . "/mu-plugins/ll_i18n_{$id}_{$lang}.html";
            if (file_exists($file)) {
                return do_blocks(file_get_contents($file));
            }
        }
        return $content;
    }

    if (is_single()) {
        if ($lang !== 'ru') {
            $tr = get_post_meta(get_the_ID(), '_ll_content_' . $lang, true);
            if ($tr) $content = $tr;
        }
        $words = count(preg_split('/\s+/u', wp_strip_all_tags($content), -1, PREG_SPLIT_NO_EMPTY));
        $mins = max(1, (int)ceil($words / 180));
        $label = $lang === 'uk' ? "⏱️ ~{$mins} хв читання" : ($lang === 'en' ? "⏱️ ~{$mins} min read" : "⏱️ ~{$mins} мин чтения");
        $nav_html = '';
        $prev = get_previous_post();
        $next = get_next_post();
        if ($prev || $next) {
            $lbl_more = $lang === 'uk' ? 'Читати далі в Лабораторії' : ($lang === 'en' ? 'More from the Lab' : 'Читать далее в Лаборатории');
            $nav_html .= '<div class="ll-post-nav"><div class="ll-post-nav-title">' . esc_html($lbl_more) . '</div><div class="ll-post-nav-links">';
            if ($prev) $nav_html .= '<a class="ll-card" href="' . esc_url(get_permalink($prev)) . '">← ' . esc_html(get_the_title($prev)) . '</a>';
            if ($next) $nav_html .= '<a class="ll-card" href="' . esc_url(get_permalink($next)) . '">' . esc_html(get_the_title($next)) . ' →</a>';
            $nav_html .= '</div></div>';
        }
        $toc_links = '';
        $sec_idx = 0;
        $content = preg_replace_callback('#<h2([^>]*)>(.*?)</h2>#is', function ($m) use (&$toc_links, &$sec_idx) {
            $sec_idx++;
            $attrs = $m[1];
            $inner = trim(wp_strip_all_tags($m[2]));
            $id = 'sec-' . $sec_idx;
            if (!preg_match('/\bid=/i', $attrs)) {
                $attrs .= ' id="' . $id . '"';
            } else if (preg_match('/\bid=["\']([^"\']+)["\']/i', $attrs, $idm)) {
                $id = $idm[1];
            }
            $toc_links .= '<a class="ll-lab-toc-item" href="#' . esc_attr($id) . '"><span class="ll-lab-toc-num">'
                . str_pad((string)$sec_idx, 2, '0', STR_PAD_LEFT) . '</span><span class="ll-lab-toc-txt">' . esc_html($inner) . '</span></a>';
            return '<h2' . $attrs . '>' . $m[2] . '</h2>';
        }, $content);

        $back_url = $lang !== 'uk' ? add_query_arg('lang', $lang, '/blog/') : '/blog/';
        $back_lbl = $lang === 'uk' ? '← Усі матеріали Лабораторії' : ($lang === 'en' ? '← All Lab articles' : '← Все статьи Лаборатории');
        $toc_title = $lang === 'uk' ? '// ЗМІСТ СТАТТІ' : ($lang === 'en' ? '// ON THIS PAGE' : '// СОДЕРЖАНИЕ');

        $sidebar = '<aside class="ll-card ll-art-sidebar">'
            . '<a class="ll-art-back" href="' . esc_url($back_url) . '">' . esc_html($back_lbl) . '</a>';
        if ($toc_links !== '') {
            $sidebar .= '<div class="ll-lab-side-title" style="margin-top:0.85rem;">' . esc_html($toc_title) . '</div>'
                . '<nav class="ll-lab-toc">' . $toc_links . '</nav>';
        }
        $sidebar .= '</aside>';

        return '<div class="ll-art-shell"><div class="ll-art-body"><div class="ll-read-time">' . esc_html($label) . '</div>'
            . $content . $nav_html . '</div>' . $sidebar . '</div>';
    }

    return $content;
}, 5);

// Add language switcher + dark mode toggle to navigation block
add_filter('render_block', function ($block_content, $block) {
    if (($block['blockName'] ?? '') === 'core/navigation') {
        $lang = ll_detect_lang();
        $labels = [
            'uk' => ['Главная' => 'Головна', 'Лаборатория' => 'Лабораторія', 'Проекты' => 'Проєкти', 'Игра' => 'Гра', 'Двойник' => 'Двійник', 'Архитектор' => 'Архітектор', 'Резюме' => 'Резюме'],
            'ru' => ['Главная' => 'Главная', 'Лаборатория' => 'Лаборатория', 'Проекты' => 'Проекты', 'Игра' => 'Игра', 'Двойник' => 'Двойник', 'Архитектор' => 'Архитектор', 'Резюме' => 'Резюме'],
            'en' => ['Главная' => 'Home', 'Лаборатория' => 'Lab', 'Проекты' => 'Projects', 'Игра' => 'Play', 'Двойник' => 'AI Twin', 'Архитектор' => 'Architect', 'Резюме' => 'Resume'],
        ];
        if ($lang !== 'ru') {
            foreach ($labels[$lang] as $ru => $tr) {
                $block_content = str_replace('>' . $ru . '<', '>' . $tr . '<', $block_content);
            }
        }
        $uri = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
        $skin_ui = function_exists('ll_render_skin_switcher_html') ? ll_render_skin_switcher_html($lang) : '';
        $switcher = '<div class="ll-toolbar">'
            . '<div class="ll-lang-pill" aria-label="Language">'
            . '<a href="' . esc_url($uri . '?lang=uk') . '" class="' . ($lang === 'uk' ? 'active' : '') . '">UA</a>'
            . '<a href="' . esc_url($uri . '?lang=ru') . '" class="' . ($lang === 'ru' ? 'active' : '') . '">RU</a>'
            . '<a href="' . esc_url($uri . '?lang=en') . '" class="' . ($lang === 'en' ? 'active' : '') . '">EN</a>'
            . '</div>'
            . $skin_ui
            . '<button id="ll-theme-toggle" class="ll-theme-btn" type="button" title="Toggle theme">🌙</button>'
            . '</div>';
        return '<div class="ll-nav-wrap">' . $block_content . $switcher . '</div>';
    }

    // Blog / Archive heading & category filter pills
    $bname = $block['blockName'] ?? '';
    $is_blog_h = ($bname === 'core/heading' && is_home() && trim(wp_strip_all_tags($block_content)) === 'Блог');
    if (($bname === 'core/query-title' && (is_home() || is_category())) || $is_blog_h) {
        $lang = ll_detect_lang();
        $cats = [
            ['slug' => '', 'uk' => 'Усі записи', 'ru' => 'Все записи', 'en' => 'All posts', 'url' => '/blog/'],
            ['slug' => 'hardware-bios', 'uk' => 'Залізо та BIOS', 'ru' => 'Железо и BIOS', 'en' => 'Hardware & BIOS', 'url' => '/category/hardware-bios/'],
            ['slug' => 'ai-automation', 'uk' => 'AI та автоматизація', 'ru' => 'AI и автоматизация', 'en' => 'AI & Automation', 'url' => '/category/ai-automation/'],
            ['slug' => 'gamedev', 'uk' => 'Gamedev', 'ru' => 'Gamedev', 'en' => 'Gamedev', 'url' => '/category/gamedev/'],
            ['slug' => 'infra', 'uk' => 'Сервери та мережі', 'ru' => 'Серверы и сети', 'en' => 'Infra & Networks', 'url' => '/category/infra/'],
        ];
        $cur = is_category() ? get_queried_object()->slug : '';
        $heading = $lang === 'uk' ? 'Лабораторія' : ($lang === 'en' ? 'Engineering Lab' : 'Лаборатория');
        $sub = $lang === 'uk'
            ? 'Інженерні нотатки, архітектурні розбори, тести локальних LLM та експерименти із залізом.'
            : ($lang === 'en'
                ? 'Engineering field notes, architecture deep dives, local LLM benchmarks, and hardware experiments.'
                : 'Инженерные заметки, архитектурные разборы, тесты локальных LLM и эксперименты с железом.');
        $pills = '<div class="ll-cat-bar">';
        foreach ($cats as $c) {
            $active = ($cur === $c['slug']) ? ' active' : '';
            $href = $lang !== 'uk' ? add_query_arg('lang', $lang, $c['url']) : $c['url'];
            $pills .= '<a class="ll-cat-pill' . $active . '" href="' . esc_url($href) . '">' . esc_html($c[$lang]) . '</a>';
        }
        $pills .= '</div>';
        return '<div class="alignwide ll-lab-top"><div class="ll-lab-head"><span class="ll-tag">// LAB_ARCHIVE</span><h1 class="wp-block-query-title">' . esc_html($heading) . '</h1><p class="ll-lab-sub">' . esc_html($sub) . '</p></div>' . $pills . '</div>';
    }

    if ($bname === 'core/query' && (is_home() || is_category())) {
        $lang = ll_detect_lang();
        $q_args = [
            'post_type'      => 'post',
            'post_status'    => 'publish',
            'posts_per_page' => 50,
            'orderby'        => 'date',
            'order'          => 'DESC',
        ];
        if (is_category()) {
            $q_args['cat'] = get_queried_object_id();
        }
        $posts = get_posts($q_args);
        if (empty($posts)) {
            return $block_content;
        }
        $read_lbl = $lang === 'uk' ? 'Читати розбір →' : ($lang === 'en' ? 'Read article →' : 'Читать разбор →');
        $min_lbl  = $lang === 'uk' ? 'хв' : ($lang === 'en' ? 'min' : 'мин');
        $latest_lbl = $lang === 'uk' ? '// ОСТАННІЙ_КЕЙС' : ($lang === 'en' ? '// LATEST_CASE' : '// ПОСЛЕДНИЙ_КЕЙС');

        $nav_lbl = $lang === 'uk' ? 'Швидкий перехід' : ($lang === 'en' ? 'Quick index' : 'Быстрый переход');
        $toc_items = '';
        $out = '<div class="alignwide ll-lab-shell"><div class="ll-lab-grid">';
        foreach ($posts as $idx => $p) {
            $pid = $p->ID;
            $title = $p->post_title;
            $content = $p->post_content;
            if ($lang === 'uk') {
                $t_uk = get_post_meta($pid, '_ll_title_uk', true);
                $c_uk = get_post_meta($pid, '_ll_content_uk', true);
                if ($t_uk) $title = $t_uk;
                if ($c_uk) $content = $c_uk;
            } elseif ($lang === 'en') {
                $t_en = get_post_meta($pid, '_ll_title_en', true);
                $c_en = get_post_meta($pid, '_ll_content_en', true);
                if ($t_en) $title = $t_en;
                if ($c_en) $content = $c_en;
            }
            // Strip inline SVG/figure/pre blocks before building clean summary
            $clean = preg_replace('#<figure\b[^>]*>.*?</figure>#is', ' ', $content);
            $clean = preg_replace('#<svg\b[^>]*>.*?</svg>#is', ' ', $clean);
            $clean = preg_replace('#<pre\b[^>]*>.*?</pre>#is', ' ', $clean);
            $plain = trim(preg_replace('/\s+/u', ' ', wp_strip_all_tags($clean)));
            $word_cnt = max(1, count(preg_split('/\s+/u', $plain, -1, PREG_SPLIT_NO_EMPTY)));
            $mins = max(2, (int) ceil($word_cnt / 170));
            $excerpt = wp_trim_words($plain, $idx === 0 ? 34 : 22, '…');

            $link = get_permalink($pid);
            if ($lang !== 'uk') $link = add_query_arg('lang', $lang, $link);

            $cats_html = '';
            $pcats = get_the_category($pid);
            if ($pcats) {
                foreach (array_slice($pcats, 0, 2) as $pc) {
                    $cats_html .= '<span class="ll-tag">' . esc_html($pc->name) . '</span>';
                }
            }
            $date_str = get_the_date('Y-m-d', $pid);
            $feat_cls = ($idx === 0) ? ' ll-lab-card-featured' : '';
            $badge = ($idx === 0) ? '<span class="ll-lab-badge">' . esc_html($latest_lbl) . '</span>' : '';

            $out .= '<article class="ll-card ll-lab-card' . $feat_cls . '">';
            $out .= '<div class="ll-lab-meta">' . $badge . $cats_html . '<span class="ll-lab-time">' . esc_html($date_str . ' · ' . $mins . ' ' . $min_lbl) . '</span></div>';
            $out .= '<h2 class="ll-lab-title"><a href="' . esc_url($link) . '">' . esc_html($title) . '</a></h2>';
            $out .= '<p class="ll-lab-excerpt">' . esc_html($excerpt) . '</p>';
            $out .= '<div class="ll-lab-foot"><a class="ll-lab-more" href="' . esc_url($link) . '">' . esc_html($read_lbl) . '</a></div>';
            $out .= '</article>';
            $num = str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT);
            $toc_items .= '<a class="ll-lab-toc-item" href="' . esc_url($link) . '"><span class="ll-lab-toc-num">' . $num . '</span><span class="ll-lab-toc-txt">' . esc_html($title) . '</span></a>';
        }
        $out .= '</div>';
        $out .= '<aside class="ll-card ll-lab-sidebar"><div class="ll-lab-side-title">// ' . esc_html($nav_lbl) . ' (' . count($posts) . ')</div><nav class="ll-lab-toc">' . $toc_items . '</nav></aside>';
        $out .= '</div>';
        return $out;
    }

    if (($block['blockName'] ?? '') === 'core/template-part' && ($block['attrs']['slug'] ?? '') === 'footer') {
        $lang = ll_detect_lang();
        if ($lang === 'uk') {
            $block_content = str_replace(
                ['Илья Дубовик • AI, инфраструктура, IoT и эксперименты', '>Главная<', '>Лаборатория<', '>Проекты<'],
                ['Ілля Дубовик • AI, інфраструктура, IoT та експерименти', '>Головна<', '>Лабораторія<', '>Проєкти<'],
                $block_content
            );
        } elseif ($lang === 'en') {
            $block_content = str_replace(
                ['Илья Дубовик • AI, инфраструктура, IoT и эксперименты', '>Главная<', '>Лаборатория<', '>Проекты<', '>Резюме<'],
                ['Illya Dubovyk • AI, Infrastructure, IoT & Lab', '>Home<', '>Lab<', '>Projects<', '>Resume<'],
                $block_content
            );
        }
    }
    return $block_content;
}, 10, 2);

// Favicon + Open Graph + og:image
add_action('wp_head', function () {
    $title = wp_get_document_title();
    $desc = get_bloginfo('description');
    $avatar_url = content_url('uploads/lancerlab/avatar.jpg');
    $svg = rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64"><rect width="64" height="64" rx="14" fill="#111827"/><text x="50%" y="54%" dominant-baseline="middle" text-anchor="middle" fill="#2dd4bf" font-family="monospace" font-weight="bold" font-size="28">LL</text></svg>');
    echo '<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,' . $svg . '">' . "\n";
    echo '<meta property="og:title" content="' . esc_attr($title) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr($desc) . '">' . "\n";
    echo '<meta property="og:type" content="' . (is_single() ? 'article' : 'website') . '">' . "\n";
    echo '<meta property="og:image" content="' . esc_url($avatar_url) . '">' . "\n";
});
