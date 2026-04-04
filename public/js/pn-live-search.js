/**
 * Recherche en direct : page /recherche, menu en-tête, lexique.
 */
(function () {
  'use strict';

  var DEBOUNCE_MS = 200;

  function debounce(fn, delay) {
    var t;
    return function () {
      var ctx = this;
      var args = arguments;
      clearTimeout(t);
      t = setTimeout(function () {
        fn.apply(ctx, args);
      }, delay);
    };
  }

  function esc(s) {
    if (s == null) {
      return '';
    }
    return String(s)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function totalHits(d) {
    return (d.users || []).length + (d.lexicon || []).length + (d.articles || []).length;
  }

  function sectionUsers(users) {
    if (!users || !users.length) {
      return '';
    }
    var h = '<section class="pn-search-page__section" aria-labelledby="search-users-heading"><h2 class="pn-search-page__section-title" id="search-users-heading">Profils</h2><ul class="pn-search-page__list">';
    users.forEach(function (row) {
      h +=
        '<li class="pn-search-page__item"><a href="' +
        esc(row.url) +
        '" class="pn-search-page__link pn-search-page__link--user"><img class="pn-search-page__avatar" src="' +
        esc(row.avatar) +
        '" alt="" width="40" height="40" loading="lazy"><span class="pn-search-page__link-body"><span class="pn-search-page__link-title">' +
        esc(row.displayName) +
        '</span><span class="pn-search-page__link-meta">Classement #' +
        esc(String(row.rank)) +
        '</span></span></a></li>';
    });
    h += '</ul></section>';
    return h;
  }

  function sectionLexicon(rows) {
    if (!rows || !rows.length) {
      return '';
    }
    var h = '<section class="pn-search-page__section" aria-labelledby="search-lex-heading"><h2 class="pn-search-page__section-title" id="search-lex-heading">Lexique</h2><ul class="pn-search-page__list">';
    rows.forEach(function (row) {
      var ex = row.excerpt ? '<span class="pn-search-page__link-excerpt">' + esc(row.excerpt) + '</span>' : '';
      h +=
        '<li class="pn-search-page__item"><a href="' +
        esc(row.url) +
        '" class="pn-search-page__link"><span class="pn-search-page__link-body"><span class="pn-search-page__link-title">' +
        esc(row.title) +
        '</span>' +
        ex +
        '</span></a></li>';
    });
    h += '</ul></section>';
    return h;
  }

  function sectionArticles(rows) {
    if (!rows || !rows.length) {
      return '';
    }
    var h = '<section class="pn-search-page__section" aria-labelledby="search-art-heading"><h2 class="pn-search-page__section-title" id="search-art-heading">Articles</h2><ul class="pn-search-page__list">';
    rows.forEach(function (row) {
      var ex = row.excerpt ? '<span class="pn-search-page__link-excerpt">' + esc(row.excerpt) + '</span>' : '';
      h +=
        '<li class="pn-search-page__item"><a href="' +
        esc(row.url) +
        '" class="pn-search-page__link"><span class="pn-search-page__link-body"><span class="pn-search-page__link-title">' +
        esc(row.title) +
        '</span>' +
        ex +
        '</span></a></li>';
    });
    h += '</ul></section>';
    return h;
  }

  function renderSearchPageInner(data) {
    var q = data.q || '';
    if (data.query_too_short) {
      return '<p class="pn-search-page__notice" role="status">Saisis au moins un caractère pour lancer une recherche.</p>';
    }
    if (q === '') {
      return '<p class="pn-search-page__notice pn-search-page__notice--muted">Utilise le champ ci-dessus ou l’icône loupe dans l’en-tête.</p>';
    }
    if (totalHits(data) === 0) {
      return '<p class="pn-search-page__notice" role="status">Aucun résultat pour «&nbsp;' + esc(q) + '&nbsp;».</p>';
    }
    return (
      '<div class="pn-search-page__sections">' +
      sectionUsers(data.users) +
      sectionLexicon(data.lexicon) +
      sectionArticles(data.articles) +
      '</div>'
    );
  }

  function renderLexiconBlock(data) {
    var q = data.q || '';
    if (q === '' || data.query_too_short) {
      return '';
    }
    var rows = data.lexicon || [];
    if (rows.length === 0) {
      return '<p class="pn-lexicon-live__empty" role="status">Aucune entrée du lexique pour «&nbsp;' + esc(q) + '&nbsp;».</p>';
    }
    var h = '<p class="pn-lexicon-live__title">Résultats lexique (temps réel)</p><ul class="pn-lexicon-live__list">';
    rows.forEach(function (row) {
      var ex = row.excerpt ? '<span class="pn-lexicon-live__excerpt">' + esc(row.excerpt) + '</span>' : '';
      h +=
        '<li><a href="' +
        esc(row.url) +
        '" class="pn-lexicon-live__link"><span class="pn-lexicon-live__link-title">' +
        esc(row.title) +
        '</span>' +
        ex +
        '</a></li>';
    });
    h += '</ul>';
    return h;
  }

  function renderHeaderLive(data, searchPageUrl) {
    var q = data.q || '';
    if (q === '' || data.query_too_short) {
      return { html: '', show: false };
    }
    if (totalHits(data) === 0) {
      return {
        html: '<p class="pn-header__search-live-empty" role="status">Aucun résultat rapide.</p>',
        show: true,
      };
    }
    var items = [];
    var max = 10;
    (data.users || []).forEach(function (row) {
      if (items.length >= max) {
        return;
      }
      items.push(
        '<a href="' +
          esc(row.url) +
          '" class="pn-header__search-live-item pn-header__search-live-item--user"><img class="pn-header__search-live-avatar" src="' +
          esc(row.avatar) +
          '" alt="" width="32" height="32" loading="lazy"><span class="pn-header__search-live-text"><span class="pn-header__search-live-name">' +
          esc(row.displayName) +
          '</span><span class="pn-header__search-live-meta">Profil · #' +
          esc(String(row.rank)) +
          '</span></span></a>'
      );
    });
    (data.lexicon || []).forEach(function (row) {
      if (items.length >= max) {
        return;
      }
      items.push(
        '<a href="' +
          esc(row.url) +
          '" class="pn-header__search-live-item"><span class="pn-header__search-live-text"><span class="pn-header__search-live-name">' +
          esc(row.title) +
          '</span><span class="pn-header__search-live-meta">Lexique</span></span></a>'
      );
    });
    (data.articles || []).forEach(function (row) {
      if (items.length >= max) {
        return;
      }
      items.push(
        '<a href="' +
          esc(row.url) +
          '" class="pn-header__search-live-item"><span class="pn-header__search-live-text"><span class="pn-header__search-live-name">' +
          esc(row.title) +
          '</span><span class="pn-header__search-live-meta">Article</span></span></a>'
      );
    });
    var more =
      '<a href="' +
      esc(searchPageUrl) +
      '?q=' +
      encodeURIComponent(q) +
      '" class="pn-header__search-live-more">Tout voir sur la page Recherche</a>';
    return {
      html: '<div class="pn-header__search-live-inner" role="listbox" aria-label="Résultats rapides">' + items.join('') + '</div>' + more,
      show: true,
    };
  }

  function fetchJson(apiUrl, q, onOk, onErr) {
    var url = apiUrl + (apiUrl.indexOf('?') >= 0 ? '&' : '?') + 'q=' + encodeURIComponent(q);
    fetch(url, {
      method: 'GET',
      headers: { Accept: 'application/json' },
      credentials: 'same-origin',
    })
      .then(function (r) {
        if (!r.ok) {
          throw new Error('bad status');
        }
        return r.json();
      })
      .then(onOk)
      .catch(function () {
        if (onErr) {
          onErr();
        }
      });
  }

  document.addEventListener('DOMContentLoaded', function () {
    var pageRoot = document.getElementById('pn-search-live-root');
    if (pageRoot) {
      var api = pageRoot.getAttribute('data-search-api');
      var inner = document.getElementById('pn-search-live-inner');
      var input = document.getElementById('pn-search-page-q');
      if (api && inner && input) {
        var req = 0;
        var run = debounce(function () {
          var my = ++req;
          var q = input.value.trim();
          fetchJson(api, q, function (data) {
            if (my !== req) {
              return;
            }
            inner.innerHTML = renderSearchPageInner(data);
          });
        }, DEBOUNCE_MS);
        input.addEventListener('input', run);
        input.addEventListener('search', run);
        if (input.value.trim() !== '') {
          input.dispatchEvent(new Event('input', { bubbles: true }));
        }
      }
    }

    document.querySelectorAll('[data-pn-header-search]').forEach(function (wrap) {
      var api = wrap.getAttribute('data-search-api');
      var pageUrl = wrap.getAttribute('data-search-page') || '/recherche';
      var input = wrap.querySelector('.pn-header__search-input');
      var live = wrap.querySelector('.pn-header__search-live');
      if (!api || !input || !live) {
        return;
      }
      var req = 0;
      var run = debounce(function () {
        var my = ++req;
        var q = input.value.trim();
        if (q === '') {
          live.innerHTML = '';
          live.setAttribute('hidden', 'hidden');
          return;
        }
        fetchJson(api, q, function (data) {
          if (my !== req) {
            return;
          }
          var out = renderHeaderLive(data, pageUrl);
          live.innerHTML = out.html;
          if (out.show) {
            live.removeAttribute('hidden');
          } else {
            live.setAttribute('hidden', 'hidden');
          }
        });
      }, DEBOUNCE_MS);
      input.addEventListener('input', run);
      input.addEventListener('search', run);
    });

    var lexRoot = document.getElementById('pn-lexicon-live-root');
    if (lexRoot) {
      var apiLex = lexRoot.getAttribute('data-search-api');
      var outEl = document.getElementById('pn-lexicon-live');
      var inputLex = document.getElementById('lexicon-q');
      if (apiLex && outEl && inputLex) {
        var reqL = 0;
        var runL = debounce(function () {
          var my = ++reqL;
          var q = inputLex.value.trim();
          if (q === '') {
            outEl.innerHTML = '';
            return;
          }
          fetchJson(apiLex, q, function (data) {
            if (my !== reqL) {
              return;
            }
            outEl.innerHTML = renderLexiconBlock(data);
          });
        }, DEBOUNCE_MS);
        inputLex.addEventListener('input', runL);
        inputLex.addEventListener('search', runL);
        if (inputLex.value.trim() !== '') {
          inputLex.dispatchEvent(new Event('input', { bubbles: true }));
        }
      }
    }
  });
})();
