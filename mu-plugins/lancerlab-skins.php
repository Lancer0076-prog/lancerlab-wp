<?php
/**
 * Plugin Name: LancerLab Multi-Skin Engine & Swarm Morph Transitions
 * Description: Extensible design-skin registry, noticeable header skin deck switcher, Swarm-inspired Figma cursor morph animation, and synthesized Web Audio feedback.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Central skin registry.
 * Adding a new skin later requires:
 *  1) Adding a config entry here with id/labels/swatches/wave palette
 *  2) Adding corresponding html[data-skin="<id>"] CSS rules below
 */
function ll_get_skins_registry() {
    return [
        'editorial' => [
            'id'       => 'editorial',
            'badge'    => '01',
            'veil'     => '#fafaf9',
            'ambient'  => '',
            'names'    => ['uk' => 'Editorial', 'ru' => 'Editorial', 'en' => 'Editorial'],
            'short'    => ['uk' => 'Обкладинки', 'ru' => 'Обложки', 'en' => 'Skins'],
            'desc'     => [
                'uk' => 'Стерильна базова (світла/темна)',
                'ru' => 'Стерильная базовая (светлая/тёмная)',
                'en' => 'Clean minimalist (default)',
            ],
            'swatches' => ['#fafaf9', '#09090b', '#0f766e'],
            'hasTheme' => true,
            'wave'     => [
                'cpu' => '#2dd4bf', 'cpuGlow' => 'rgba(45, 212, 191, 0.55)',
                'gpu' => '#a78bfa', 'gpuGlow' => 'rgba(167, 139, 250, 0.55)',
                'vram' => '#fbbf24', 'vramGlow' => 'rgba(251, 191, 36, 0.40)',
                'grid' => 'rgba(255, 255, 255, 0.05)',
            ],
        ],
        'ribbon' => [
            'id'       => 'ribbon',
            'badge'    => '02',
            'veil'     => '#0c3442',
            'ambient'  => 'Cylinder Glass · D Lydian',
            'names'    => ['uk' => '3D Ribbon', 'ru' => '3D Ribbon', 'en' => '3D Ribbon'],
            'short'    => ['uk' => '3D-ленти', 'ru' => '3D-ленты', 'en' => '3D Ribbon'],
            'desc'     => [
                'uk' => 'Об’ємні 3D-стрічки 01–04',
                'ru' => 'Объёмные 3D-ленты 01–04',
                'en' => '3D cylindrical ribbons 01–04',
            ],
            'swatches' => ['#144554', '#FAF6EE', '#F16923', '#33A2B8'],
            'hasTheme' => false,
            'wave'     => [
                'cpu' => '#FAF6EE', 'cpuGlow' => 'rgba(250, 246, 238, 0.55)',
                'gpu' => '#F16923', 'gpuGlow' => 'rgba(241, 105, 35, 0.65)',
                'vram' => '#33A2B8', 'vramGlow' => 'rgba(51, 162, 184, 0.55)',
                'grid' => 'rgba(250, 246, 238, 0.08)',
            ],
        ],
        'okb1' => [
            'id'       => 'okb1',
            'badge'    => '03',
            'veil'     => '#0c100d',
            'ambient'  => 'Baikonur 1961 · Kosmos',
            'names'    => ['uk' => 'OKB-1 Retro', 'ru' => 'OKB-1 Retro', 'en' => 'OKB-1 Retro'],
            'short'    => ['uk' => 'ОКБ-1', 'ru' => 'ОКБ-1', 'en' => 'OKB-1'],
            'desc'     => [
                'uk' => 'Космічний пульт 1961 + ЕПТ',
                'ru' => 'Космический пульт 1961 + ЭЛТ',
                'en' => '1961 space console + CRT',
            ],
            'swatches' => ['#121712', '#ffb000', '#4ade80', '#313d32'],
            'hasTheme' => false,
            'wave'     => [
                'cpu' => '#4ade80', 'cpuGlow' => 'rgba(74, 222, 128, 0.65)',
                'gpu' => '#ffb000', 'gpuGlow' => 'rgba(255, 176, 0, 0.65)',
                'vram' => '#fb7185', 'vramGlow' => 'rgba(251, 113, 133, 0.45)',
                'grid' => 'rgba(74, 222, 128, 0.09)',
            ],
        ],
        'cyberpunk' => [
            'id'       => 'cyberpunk',
            'badge'    => '04',
            'veil'     => '#07060c',
            'ambient'  => 'Night City Rain · Am',
            'names'    => ['uk' => 'Cyberpunk', 'ru' => 'Cyberpunk', 'en' => 'Cyberpunk'],
            'short'    => ['uk' => 'Кіберпанк', 'ru' => 'Киберпанк', 'en' => 'Cyberpunk'],
            'desc'     => [
                'uk' => 'Night City HUD: неон і зрізані кути',
                'ru' => 'Night City HUD: неон и срезы углов',
                'en' => 'Netrunner neon & chamfered HUD',
            ],
            'swatches' => ['#07060c', '#fcee09', '#00f0ff', '#ff0055'],
            'hasTheme' => false,
            'wave'     => [
                'cpu' => '#00f0ff', 'cpuGlow' => 'rgba(0, 240, 255, 0.72)',
                'gpu' => '#fcee09', 'gpuGlow' => 'rgba(252, 238, 9, 0.68)',
                'vram' => '#ff0055', 'vramGlow' => 'rgba(255, 0, 85, 0.62)',
                'grid' => 'rgba(0, 240, 255, 0.09)',
            ],
        ],
        'japan' => [
            'id'       => 'japan',
            'badge'    => '05',
            'veil'     => '#f5efe2',
            'ambient'  => 'Kyoto Koto · Hirajōshi',
            'names'    => ['uk' => 'Japan Washi', 'ru' => 'Япония / Ваcи', 'en' => 'Japan Washi'],
            'short'    => ['uk' => 'Японія', 'ru' => 'Япония', 'en' => 'Japan'],
            'desc'     => [
                'uk' => 'Рисовий папір, туш і печатка інкан',
                'ru' => 'Рисовая бумага, тушь и печать ханко',
                'en' => 'Kyoto paper, indigo & vermilion seal',
            ],
            'swatches' => ['#f5efe2', '#1e3a5f', '#c8281c', '#1c1917'],
            'hasTheme' => false,
            'wave'     => [
                'cpu' => '#38bdf8', 'cpuGlow' => 'rgba(56, 189, 248, 0.55)',
                'gpu' => '#ef4444', 'gpuGlow' => 'rgba(239, 68, 68, 0.60)',
                'vram' => '#f59e0b', 'vramGlow' => 'rgba(245, 158, 11, 0.50)',
                'grid' => 'rgba(245, 239, 226, 0.08)',
            ],
        ],
        'china80' => [
            'id'       => 'china80',
            'badge'    => '06',
            'veil'     => '#110614',
            'ambient'  => 'Kowloon 1984 · VHS Dream',
            'names'    => ['uk' => '80s Neon HK', 'ru' => 'Китай 80-х', 'en' => '80s China Neon'],
            'short'    => ['uk' => 'Китай 80-х', 'ru' => 'Китай 80-х', 'en' => '80s China'],
            'desc'     => [
                'uk' => 'Неон Коулуна, золото та лак',
                'ru' => 'Неон 80-х, золото и красный лак',
                'en' => 'Kowloon neon, imperial gold & lacquer',
            ],
            'swatches' => ['#110614', '#ff2e4c', '#fbbf24', '#10d98c'],
            'hasTheme' => false,
            'wave'     => [
                'cpu' => '#10d98c', 'cpuGlow' => 'rgba(16, 217, 140, 0.70)',
                'gpu' => '#fbbf24', 'gpuGlow' => 'rgba(251, 191, 36, 0.65)',
                'vram' => '#ff2e4c', 'vramGlow' => 'rgba(255, 46, 76, 0.65)',
                'grid' => 'rgba(251, 191, 36, 0.08)',
            ],
        ],
        'fallout' => [
            'id'       => 'fallout',
            'badge'    => '07',
            'veil'     => '#040d04',
            'ambient'  => 'Vault 101 · RobCo Tape',
            'names'    => ['uk' => 'Fallout Pip-Boy', 'ru' => 'Fallout Pip-Boy', 'en' => 'Fallout Pip-Boy'],
            'short'    => ['uk' => 'Pip-Boy', 'ru' => 'Fallout', 'en' => 'Pip-Boy'],
            'desc'     => [
                'uk' => 'Екран RobCo CRT та зелений фосфор',
                'ru' => 'Экран RobCo CRT и зелёный фосфор',
                'en' => 'RobCo Vault-Tec monochrome CRT',
            ],
            'swatches' => ['#040d04', '#22ff88', '#14994d', '#0b260f'],
            'hasTheme' => false,
            'wave'     => [
                'cpu' => '#6ee7b7', 'cpuGlow' => 'rgba(110, 231, 183, 0.75)',
                'gpu' => '#22ff88', 'gpuGlow' => 'rgba(34, 255, 136, 0.85)',
                'vram' => '#10b981', 'vramGlow' => 'rgba(16, 185, 129, 0.55)',
                'grid' => 'rgba(34, 255, 136, 0.12)',
            ],
        ],
        'bauhaus' => [
            'id'       => 'bauhaus',
            'badge'    => '08',
            'veil'     => '#f3efe4',
            'ambient'  => 'Dessau Pulse · Minimal',
            'names'    => ['uk' => 'Bauhaus Poster', 'ru' => 'Баухаус Постер', 'en' => 'Bauhaus Poster'],
            'short'    => ['uk' => 'Баухаус', 'ru' => 'Баухаус', 'en' => 'Bauhaus'],
            'desc'     => [
                'uk' => 'Швейцарський бруталізм і жорсткі тіні',
                'ru' => 'Необрутализм: обводки и жёсткие тени',
                'en' => 'Bold neo-brutalist graphic poster',
            ],
            'swatches' => ['#f3efe4', '#e63946', '#ffb703', '#1d4ed8'],
            'hasTheme' => false,
            'wave'     => [
                'cpu' => '#ffb703', 'cpuGlow' => 'rgba(255, 183, 3, 0.60)',
                'gpu' => '#e63946', 'gpuGlow' => 'rgba(230, 57, 70, 0.65)',
                'vram' => '#38bdf8', 'vramGlow' => 'rgba(56, 189, 248, 0.55)',
                'grid' => 'rgba(255, 255, 255, 0.08)',
            ],
        ],
    ];
}

/**
 * Helper to render the top header skin switcher right next to the theme toggle.
 */
function ll_render_skin_switcher_html($lang = 'uk') {
    $skins = ll_get_skins_registry();
    $copy = [
        'uk' => [
            'btn'     => 'Обкладинки',
            'title'   => 'Дизайн-обкладинка сайту',
            'nudge'   => 'Спробуйте вау-обкладинки:',
            'sound'   => 'Звук переходу (Web Audio)',
            'replay'  => 'Повторити збірку роєм',
            'hint'    => 'Роєвий перехід з озвучкою · Також в ⌘K',
        ],
        'ru' => [
            'btn'     => 'Обложки',
            'title'   => 'Дизайн-обложка сайта',
            'nudge'   => 'Попробуйте вау-обложки:',
            'sound'   => 'Звук перехода (Web Audio)',
            'replay'  => 'Повторить сборку роем',
            'hint'    => 'Роевой переход с озвучкой · Также в ⌘K',
        ],
        'en' => [
            'btn'     => 'Covers',
            'title'   => 'Design Cover Skins',
            'nudge'   => 'Try bold site covers:',
            'sound'   => 'Transition audio (Web Audio)',
            'replay'  => 'Replay swarm transition',
            'hint'    => 'Swarm cursor morph + audio · Also in ⌘K',
        ],
    ][$lang] ?? [
        'btn' => 'Covers', 'title' => 'Design Cover Skins', 'nudge' => 'Try bold site covers:',
        'sound' => 'Transition audio', 'replay' => 'Replay swarm', 'hint' => 'Swarm cursor morph · Also in ⌘K',
    ];

    $out = '<div class="ll-skin-wrap" id="ll-skin-wrap">';
    $out .= '<button id="ll-skin-toggle" class="ll-skin-btn is-default" type="button" aria-haspopup="true" aria-expanded="false" title="' . esc_attr($copy['title']) . '">';
    $out .= '<span class="ll-skin-dots" aria-hidden="true">'
         . '<i style="background:#FAF6EE;border-color:rgba(0,0,0,0.2)"></i>'
         . '<i style="background:#F16923"></i>'
         . '<i style="background:#fcee09"></i>'
         . '<i style="background:#22ff88"></i>'
         . '</span>';
    $out .= '<span class="ll-skin-btn-txt" id="ll-skin-active-label">' . esc_html($copy['btn']) . '</span>';
    $out .= '<span class="ll-skin-new-badge" id="ll-skin-badge">' . count($skins) . '</span>';
    $out .= '<span class="ll-skin-caret" aria-hidden="true">▾</span>';
    $out .= '</button>';

    $out .= '<div id="ll-skin-menu" class="ll-skin-menu" role="menu" aria-hidden="true">';
    $out .= '<div class="ll-skin-menu-hd">';
    $out .= '<span class="ll-skin-menu-title">' . esc_html($copy['title']) . '</span>';
    $amb_lbl = $lang === 'uk' ? 'Фоновий ambient (музика стилю)' : ($lang === 'ru' ? 'Фоновый ambient (музыка стиля)' : 'Theme ambient music');
    $out .= '<div class="ll-skin-menu-ctrls">';
    $out .= '<button type="button" id="ll-amb-mute" class="ll-skin-icon-btn" title="' . esc_attr($amb_lbl) . '">♫</button>';
    $out .= '<button type="button" id="ll-swarm-replay" class="ll-skin-icon-btn" title="' . esc_attr($copy['replay']) . '">↻</button>';
    $out .= '<button type="button" id="ll-swarm-mute" class="ll-skin-icon-btn" title="' . esc_attr($copy['sound']) . '">🔊</button>';
    $out .= '</div></div>';

    $out .= '<div class="ll-skin-list">';
    foreach ($skins as $id => $s) {
        $sw = '';
        foreach ($s['swatches'] as $hex) {
            $sw .= '<span class="ll-sw" style="background:' . esc_attr($hex) . '"></span>';
        }
        $name = $s['names'][$lang] ?? $s['names']['en'];
        $desc = $s['desc'][$lang] ?? $s['desc']['en'];
        $out .= '<button type="button" class="ll-skin-opt" role="menuitemradio" data-skin-id="' . esc_attr($id) . '">';
        $out .= '<span class="ll-skin-opt-badge">' . esc_html($s['badge']) . '</span>';
        $out .= '<span class="ll-skin-opt-body">';
        $out .= '<span class="ll-skin-opt-top"><strong>' . esc_html($name) . '</strong><span class="ll-skin-swatches">' . $sw . '</span></span>';
        $out .= '<span class="ll-skin-opt-desc">' . esc_html($desc) . '</span>';
        $out .= '</span>';
        $out .= '<span class="ll-skin-check">✓</span>';
        $out .= '</button>';
    }
    $out .= '</div>';
    $out .= '<div class="ll-skin-menu-ft">' . esc_html($copy['hint']) . '</div>';
    $out .= '</div>';

    // Noticeable first-visit nudge anchored cleanly below the top switcher (3 featured pills + "All N" opener)
    $all_lbl = $lang === 'uk' ? 'Усі ' . count($skins) . ' ▾' : ($lang === 'ru' ? 'Все ' . count($skins) . ' ▾' : 'All ' . count($skins) . ' ▾');
    $out .= '<div id="ll-skin-nudge" class="ll-skin-nudge" hidden>';
    $out .= '<span class="ll-nudge-caret" aria-hidden="true"></span>';
    $out .= '<span class="ll-nudge-text">✦ ' . esc_html($copy['nudge']) . '</span>';
    $out .= '<span class="ll-nudge-pills">';
    foreach (['ribbon', 'cyberpunk', 'fallout'] as $fid) {
        if (!isset($skins[$fid])) continue;
        $s = $skins[$fid];
        $short = $s['short'][$lang] ?? $s['names']['en'];
        $accent = $s['swatches'][1] ?? $s['swatches'][0];
        $tc = in_array(strtolower($accent), ['#faf6ee', '#fcee09', '#22ff88', '#ffb703', '#fbbf24'], true) ? '#09090b' : '#ffffff';
        if ($fid === 'ribbon') $accent = '#F16923';
        $tc = in_array(strtolower($accent), ['#fcee09', '#22ff88'], true) ? '#09090b' : '#ffffff';
        $out .= '<button type="button" class="ll-nudge-pill" data-nudge-skin="' . esc_attr($fid) . '" style="--np-c:' . esc_attr($accent) . ';color:' . $tc . '">' . esc_html($short) . '</button>';
    }
    $out .= '<button type="button" class="ll-nudge-pill ll-nudge-all" id="ll-nudge-open-all" style="--np-c:#33A2B8;color:#ffffff">' . esc_html($all_lbl) . '</button>';
    $out .= '</span>';
    $out .= '<button type="button" id="ll-nudge-close" class="ll-nudge-close" aria-label="Close">×</button>';
    $out .= '</div>';

    $out .= '</div>';
    return $out;
}

/**
 * Inject early non-FOUC skin hydration + multi-skin CSS rules into <head>.
 */
add_action('wp_head', function () {
    $skins = ll_get_skins_registry();
    $skin_ids = array_keys($skins);
    ?>
    <script>
      (function() {
        var valid = <?php echo wp_json_encode($skin_ids); ?>;
        var saved = '';
        try { saved = localStorage.getItem('ll_skin') || 'editorial'; } catch (e) { saved = 'editorial'; }
        if (valid.indexOf(saved) === -1) saved = 'editorial';
        document.documentElement.setAttribute('data-skin', saved);
      })();
    </script>
    <?php $ll_sk_css = WP_CONTENT_DIR . '/uploads/lancerlab-skins.css'; $ll_sk_ver = file_exists($ll_sk_css) ? filemtime($ll_sk_css) : '1'; ?>
    <link id="lancerlab-skins-css" rel="stylesheet" href="<?php echo esc_url(content_url('/uploads/lancerlab-skins.css') . '?ver=' . $ll_sk_ver); ?>" />
    <?php
}, 20);

/**
 * Output Client-Side Skin Controller + Swarm Morph Engine + Web Audio Synth in footer.
 */
add_action('wp_footer', function () {
    $skins = ll_get_skins_registry();
    $lang = function_exists('ll_detect_lang') ? ll_detect_lang() : 'uk';
    ?>
    <div id="ll-amb-pill" class="ll-amb-pill" hidden>
      <canvas id="ll-amb-wave" class="ll-amb-wave" width="228" height="48" aria-hidden="true"></canvas>
      <div class="ll-amb-meta">
        <span class="ll-amb-track"><span class="ll-amb-icon" aria-hidden="true">♫</span><span class="ll-amb-label" id="ll-amb-label">Ambient</span></span>
        <button type="button" id="ll-amb-pill-btn" class="ll-amb-btn" aria-label="Toggle Ambient">🔇 Вимк</button>
      </div>
    </div>
    <script>window.LL_SKINS_DATA={skins:<?php echo wp_json_encode($skins); ?>,lang:<?php echo wp_json_encode($lang); ?>};</script>
    <?php $ll_sk_js = WP_CONTENT_DIR . '/uploads/lancerlab-skins.js'; $ll_sk_jver = file_exists($ll_sk_js) ? filemtime($ll_sk_js) : '1'; ?>
    <script defer src="<?php echo esc_url(content_url('/uploads/lancerlab-skins.js') . '?ver=' . $ll_sk_jver); ?>"></script>
    <?php
}, 90);
