(() => {
  const normalizePath = (path) => {
    const normalized = decodeURIComponent(path).replace(/\/+$/, '');
    return normalized || '/';
  };

  const currentPath = normalizePath(window.location.pathname);
  document.querySelectorAll('.eb-nav a[href]').forEach((link) => {
    try {
      const url = new URL(link.href, window.location.href);
      if (url.origin === window.location.origin && normalizePath(url.pathname) === currentPath) {
        link.setAttribute('aria-current', 'page');
      }
    } catch (error) {
      // Ignore malformed or non-URL navigation targets.
    }
  });
})();
