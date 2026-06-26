(function () {
    const savedTheme = localStorage.getItem('ecoteschi_theme');
    if (savedTheme === 'dark' || savedTheme === 'light') {
        document.documentElement.setAttribute('data-theme', savedTheme);
    }
})();

function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    if (!sidebar) return;
    sidebar.classList.toggle('open');
    if (overlay) overlay.classList.toggle('show');
}

document.addEventListener('DOMContentLoaded', function () {
    const btn = document.getElementById('themeToggle');
    if (btn) {
        btn.addEventListener('click', function () {
            const current = document.documentElement.getAttribute('data-theme');
            const systemDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            let next = 'dark';
            if (current === 'dark') next = 'light';
            else if (current === 'light') next = systemDark ? 'dark' : 'dark';
            document.documentElement.setAttribute('data-theme', next);
            localStorage.setItem('ecoteschi_theme', next);
        });
    }

    document.querySelectorAll('.reveal').forEach((el, i) => {
        el.style.animationDelay = (i * 60) + 'ms';
    });
});


// Mejoras visuales ligeras para opciones de perfil
(function(){
  const radios = document.querySelectorAll('.animal-option input[type="radio"]');
  radios.forEach(radio => {
    radio.addEventListener('change', () => {
      document.querySelectorAll('.animal-option').forEach(el => el.classList.remove('selected'));
      radio.closest('.animal-option')?.classList.add('selected');
    });
  });
})();
