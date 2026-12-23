<?php
/**
 * Plugin Name: LancerLab Design System (Editorial + Bento UI)
 * Description: High-craft minimalist engineering portfolio UI inspired by leerob.io, paco.me, and Linear/Vercel Bento grids.
 */
add_action('wp_head', function () {
    ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
    <?php $ll_st_css = WP_CONTENT_DIR . '/uploads/lancerlab-styles.css'; $ll_st_ver = file_exists($ll_st_css) ? filemtime($ll_st_css) : '1'; ?>
    <link id="lancerlab-css" rel="stylesheet" href="<?php echo esc_url(content_url('/uploads/lancerlab-styles.css') . '?ver=' . $ll_st_ver); ?>" />
    <script>
      (function() {
        var saved = localStorage.getItem('ll_theme');
        if (saved === 'dark') document.documentElement.setAttribute('data-theme', 'dark');
      })();
    </script>
    <?php
});

add_action('wp_footer', function () {
    ?>
    <div id="ll-read-progress"></div>
    <div id="ll-toast"></div>
    <script>
      (function() {
        var bar = document.getElementById('ll-read-progress');
        window.addEventListener('scroll', function() {
          var h = document.documentElement;
          var pct = (h.scrollTop / (h.scrollHeight - h.clientHeight || 1)) * 100;
          if (bar) bar.style.width = Math.min(100, Math.max(0, pct)) + '%';
        });

        document.addEventListener('click', function(e) {
          var tbtn = e.target && e.target.closest ? e.target.closest('#ll-theme-toggle') : null;
          if (tbtn) {
            var isDark = document.documentElement.getAttribute('data-theme') === 'dark';
            if (isDark) {
              document.documentElement.removeAttribute('data-theme');
              localStorage.setItem('ll_theme', 'light');
              tbtn.textContent = '🌙';
            } else {
              document.documentElement.setAttribute('data-theme', 'dark');
              localStorage.setItem('ll_theme', 'dark');
              tbtn.textContent = '☀️';
            }
          }
        });
        var btn = document.getElementById('ll-theme-toggle');
        if (btn && document.documentElement.getAttribute('data-theme') === 'dark') {
          btn.textContent = '☀️';
        }

        // Auto TOC, Code Copy buttons & Mailto toast (re-runnable after PJAX navigation)
        window.llInitStylesPage = function() {
          var tocSlot = document.getElementById('ll-toc-slot');
          if (tocSlot && !tocSlot.dataset.llReady) {
            tocSlot.dataset.llReady = '1';
            var headings = document.querySelectorAll('.single-post .entry-content h2');
            if (headings.length >= 2) {
              var html = '<div class="ll-toc"><div class="ll-toc-title">Contents</div><ul>';
              headings.forEach(function(h, idx) {
                var id = h.id || ('sec-' + idx);
                h.id = id;
                html += '<li><a href="#' + id + '">' + h.textContent + '</a></li>';
              });
              html += '</ul></div>';
              tocSlot.innerHTML = html;
            }
          }

          document.querySelectorAll('.single-post .entry-content pre').forEach(function(pre) {
            if (pre.parentNode && pre.parentNode.classList && pre.parentNode.classList.contains('ll-pre-wrap')) return;
            var wrap = document.createElement('div');
            wrap.className = 'll-pre-wrap';
            pre.parentNode.insertBefore(wrap, pre);
            wrap.appendChild(pre);
            var cbtn = document.createElement('button');
            cbtn.className = 'll-copy-btn';
            cbtn.type = 'button';
            cbtn.textContent = 'Copy';
            cbtn.addEventListener('click', function() {
              navigator.clipboard.writeText(pre.innerText).then(function() {
                cbtn.textContent = 'Copied!';
                setTimeout(function() { cbtn.textContent = 'Copy'; }, 1500);
              });
            });
            wrap.appendChild(cbtn);
          });

          document.querySelectorAll('a[href^="mailto:lancer454@gmail.com"]').forEach(function(a) {
            if (a.dataset.llMailBound) return;
            a.dataset.llMailBound = '1';
            a.addEventListener('click', function(ev) {
              if (navigator.clipboard) {
                ev.preventDefault();
                navigator.clipboard.writeText('lancer454@gmail.com').then(function() {
                  var t = document.getElementById('ll-toast');
                  if (t) {
                    t.textContent = 'Copied: lancer454@gmail.com';
                    t.classList.add('show');
                    setTimeout(function() { t.classList.remove('show'); }, 2200);
                  }
                });
              }
            });
          });
        };
        window.llInitStylesPage();
      })();
    </script>
    <?php
});
