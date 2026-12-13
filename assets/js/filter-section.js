document.addEventListener('DOMContentLoaded', () => {
  const sections = document.querySelectorAll('.filter-section');
  const scrollLinks = document.querySelectorAll('[data-scroll-to]');

  const storageKey = 'projecttheme-color-mode';

  scrollLinks.forEach((link) => {
    link.addEventListener('click', (event) => {
      const target = document.getElementById(link.dataset.scrollTo);
      if (!target) {
        return;
      }

      event.preventDefault();
      target.scrollIntoView({
        behavior: 'smooth',
        block: 'start',
      });
      window.history.replaceState(null, '', `#${link.dataset.scrollTo}`);
    });
  });

  const cookieMode = document.cookie.match(/(?:^|; )projecttheme_color_mode=(dark|light)(?:;|$)/);
  const storedMode = localStorage.getItem(storageKey) || (cookieMode && cookieMode[1]);
  const getInitialMode = () => {
    if (storedMode === 'light' || storedMode === 'dark') {
      return storedMode;
    }
    return sections[0]?.dataset.defaultMode === 'light' ? 'light' : 'dark';
  };

  const setColorMode = (mode) => {
    document.documentElement.dataset.colorMode = mode;
    localStorage.setItem(storageKey, mode);
    document.cookie = `projecttheme_color_mode=${mode};path=/;max-age=${60 * 60 * 24 * 365};SameSite=Lax`;

    document.querySelectorAll('.page-header__video[data-dark-src][data-light-src], .fym-page-background__video[data-dark-src][data-light-src]').forEach((video) => {
      if (video.dataset.activeMode === mode) {
        return;
      }

      const nextSrc = mode === 'light' ? video.dataset.lightSrc : video.dataset.darkSrc;
      if (!nextSrc) {
        return;
      }

      video.pause();
      video.removeAttribute('src');
      video.src = nextSrc;
      video.dataset.activeMode = mode;
      video.load();
      video.play().catch(() => {});
    });

    sections.forEach((section) => {
      section.querySelector('.filter-section__mode-input').checked = mode === 'light';
    });
  };

  const initialMode = getInitialMode();
  setColorMode(initialMode);

  sections.forEach((section) => {
    section.querySelectorAll('.filter-section__category').forEach((button) => {
      button.addEventListener('click', () => {
        const wasSelected = button.getAttribute('aria-pressed') === 'true';
        const selectedValue = wasSelected ? '' : button.dataset.filterValue;

        section.querySelectorAll('.filter-section__category').forEach((categoryButton) => {
          categoryButton.setAttribute('aria-pressed', String(categoryButton === button && !wasSelected));
        });

        document.querySelectorAll('[data-font-category], [data-filter-category]').forEach((item) => {
          const itemCategories = `${item.dataset.fontCategory || ''} ${item.dataset.filterCategory || ''}`
            .split(/[\s,]+/)
            .filter(Boolean);

          item.classList.toggle('filter-section__item-hidden', Boolean(selectedValue) && !itemCategories.includes(selectedValue));
        });

        document.dispatchEvent(new CustomEvent('projecttheme:font-filter-change', {
          detail: { category: selectedValue || null },
        }));
      });
    });

    const modeInput = section.querySelector('.filter-section__mode-input');
    modeInput.addEventListener('change', () => {
      setColorMode(modeInput.checked ? 'light' : 'dark');
    });
  });
});
