/**
 * LOBCLAW LABS — Frontend ↔ Backend integration
 * 
 * Drop ini di /public_html/lobclaw.js, lalu add ke index.html & whitepaper.html:
 *   <script src="lobclaw.js" defer></script>
 * 
 * Yang dia lakuin:
 *  1. Fetch CA dari /api/ca.php → update semua .ca-display & .ca-val di page
 *  2. Fetch stats dari /api/stats.php → update .stat-counter elements
 *  3. Wire-up waitlist form (kalo ada id="waitlistForm")
 *  4. Auto-detect launch state, switch CA copy behavior
 */

(function () {
  'use strict';

  const API_BASE = '/api';

  // =====================================================
  // 1. CA SYNC — fetch CA dari server, update everywhere
  // =====================================================
  async function syncCA() {
    try {
      const res = await fetch(`${API_BASE}/ca.php`);
      const data = await res.json();
      if (!data.ok) return;

      // Update semua CA display di page
      document.querySelectorAll('[data-ca], #navCA, #mainCA, #ca').forEach(el => {
        if (el) el.textContent = data.ca;
      });

      // Update pump.fun links
      document.querySelectorAll('[data-pumpfun], a.pumpfun-btn, a.ca-action.pumpfun').forEach(el => {
        if (el && el.tagName === 'A') el.href = data.pumpfun_url;
      });

      // Update countdown target kalo ada
      if (data.launch_date_utc && window.LOBCLAW_LAUNCH_DATE !== undefined) {
        window.LOBCLAW_LAUNCH_DATE = new Date(data.launch_date_utc).getTime();
      }

      // Kalo udah live, swap "TBA" labels & enable real copy
      if (data.is_live) {
        document.querySelectorAll('[data-ca-label]').forEach(el => {
          el.textContent = 'CA';
        });
        document.querySelectorAll('[data-show-when="live"]').forEach(el => {
          el.style.display = '';
        });
        document.querySelectorAll('[data-show-when="pre_launch"]').forEach(el => {
          el.style.display = 'none';
        });
      }
    } catch (err) {
      console.warn('CA sync failed:', err);
    }
  }

  // =====================================================
  // 2. STATS SYNC — fetch live counters
  // =====================================================
  async function syncStats() {
    try {
      const res = await fetch(`${API_BASE}/stats.php`);
      const data = await res.json();
      if (!data.ok) return;

      const updates = {
        'ais-today': data.ais_built_today,
        'ais-total': data.total_ais_built,
        'builders-online': data.builders_online,
        'waitlist-count': data.waitlist_count,
      };

      Object.entries(updates).forEach(([key, value]) => {
        document.querySelectorAll(`[data-stat="${key}"]`).forEach(el => {
          el.textContent = value.toLocaleString();
        });
      });
    } catch (err) {
      console.warn('Stats sync failed:', err);
    }
  }

  // =====================================================
  // 3. WAITLIST FORM — auto-wire any #waitlistForm
  // =====================================================
  function wireWaitlistForm() {
    const form = document.getElementById('waitlistForm');
    if (!form) return;

    const status = document.getElementById('waitlistStatus');
    const submitBtn = form.querySelector('[type="submit"], button');

    function showStatus(msg, ok = true) {
      if (status) {
        status.textContent = msg;
        status.style.color = ok ? 'var(--accent, #00F0FF)' : 'var(--primary, #FF4D6D)';
      } else {
        alert(msg);
      }
    }

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      
      const formData = new FormData(form);
      const payload = {
        email: formData.get('email')?.trim() || '',
        wallet: formData.get('wallet')?.trim() || '',
        source: formData.get('source')?.trim() || 'landing',
        hp: formData.get('hp') || '',  // honeypot
      };

      if (!payload.email) {
        showStatus('Please enter your email.', false);
        return;
      }

      const originalBtnText = submitBtn ? submitBtn.textContent : '';
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Submitting...';
      }

      try {
        const res = await fetch(`${API_BASE}/waitlist.php`, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(payload),
        });
        const data = await res.json();

        if (data.ok) {
          showStatus(data.message || "You're on the list!", true);
          form.reset();
        } else {
          showStatus(data.error || 'Signup failed. Try again.', false);
        }
      } catch (err) {
        showStatus('Network error. Try again.', false);
      } finally {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.textContent = originalBtnText;
        }
      }
    });
  }

  // =====================================================
  // 4. CA COPY BUTTONS (works everywhere)
  // =====================================================
  function wireCopyButtons() {
    document.addEventListener('click', async (e) => {
      const target = e.target.closest('[data-copy-ca]');
      if (!target) return;

      // Find the CA value (always look at the [data-ca] element with the actual CA)
      const caEl = document.querySelector('[data-ca]') || document.getElementById('mainCA') || document.getElementById('navCA');
      const text = caEl ? caEl.textContent.trim() : 'TBA';
      
      // Show feedback only on button-style elements (not on the CA display itself)
      const isButton = target.tagName === 'BUTTON' || target.tagName === 'A' || target.classList.contains('ca-action') || target.classList.contains('ca-btn');
      
      if (text === 'TBA' || text === '' || text === 'NOT YET') {
        if (isButton) {
          const orig = target.innerHTML;
          target.innerHTML = 'NOT YET';
          setTimeout(() => { target.innerHTML = orig; }, 1200);
        }
        return;
      }

      try {
        await navigator.clipboard.writeText(text);
        if (isButton) {
          const orig = target.innerHTML;
          target.innerHTML = '✓ COPIED';
          setTimeout(() => { target.innerHTML = orig; }, 1500);
        } else {
          // For display-style elements, just add a "copied" class briefly
          target.classList.add('copied');
          setTimeout(() => target.classList.remove('copied'), 1500);
        }
      } catch (err) {
        console.warn('Copy failed:', err);
      }
    });
  }

  // =====================================================
  // INIT
  // =====================================================
  function init() {
    syncCA();
    syncStats();
    wireWaitlistForm();
    wireCopyButtons();

    // Re-sync CA tiap 30s deket launch
    setInterval(syncCA, 30000);
    // Re-sync stats tiap 60s
    setInterval(syncStats, 60000);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
