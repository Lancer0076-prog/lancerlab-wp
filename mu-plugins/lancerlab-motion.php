<?php
/**
* Plugin Name: LancerLab Motion & Explanatory Diagrams
* Description: Zero-dependency inline SVG explanatory diagrams, KPI/visual utilities, and PJAX-safe micro-motion across all 8 skins.
*/
if (!defined('ABSPATH')) exit;
function ll_motion_lang() {
$l = function_exists('ll_detect_lang') ? ll_detect_lang() : 'uk';
return in_array($l, ['uk', 'ru', 'en'], true) ? $l : 'uk';
}
function ll_m_shell($id, $compact, $meta, $c, $svg, $init_d) {
$tag = $compact ? 'div' : 'section';
$cls = $compact ? 'll-mot-box ll-mot-compact ll-reveal' : 'alignwide ll-mot-box ll-reveal';
$tt = $compact ? 'div' : 'h3';
$dm = isset($c['dm']) ? ' data-desc-main="' . esc_attr($c['dm']) . '"' : '';
return "<$tag class=\"$cls\" data-ll-motion=\"" . esc_attr($id) . '" data-mode="main"'
. ' data-stat-main="' . esc_attr($meta['sm']) . '" data-stat-alt="' . esc_attr($meta['sa']) . '"'
. ' data-desc-alt="' . esc_attr($c['da']) . '"' . $dm . '>'
. '<div class="ll-mot-head"><div class="ll-mot-tw"><span class="ll-mot-k">' . esc_html($meta['k']) . "</span><$tt class=\"ll-mot-t\">" . esc_html($meta['t']) . "</$tt></div>"
. '<div class="ll-mot-ctrl" role="group"><button type="button" class="ll-mot-btn active" data-mot-mode="main">' . esc_html($c['mm']) . '</button>'
. '<button type="button" class="ll-mot-btn warn" data-mot-mode="alt">' . esc_html($c['ma']) . '</button></div></div>'
. '<div class="ll-mot-sw">' . $svg . '</div><div class="ll-mot-sh" aria-hidden="true">← ' . ($l==='uk'?'Прокрутіть схему':($l==='en'?'Swipe diagram':'Прокрутите схему')) . ' →</div><div class="ll-mot-ro"><span class="ll-mot-desc">' . esc_html($init_d) . '</span>'
. '<span class="ll-mot-stat">' . esc_html($meta['sm']) . "</span></div></$tag>";
}
function ll_m_defs($p) {
return "<defs><marker id=\"$p-1\" viewBox=\"0 0 10 10\" refX=\"8\" refY=\"5\" markerWidth=\"5\" markerHeight=\"5\" orient=\"auto-start-reverse\"><path d=\"M0 1L10 5 0 9z\" fill=\"var(--ll-accent)\"/></marker>"
. "<marker id=\"$p-2\" viewBox=\"0 0 10 10\" refX=\"8\" refY=\"5\" markerWidth=\"5\" markerHeight=\"5\" orient=\"auto-start-reverse\"><path d=\"M0 1L10 5 0 9z\" fill=\"var(--ll-accent-2)\"/></marker></defs>";
}
function ll_m_node($id, $gc, $rc, $d, $x, $y, $w, $h, $k, $kc, $t, $s, $f = '', $fc = 'll-ms-a', $dot = '') {
$tx = $x + 14;
$o = "<g class=\"ll-mot-node $gc\" tabindex=\"0\" role=\"button\" data-mot-node=\"$id\" data-desc=\"" . esc_attr($d) . "\"><rect class=\"$rc\" x=\"$x\" y=\"$y\" width=\"$w\" height=\"$h\" rx=\"12\"/>";
if ($dot) {
$o .= '<circle class="ll-pd" cx="' . ($x + 16) . '" cy="' . ($y + 18) . "\" r=\"4\" fill=\"$dot\"/><text class=\"$kc\" x=\"" . ($x + 28) . '" y="' . ($y + 21) . '" font-size="9.5">' . esc_html($k) . '</text>';
} else {
$o .= "<text class=\"$kc\" x=\"$tx\" y=\"" . ($y + 21) . '" font-size="9.5">' . esc_html($k) . '</text>';
}
$o .= "<text class=\"ll-ms-t\" x=\"$tx\" y=\"" . ($y + 46) . '" font-size="13">' . esc_html($t) . '</text>';
$o .= "<text class=\"ll-ms-m\" x=\"$tx\" y=\"" . ($y + 66) . '" font-size="10">' . esc_html($s) . '</text>';
if ($f) $o .= "<text class=\"$fc\" x=\"$tx\" y=\"" . ($y + 82) . '" font-size="9.5">' . esc_html($f) . '</text>';
return $o . '</g>';
}
function ll_m_box($rc, $x, $y, $w, $h, $t, $s, $f, $fc = 'll-ms-a') {
$cx = $x + (int)($w / 2);
return "<rect class=\"$rc\" x=\"$x\" y=\"$y\" width=\"$w\" height=\"$h\" rx=\"10\"/>"
. "<text class=\"ll-ms-t\" x=\"$cx\" y=\"" . ($y + 25) . '" text-anchor="middle" font-size="11">' . esc_html($t) . '</text>'
. "<text class=\"ll-ms-m\" x=\"$cx\" y=\"" . ($y + 44) . '" text-anchor="middle" font-size="9.5">' . esc_html($s) . '</text>'
. "<text class=\"$fc\" x=\"$cx\" y=\"" . ($y + 60) . '" text-anchor="middle" font-size="9">' . esc_html($f) . '</text>';
}
add_action('wp_head', function () {
?>
<style id="ll-motion-css">
.ll-kpi-strip{display:flex;flex-wrap:wrap;gap:.55rem;margin:.85rem 0 1.15rem}
.ll-kpi-pill{display:inline-flex;align-items:baseline;gap:.4rem;padding:.34rem .7rem;border-radius:999px;background:var(--ll-surface);border:1px solid var(--ll-border);font-family:var(--ll-font-mono);font-size:.76rem;line-height:1.25;transition:border-color .16s ease,transform .16s ease}
.ll-kpi-pill:hover{border-color:var(--ll-accent);transform:translateY(-1px)}
.ll-kpi-pill .ll-kpi-val,.ll-kpi-pill strong{color:var(--ll-accent);font-weight:700}
.ll-kpi-pill .ll-kpi-lbl,.ll-kpi-pill span{color:var(--ll-muted)}
.ll-visual-card{background:var(--ll-surface);border:1px solid var(--ll-border);border-radius:14px;padding:1.1rem 1.2rem;box-sizing:border-box;transition:border-color .18s ease,transform .18s ease}
.ll-visual-card:hover{border-color:var(--ll-accent);transform:translateY(-2px)}
html.ll-motion-io .ll-reveal{opacity:0;transform:translateY(10px);transition:opacity .4s ease,transform .4s ease}
html.ll-motion-io .ll-reveal.ll-in{opacity:1;transform:none}
.ll-mot-box{background:var(--ll-surface);border:1px solid var(--ll-border);border-radius:16px;padding:1rem 1.15rem;margin:1.1rem auto;box-sizing:border-box;transition:border-color .18s ease}
.ll-mot-box:hover{border-color:var(--ll-accent-border,var(--ll-accent))}
.ll-mot-compact{padding:.82rem .95rem;margin:.8rem 0;border-radius:12px;background:var(--ll-bg)}
.ll-mot-head{display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:.55rem;margin-bottom:.65rem}
.ll-mot-tw{display:flex;flex-direction:column;gap:.12rem;min-width:0}
.ll-mot-k{font-family:var(--ll-font-mono);font-size:.68rem;letter-spacing:.06em;text-transform:uppercase;color:var(--ll-accent)}
.ll-mot-t{font-family:var(--ll-font-sans);font-size:.95rem;font-weight:700;color:var(--ll-dark);margin:0;line-height:1.3}
.ll-mot-ctrl{display:inline-flex;flex-wrap:wrap;gap:.35rem}
.ll-mot-btn{appearance:none;border:1px solid var(--ll-border);background:var(--ll-surface-alt,var(--ll-bg));color:var(--ll-muted);border-radius:999px;padding:.24rem .68rem;font-family:var(--ll-font-mono);font-size:.7rem;font-weight:600;cursor:pointer;transition:all .16s ease}
.ll-mot-btn:hover{border-color:var(--ll-accent);color:var(--ll-dark)}
.ll-mot-btn.active{background:var(--ll-accent);border-color:var(--ll-accent);color:var(--ll-bg)}
.ll-mot-btn.warn.active{background:var(--ll-accent-2);border-color:var(--ll-accent-2);color:var(--ll-bg)}
.ll-mot-sw{width:100%;overflow:hidden;border-radius:10px;background:var(--ll-bg);border:1px solid var(--ll-border)}
.ll-mot-compact .ll-mot-sw{background:var(--ll-surface)}
.ll-mot-svg{display:block;width:100%;height:auto;font-family:var(--ll-font-mono)}
.ll-ms-b{fill:var(--ll-surface);stroke:var(--ll-border);stroke-width:1.5;transition:stroke .18s ease,opacity .2s ease}
.ll-ms-hi{fill:var(--ll-accent-soft,var(--ll-surface));stroke:var(--ll-accent);stroke-width:1.7}
.ll-ms-w{fill:var(--ll-surface);stroke:var(--ll-accent-2);stroke-width:1.5}
.ll-ms-t{fill:var(--ll-dark);font-weight:700}.ll-ms-m{fill:var(--ll-muted)}.ll-ms-a{fill:var(--ll-accent);font-weight:700}.ll-ms-a2{fill:var(--ll-accent-2);font-weight:700}
.ll-ms-bus{fill:none;stroke:var(--ll-border);stroke-width:1.8}
.ll-mot-node{cursor:pointer;outline:none}
.ll-mot-node:hover rect,.ll-mot-node:focus-visible rect,.ll-mot-node.is-active rect{stroke:var(--ll-accent);stroke-width:2}
.ll-mot-ro{margin-top:.6rem;padding:.52rem .78rem;border-radius:10px;background:var(--ll-surface-alt,var(--ll-bg));border:1px solid var(--ll-border);display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:.4rem 1rem;font-size:.82rem;line-height:1.42;color:var(--ll-text)}
.ll-mot-stat{font-family:var(--ll-font-mono);font-size:.72rem;font-weight:600;color:var(--ll-accent);white-space:nowrap}
.ll-mot-box[data-mode="alt"] .ll-mot-stat{color:var(--ll-accent-2)}
.ll-ff{fill:none;stroke-dasharray:8 10;animation:llFF 1.35s linear infinite}
.ll-fr{fill:none;stroke-dasharray:6 10;animation:llFR 1.6s linear infinite}
.ll-fs{fill:none;stroke-dasharray:4 8;animation:llFF 2.2s linear infinite}
.ll-pd{animation:llMP 1.8s ease-in-out infinite;transform-box:fill-box;transform-origin:center}
.ll-rs{fill:none;stroke-dasharray:42 18 14 14;animation:llRS 3.2s linear infinite;transform-box:fill-box;transform-origin:center}
.ll-wb{animation:llWB 1.1s ease-in-out infinite alternate;transform-box:fill-box;transform-origin:bottom}
.ll-mot-box[data-mode="alt"] .ll-om,.ll-mot-box[data-mode="main"] .ll-oa{opacity:.16;animation-play-state:paused}
.ll-mot-box[data-mode="alt"] .ll-da{opacity:.34}
.ll-mot-box[data-mode="alt"] .ll-rs{stroke:var(--ll-accent-2)}
@keyframes llFF{from{stroke-dashoffset:36}to{stroke-dashoffset:0}}
@keyframes llFR{from{stroke-dashoffset:0}to{stroke-dashoffset:32}}
@keyframes llMP{0%,100%{opacity:1;transform:scale(1)}50%{opacity:.45;transform:scale(.84)}}
@keyframes llRS{from{transform:rotate(0deg)}to{transform:rotate(360deg)}}
@keyframes llWB{from{transform:scaleY(.35)}to{transform:scaleY(1)}}
.ll-mot-sw::-webkit-scrollbar{height:6px}.ll-mot-sw::-webkit-scrollbar-thumb{background:var(--ll-border);border-radius:999px}.ll-mot-sh{display:none;font-family:var(--ll-font-mono);font-size:.66rem;color:var(--ll-muted);text-align:center;margin-top:.32rem}@media(max-width:781px){.ll-mot-box{padding:.82rem .88rem}.ll-mot-t{font-size:.9rem}.ll-mot-ro{font-size:.78rem}}@media(max-width:640px){.ll-mot-sw{overflow-x:auto;-webkit-overflow-scrolling:touch;scrollbar-width:thin}.ll-mot-svg{min-width:620px}.ll-mot-sh{display:block}}
@media(prefers-reduced-motion:reduce){html.ll-motion-io .ll-reveal{opacity:1!important;transform:none!important;transition:none!important}.ll-ff,.ll-fr,.ll-fs,.ll-pd,.ll-rs,.ll-wb{animation:none!important}.ll-kpi-pill,.ll-visual-card,.ll-mot-btn{transition:none!important}}
</style>
<?php
}, 25);
add_shortcode('ll_motion_hybrid_ai', function () {
$m = ['k' => '// HYBRID_AI_LOOP • -90% CLOUD TOKENS', 't' => 'Cloud Architect ↔ Guardrails ↔ RTX 3090 (24B–32B)', 'sm' => 'Cloud 10% · Local 90% @ $0 · PASS', 'sa' => 'Guardrail: >4k / tag drop → Auto-Split'];
$c = [
'uk' => ['mm' => '▶ Штатний цикл', 'ma' => '⚠ Reject → Retry', 's1' => 'План · Дизайн · Ревʼю',
'd1' => 'Cloud Architect проєктує систему й нарізає рутину на мікро-задачі (~10% токенів).',
'd2' => 'Guardrails: <4k tok, 1 ціль (SRP), батчі ≤15 і Python-валідація тегів.',
'd3' => 'RTX 3090 (24GB) виконує 90% інференсу за $0/токен (LM Studio / Ollama).',
'da' => 'При втраті тега Python-валідатор блокує diff і перезапускає менший батч.'],
'ru' => ['mm' => '▶ Штатный цикл', 'ma' => '⚠ Reject → Retry', 's1' => 'План · Дизайн · Ревью',
'd1' => 'Cloud Architect решает архитектуру и нарезает рутину на микро-задачи (~10% токенов).',
'd2' => 'Guardrails: <4k tok, 1 цель (SRP), батчи ≤15 и Python-проверка тегов.',
'd3' => 'RTX 3090 (24GB) выполняет 90% инференса за $0/токен (LM Studio / Ollama).',
'da' => 'При потере тега Python-валидатор отклоняет diff и делает локальный retry.'],
'en' => ['mm' => '▶ Normal Flow', 'ma' => '⚠ Reject → Retry', 's1' => 'Plan · Design · Review',
'd1' => 'Cloud Architect handles design & review, slicing bulk work into micro-tasks (~10% tokens).',
'd2' => 'Guardrails enforces <4k tok, SRP (1 goal), batches ≤15, and Python tag validation.',
'd3' => 'RTX 3090 (24GB) runs 90% of inference at $0/token (LM Studio / Ollama).',
'da' => 'On placeholder drop, Python validation rejects the diff and retries a smaller batch.'],
][ll_motion_lang()];
$svg = '<svg class="ll-mot-svg" viewBox="0 0 880 202" role="img" aria-label="' . esc_attr($m['t']) . '">' . ll_m_defs('llm')
. '<path class="ll-ms-bus" d="M242 74H322M558 58H636M558 76H636M558 94H636M750 132V168H130V132"/>'
. '<path class="ll-ff ll-om" d="M242 74H322" stroke="var(--ll-accent)" stroke-width="2.4" marker-end="url(#llm-1)"/>'
. '<path class="ll-ff ll-om" d="M558 58H636M558 76H636M558 94H636" stroke="var(--ll-accent)" stroke-width="2" marker-end="url(#llm-1)"/>'
. '<path class="ll-ff ll-om" d="M750 132V168H130V132" stroke="var(--ll-wave-cpu,var(--ll-accent))" stroke-width="2.2" marker-end="url(#llm-1)"/>'
. '<path class="ll-fr ll-oa" d="M636 112C600 144 578 144 558 112" stroke="var(--ll-accent-2)" stroke-width="2.4" marker-end="url(#llm-2)"/>'
. '<path class="ll-ff ll-oa" d="M558 76H636" stroke="var(--ll-accent-2)" stroke-width="2.4" marker-end="url(#llm-2)"/>'
. '<text class="ll-ms-m" x="282" y="63" text-anchor="middle" font-size="9.5">TASK SPEC</text><text class="ll-ms-a" x="597" y="47" text-anchor="middle" font-size="9.5">3× BATCH $0</text>'
. '<text class="ll-ms-a2 ll-oa" x="597" y="148" text-anchor="middle" font-size="9.5">REJECT → SPLIT</text>'
. '<rect class="ll-ms-b" x="355" y="156" width="170" height="22" rx="11"/><text class="ll-ms-a" x="440" y="170.5" text-anchor="middle" font-size="9.5">PY VALIDATOR → DIFF OK</text>'
. ll_m_node(1, 'is-active', 'll-ms-b', $c['d1'], 20, 34, 220, 96, 'TIER 1 · CLOUD', 'll-ms-a', 'Cloud Architect', $c['s1'], '~10% cloud tokens', 'll-ms-a2', 'var(--ll-accent)')
. ll_m_node(2, '', 'll-ms-hi', $c['d2'], 326, 28, 230, 108, 'GUARDRAILS FIREWALL', 'll-ms-a', 'CLI / Python Gate', '<4k tok · SRP · Batch ≤15', 'timeout=60s · tag check', 'll-ms-m')
. ll_m_node(3, '', 'll-ms-b', $c['d3'], 640, 34, 220, 96, 'TIER 2 · LOCAL GPU', 'll-ms-a2', 'RTX 3090 · 24GB', 'Mistral 24B / Qwen 32B', '90% workload · $0/tok', 'll-ms-a', 'var(--ll-wave-gpu,var(--ll-accent-2))')
. '</svg>';
return ll_m_shell('hybrid', false, $m, $c, $svg, $c['d1']);
});
add_shortcode('ll_motion_blackout_pipeline', function () {
$m = ['k' => '// BLACKOUT_RESILIENT_INFRA • KYIV', 't' => '12V DC-UPS n8n → Keenetic WoL → RTX 3090 / Cloud Fallback', 'sm' => 'Grid: ON · RTX 3090: AWAKE · 0% downtime', 'sa' => 'Grid: OFF · DC-UPS 12W · Cloud Fallback OK'];
$c = [
'uk' => ['mm' => '⚡ Світло є (RTX 3090)', 'ma' => '🔋 Блекаут (DC-UPS + Cloud)',
'd1' => 'Ubuntu + n8n на 12V DC-UPS (~12W) працюють безперервно під час відключень.',
'd2' => 'Keenetic RCI API шле Wake-on-LAN, пробуджуючи RTX 3090 лише на час задач.',
'd3' => 'RTX 3090 запускає Mistral 24B / ComfyUI, робить lms unload і спить (0W).',
'd4' => 'Результат публікується у WordPress (KNUBA / LancerLab) та Telegram.',
'da' => 'Під час блекауту RTX 3090 спить (0W), а 12W Control Plane перемикає на Cloud API.'],
'ru' => ['mm' => '⚡ Сеть 220V (RTX 3090)', 'ma' => '🔋 Блэкаут (DC-UPS + Cloud)',
'd1' => 'Ubuntu + n8n на 12V DC-UPS (~12W) держат Control Plane онлайн при блэкаутах.',
'd2' => 'Keenetic RCI API шлёт Wake-on-LAN, пробуждая RTX 3090 только под задачи.',
'd3' => 'RTX 3090 запускает Mistral 24B / ComfyUI, делает lms unload и спит (0W).',
'd4' => 'Готовые события и черновики уходят в WordPress (KNUBA / LancerLab) и Telegram.',
'da' => 'При блэкауте RTX 3090 спит (0W), а 12W Control Plane переводит трафик на Cloud API.'],
'en' => ['mm' => '⚡ Grid ON (RTX 3090)', 'ma' => '🔋 Blackout (DC-UPS + Cloud)',
'd1' => 'Ubuntu + n8n on 12V DC-UPS (~12W) stay online continuously through grid outages.',
'd2' => 'Keenetic RCI API sends Wake-on-LAN to wake RTX 3090 strictly on demand.',
'd3' => 'RTX 3090 runs Mistral 24B / ComfyUI, unloads VRAM (lms unload), and sleeps (0W).',
'd4' => 'Validated outputs publish to WordPress (KNUBA / LancerLab) and Telegram.',
'da' => 'During blackouts RTX 3090 stays at 0W sleep while the 12W plane reroutes to Cloud API.'],
][ll_motion_lang()];
$svg = '<svg class="ll-mot-svg" viewBox="0 0 880 220" role="img" aria-label="' . esc_attr($m['t']) . '">' . ll_m_defs('llb')
. '<path class="ll-ms-bus" d="M206 68H244M418 68H456M632 68H670M112 114V174H314M566 174H766V114"/>'
. '<path class="ll-ff ll-om" d="M206 68H244M418 68H456" stroke="var(--ll-accent-2)" stroke-width="2.4" marker-end="url(#llb-2)"/>'
. '<path class="ll-ff ll-om" d="M632 68H670" stroke="var(--ll-accent)" stroke-width="2.4" marker-end="url(#llb-1)"/>'
. '<path class="ll-ff ll-oa" d="M112 114V174H294M588 174H766V114" stroke="var(--ll-accent-2)" stroke-width="2.5" marker-end="url(#llb-2)"/>'
. '<text class="ll-ms-a2" x="437" y="57" text-anchor="middle" font-size="9">WoL</text><text class="ll-ms-a2 ll-oa" x="212" y="164" text-anchor="middle" font-size="9.5">GRID OFF → REROUTE</text>'
. ll_m_node(1, 'is-active', 'll-ms-hi', $c['d1'], 20, 26, 184, 86, '12V DC-UPS · 12W', 'll-ms-a', 'Ubuntu + n8n', 'Always-on Control', '', 'll-ms-a', 'var(--ll-accent)')
. ll_m_node(2, 'll-da', 'll-ms-b', $c['d2'], 248, 26, 168, 86, 'RCI API · LAN', 'll-ms-a2', 'Keenetic WoL', 'Wake on demand')
. ll_m_node(3, 'll-da', 'll-ms-b', $c['d3'], 460, 26, 170, 86, 'WORKER · 24GB', 'll-ms-a', 'RTX 3090 Node', 'Mistral / ComfyUI')
. ll_m_node(4, '', 'll-ms-b', $c['d4'], 674, 26, 186, 86, 'DELIVERY · 200 OK', 'll-ms-a', 'WP + Telegram', 'KNUBA / LancerLab', '', 'll-ms-a', 'var(--ll-accent)')
. '<g class="ll-mot-node" tabindex="0" role="button" data-mot-node="5" data-desc="' . esc_attr($c['da']) . '"><rect class="ll-ms-w" x="298" y="142" width="286" height="62" rx="12" stroke-dasharray="5 3"/><text class="ll-ms-t" x="441" y="166" text-anchor="middle" font-size="11.5">Cloud API Fallback (Gemini / DeepSeek)</text><text class="ll-ms-a2" x="441" y="187" text-anchor="middle" font-size="9.5">Auto-failover when RTX 3090 = 0W SLEEP</text></g>'
. '</svg>';
return ll_m_shell('blackout', false, $m, $c, $svg, $c['d1']);
});
add_shortcode('ll_motion_energy_bus', function () {
$m = ['k' => '// CLOUDLESS_MODBUS_BUS', 't' => 'Deye RS485 / Solarman V5 (:8899) ↔ Marstek + EEPROM Guard', 'sm' => 'Write-Only-On-Change · Watchdog 60s · 0 Cloud', 'sa' => 'BLOCKED: Reg 80/91/92 · EEPROM ~100k safe'];
$c = [
'uk' => ['mm' => '⚡ Телеметрія', 'ma' => '🛡 EEPROM Guard', 'dm' => 'Локальне опитування Deye по Solarman V5 (:8899) та RS485 без хмари.', 'da' => 'Захист EEPROM (~100k циклів): запис лише при зміні + blacklist 80/91/92.'],
'ru' => ['mm' => '⚡ Телеметрия', 'ma' => '🛡 EEPROM Guard', 'dm' => 'Локальный опрос Deye по Solarman V5 (:8899) и RS485 без облака.', 'da' => 'Защита EEPROM (~100k циклов): запись при изменении + blacklist 80/91/92.'],
'en' => ['mm' => '⚡ Telemetry', 'ma' => '🛡 EEPROM Guard', 'dm' => 'Zero-cloud local polling via Solarman V5 (:8899) & isolated Modbus RS485.', 'da' => 'EEPROM guardrail (~100k cycles): write-only-on-change + blacklist 80/91/92.'],
][ll_motion_lang()];
$svg = '<svg class="ll-mot-svg" viewBox="0 0 640 114" role="img" aria-label="' . esc_attr($m['t']) . '">'
. '<path class="ll-ms-bus" d="M164 57H234M406 57H476"/><path class="ll-ff ll-om" d="M164 51H234M406 51H476" stroke="var(--ll-accent)" stroke-width="2.4"/><path class="ll-fr ll-om" d="M164 63H234M406 63H476" stroke="var(--ll-accent-2)" stroke-width="1.8"/><path class="ll-ff ll-oa" d="M406 57H442" stroke="var(--ll-accent-2)" stroke-width="2.5"/>'
. '<g class="ll-oa"><rect class="ll-ms-w" x="424" y="33" width="38" height="48" rx="8"/><text class="ll-ms-a2" x="443" y="54" text-anchor="middle" font-size="11">✕</text><text class="ll-ms-a2" x="443" y="70" text-anchor="middle" font-size="8">80/91</text></g>'
. ll_m_box('ll-ms-b', 16, 21, 146, 72, 'Solar PV / Grid', 'UDP 48899 · LAN', '0 Cloud Polling')
. ll_m_box('ll-ms-hi', 236, 17, 168, 80, 'Deye Inverter', 'RS485 / Solarman :8899', 'EEPROM Guard Active')
. ll_m_box('ll-ms-b', 478, 21, 146, 72, 'Marstek Venus-E', 'Local PWA · 551 LOC', 'Watchdog 60s', 'll-ms-a2')
. '</svg>';
return ll_m_shell('energy', true, $m, $c, $svg, $c['dm']);
});
add_shortcode('ll_motion_audio_dsp', function () {
$m = ['k' => '// SOUNDCAM_AUDIO_PIPELINE • 48KHZ', 't' => 'Dual 48 kHz → 500ms RingBuffer → Soft-Clipper → MediaMuxer', 'sm' => 'Mic + Sys 48kHz · Drift: 0 ms · 192k AAC', 'sa' => 'readOrZeroPad() · A/V Sync Locked (0 ms)'];
$c = [
'uk' => ['mm' => '▶ Живий мікс', 'ma' => '⏸ Пауза (Zero-Pad)', 'dm' => 'Два 48 кГц потоки зливаються в 500 мс RingBuffer і soft-clipper >28k.', 'da' => 'На паузі readOrZeroPad підставляє нулі — CameraX A/V не розсинхронізується.'],
'ru' => ['mm' => '▶ Живой микс', 'ma' => '⏸ Пауза (Zero-Pad)', 'dm' => 'Два 48 кГц потока сходятся в 500 мс RingBuffer и soft-clipper >28k.', 'da' => 'При паузе readOrZeroPad пишет нули — рассинхрон с CameraX исключён (0 ms).'],
'en' => ['mm' => '▶ Live Mix', 'ma' => '⏸ Pause (Zero-Pad)', 'dm' => 'Dual 48 kHz streams decouple via 500ms RingBuffer & soft-clipper (>28k).', 'da' => 'On silence, readOrZeroPad injects zeros so CameraX A/V sync stays at 0 ms.'],
][ll_motion_lang()];
$svg = '<svg class="ll-mot-svg" viewBox="0 0 640 116" role="img" aria-label="' . esc_attr($m['t']) . '">'
. '<rect class="ll-ms-b" x="14" y="15" width="128" height="36" rx="8"/><text class="ll-ms-t" x="78" y="37" text-anchor="middle" font-size="10.5">Mic 48 kHz</text>'
. '<rect class="ll-ms-b ll-da" x="14" y="65" width="128" height="36" rx="8"/><text class="ll-ms-t ll-da" x="78" y="87" text-anchor="middle" font-size="10.5">System Audio</text>'
. '<path class="ll-ms-bus" d="M142 33L218 45M142 83L218 71M304 58H352M478 58H516"/>'
. '<path class="ll-ff" d="M142 33L218 45M304 58H352M478 58H516" stroke="var(--ll-accent)" stroke-width="2.3"/>'
. '<path class="ll-ff ll-om" d="M142 83L218 71" stroke="var(--ll-wave-gpu,var(--ll-accent-2))" stroke-width="2.2"/><path class="ll-fs ll-oa" d="M142 83L218 71" stroke="var(--ll-accent-2)" stroke-width="2"/>'
. '<text class="ll-ms-a2 ll-oa" x="178" y="95" text-anchor="middle" font-size="8.5">0x00 PAD</text>'
. '<circle cx="262" cy="58" r="40" fill="var(--ll-accent-soft,var(--ll-surface))" stroke="var(--ll-border)" stroke-width="2"/><circle class="ll-rs" cx="262" cy="58" r="35" stroke="var(--ll-accent)" stroke-width="2.8"/>'
. '<text class="ll-ms-t" x="262" y="54" text-anchor="middle" font-size="10">500 ms</text><text class="ll-ms-m" x="262" y="68" text-anchor="middle" font-size="8.5">RingBuffer</text>'
. '<rect class="ll-ms-b" x="354" y="21" width="124" height="74" rx="10"/><text class="ll-ms-t" x="416" y="41" text-anchor="middle" font-size="10">Soft-Clipper</text><text class="ll-ms-m" x="416" y="55" text-anchor="middle" font-size="8.5">tanh(&gt;28,000)</text>'
. '<g fill="var(--ll-accent)"><rect class="ll-wb" x="384" y="65" width="6" height="20" rx="2"/><rect class="ll-wb" x="396" y="61" width="6" height="24" rx="2" style="animation-delay:.15s"/><rect class="ll-wb" x="408" y="59" width="6" height="26" rx="2" style="animation-delay:.3s"/><rect class="ll-wb" x="420" y="63" width="6" height="22" rx="2" style="animation-delay:.45s"/><rect class="ll-wb" x="432" y="66" width="6" height="19" rx="2" style="animation-delay:.6s"/><rect class="ll-wb" x="444" y="62" width="6" height="23" rx="2" style="animation-delay:.2s"/></g>'
. ll_m_box('ll-ms-b', 518, 23, 108, 70, 'MediaMuxer', '192k AAC+MP4', '0 ms A/V drift', 'll-ms-a')
. '</svg>';
return ll_m_shell('audio', true, $m, $c, $svg, $c['dm']);
});
add_action('wp_footer', function () {
?>
<script data-ll-pjax="motion-ui">
(function(){
if(window._llMotionCleanup){try{window._llMotionCleanup();}catch(e){}}
var io=null;
window._llMotionCleanup=function(){if(io){try{io.disconnect();}catch(e){}io=null;}};
window.llInitMotion=function(){
window._llMotionCleanup();
document.querySelectorAll('[data-ll-motion]').forEach(function(box){
if(box.dataset.llBound==='1')return;
box.dataset.llBound='1';
var descEl=box.querySelector('.ll-mot-desc'),statEl=box.querySelector('.ll-mot-stat');
var nodes=box.querySelectorAll('[data-mot-node]'),btns=box.querySelectorAll('[data-mot-mode]');
function setMode(m){
box.setAttribute('data-mode',m);
btns.forEach(function(b){b.classList.toggle('active',b.getAttribute('data-mot-mode')===m);});
if(statEl){var st=box.getAttribute(m==='alt'?'data-stat-alt':'data-stat-main');if(st)statEl.textContent=st;}
if(descEl){
if(m==='alt'&&box.getAttribute('data-desc-alt')){descEl.textContent=box.getAttribute('data-desc-alt');}
else if(m==='main'){
var an=box.querySelector('[data-mot-node].is-active');
var md=(an&&an.getAttribute('data-desc'))||box.getAttribute('data-desc-main');
if(md)descEl.textContent=md;
}
}
}
btns.forEach(function(b){b.addEventListener('click',function(){setMode(b.getAttribute('data-mot-mode')||'main');});});
nodes.forEach(function(nd){
function act(){
nodes.forEach(function(x){x.classList.remove('is-active');});
nd.classList.add('is-active');
var d=nd.getAttribute('data-desc');if(descEl&&d)descEl.textContent=d;
}
nd.addEventListener('click',act);
nd.addEventListener('keydown',function(ev){if(ev.key==='Enter'||ev.key===' '){ev.preventDefault();act();}});
});
});
var reduce=window.matchMedia&&window.matchMedia('(prefers-reduced-motion: reduce)').matches;
var revs=document.querySelectorAll('.ll-reveal');
if(!revs.length)return;
if(reduce||typeof IntersectionObserver!=='function'){
document.documentElement.classList.remove('ll-motion-io');
revs.forEach(function(el){el.classList.add('ll-in');});
return;
}
document.documentElement.classList.add('ll-motion-io');
io=new IntersectionObserver(function(es){
es.forEach(function(en){if(en.isIntersecting){en.target.classList.add('ll-in');io.unobserve(en.target);}});
},{rootMargin:'0px 0px -30px 0px',threshold:0.05});
revs.forEach(function(el){
if(el.getBoundingClientRect().top<window.innerHeight*0.98){el.classList.add('ll-in');}else{io.observe(el);}
});
};
window.llInitMotion();
})();
</script>
<?php
}, 95);
