/* =============================================
   Hirang Pilipino – main.js
   ============================================= */

document.addEventListener('DOMContentLoaded', function () {

    // ── Hide Loading Screen ──────────────────────────────────────────
    const loadingScreen = document.getElementById('loading-screen');
    if (loadingScreen) {
        // Small delay to ensure animations are smooth
        setTimeout(function() {
            loadingScreen.classList.add('hidden');
        }, 800);
    }

    // ── Password Visibility Toggle ──────────────────────────────────
    const togglePassword = document.getElementById('toggle-password');
    const passwordInput = document.getElementById('password');

    if (togglePassword && passwordInput) {
        togglePassword.addEventListener('click', function () {
            // Toggle the type attribute
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Toggle the eye icon (optional: you could use different icons)
            this.textContent = type === 'password' ? '👁️' : '🙈';
        });
    }

    // ── Staggered entrance for results cards ──────────────────────────
    const cards = document.querySelectorAll('.stagger-item');
    cards.forEach(function (card, index) {
        setTimeout(function () {
            card.classList.add('visible');
        }, 150 * index); // Stagger every 150ms
    });

    // ── Filtering and Search Logic ──────────────────────────────────
    const filterBtns = document.querySelectorAll('.filter-btn');
    const searchInput = document.getElementById('brgy-search');
    const brgyCards = document.querySelectorAll('.brgy-card');

    function filterCards() {
        const activeFilter = document.querySelector('.filter-btn.active').getAttribute('data-filter');
        const searchTerm = searchInput.value.toLowerCase();

        brgyCards.forEach(card => {
            const cardType = card.getAttribute('data-type');
            const cardName = card.getAttribute('data-name');
            
            const matchesFilter = (activeFilter === 'all' || cardType === activeFilter);
            const matchesSearch = cardName.includes(searchTerm);

            if (matchesFilter && matchesSearch) {
                card.style.display = 'block';
                // Trigger animation if not already visible
                setTimeout(() => card.classList.add('visible'), 50);
            } else {
                card.style.display = 'none';
            }
        });
    }

    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            filterCards();
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', filterCards);
    }

    // ── Graphic Bar Fill Animation ──────────────────────────────────
    const graphicFills = document.querySelectorAll('.graphic-bar-fill');
    graphicFills.forEach(function (fill) {
        const target = fill.getAttribute('data-width');
        setTimeout(function () {
            fill.style.width = target + '%';
        }, 600);
    });

    // ── Smooth progress bar animation on load ──────────────────────────
    const progressFills = document.querySelectorAll('.progress-bar-fill');
    progressFills.forEach(function (fill) {
        const target = fill.style.width;
        fill.style.width = '0%';
        setTimeout(function () {
            fill.style.width = target;
        }, 500);
    });

    // ── Smooth scroll for anchor links ───────────────────────────────────
    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
        anchor.addEventListener('click', function (e) {
            var target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    // ── Auto-refresh live results every 30 seconds ───────────────────────
    var REFRESH_INTERVAL = 30000;

    function refreshResults() {
        // Only run on results page
        if (!document.querySelector('.brgy-grid')) return;

        fetch(window.location.href + '?format=json')
            .then(function (res) {
                var ct = res.headers.get('Content-Type') || '';
                if (!ct.includes('application/json')) return;
                return res.json();
            })
            .then(function (data) {
                if (!data) return;
                updateLiveIndicator();
                console.log('Results refreshed at', new Date().toLocaleTimeString());
                // In a real app, you would update the DOM here
            })
            .catch(function (err) {
                console.warn('Refresh failed:', err);
            });
    }

    function updateLiveIndicator() {
        var dot = document.querySelector('.live-dot');
        if (!dot) return;
        dot.style.background = '#FCD116'; // Flash Yellow on update
        setTimeout(function () { dot.style.background = '#CE1126'; }, 800);
    }

    setInterval(refreshResults, REFRESH_INTERVAL);

    // ── Navbar shadow on scroll ───────────────────────────────────────────
    var navbar = document.querySelector('.navbar');
    window.addEventListener('scroll', function () {
        if (window.scrollY > 10) {
            navbar.style.boxShadow = '0 2px 12px rgba(0,0,0,0.08)';
        } else {
            navbar.style.boxShadow = 'none';
        }
    });

});
