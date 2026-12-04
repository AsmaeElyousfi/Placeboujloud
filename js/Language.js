/* ==========================================================================
   LANGUAGE.JS — Moteur de traduction (FR / EN / AR)
   --------------------------------------------------------------------------
   Prérequis : translations.js doit être chargé AVANT ce fichier
   (il expose la variable globale `translations`).

   Fonctionnalités :
   - Applique les traductions à tous les éléments [data-i18n]
   - Traduit aussi les placeholders : [data-i18n-placeholder]
   - Traduit les attributs alt / title si besoin : [data-i18n-alt], [data-i18n-title]
   - Traduit le contenu injecté dynamiquement depuis MySQL/PHP via
     [data-i18n-dynamic] (voir la section "CONTENU DYNAMIQUE" plus bas)
   - Sauvegarde le choix dans localStorage ("boujloud_lang")
   - Bascule automatiquement le sens du document (rtl/ltr)
   - Déclenche un évènement "boujloud:langchange" pour que main.js puisse
     re-générer les parties qu'il construit lui-même (calendrier, résultats
     de recherche, boutons "afficher/masquer le trajet"...)
   ========================================================================== */

(function () {
  "use strict";

  const STORAGE_KEY = "boujloud_lang";
  const DEFAULT_LANG = "fr";
  const SUPPORTED_LANGS = ["fr", "en", "ar"];

  // ------------------------------------------------------------------
  // 1. Langue courante
  // ------------------------------------------------------------------
  function getCurrentLang() {
    const saved = localStorage.getItem(STORAGE_KEY);
    return SUPPORTED_LANGS.includes(saved) ? saved : DEFAULT_LANG;
  }

  function t(key, lang) {
    const dict = translations[lang] || translations[DEFAULT_LANG];
    if (dict && Object.prototype.hasOwnProperty.call(dict, key)) {
      return dict[key];
    }
    // Repli sur le français si la clé manque dans la langue cible
    if (lang !== DEFAULT_LANG && translations[DEFAULT_LANG][key] !== undefined) {
      console.warn(`[i18n] Clé "${key}" manquante pour "${lang}", repli sur FR.`);
      return translations[DEFAULT_LANG][key];
    }
    console.warn(`[i18n] Clé "${key}" introuvable dans le dictionnaire.`);
    return null;
  }

  // ------------------------------------------------------------------
  // 2. Application des traductions statiques (data-i18n)
  // ------------------------------------------------------------------
  function applyStaticTranslations(lang) {
    // a) Texte des éléments
    document.querySelectorAll("[data-i18n]").forEach((el) => {
      const key = el.getAttribute("data-i18n").trim();
      if (!key) return;

      const value = t(key, lang);
      if (value === null) return;

      // Sécurité : si l'élément contient d'autres éléments enfants porteurs
      // de leur propre logique (ex: un conteneur de section), on ne touche
      // PAS à son innerHTML pour ne pas détruire sa structure.
      // -> data-i18n ne doit être posé QUE sur des éléments "feuilles"
      //    (h1-h6, p, span, a, li, button, option...).
      const hasElementChildren = el.children.length > 0;

      if (value.includes("<br") || value.includes("<strong") || value.includes("<span")) {
        // Traductions autorisées à contenir un minimum de balises inline
        el.innerHTML = value;
      } else if (!hasElementChildren) {
        el.textContent = value;
      } else {
        // On ne remplace que le premier nœud texte pour ne pas casser
        // les enfants (icônes, badges, etc.)
        const firstTextNode = Array.from(el.childNodes).find(
          (n) => n.nodeType === Node.TEXT_NODE && n.textContent.trim() !== ""
        );
        if (firstTextNode) firstTextNode.textContent = value;
      }
    });

    // b) Placeholders des champs de formulaire
    document.querySelectorAll("[data-i18n-placeholder]").forEach((el) => {
      const key = el.getAttribute("data-i18n-placeholder").trim();
      const value = t(key, lang);
      if (value !== null) el.setAttribute("placeholder", value);
    });

    // c) Attributs alt / title (images, icônes)
    document.querySelectorAll("[data-i18n-alt]").forEach((el) => {
      const value = t(el.getAttribute("data-i18n-alt").trim(), lang);
      if (value !== null) el.setAttribute("alt", value);
    });
    document.querySelectorAll("[data-i18n-title]").forEach((el) => {
      const value = t(el.getAttribute("data-i18n-title").trim(), lang);
      if (value !== null) el.setAttribute("title", value);
    });

    // d) <title> de l'onglet + <html lang>
    document.title = t("page_title", lang) || document.title;
    document.documentElement.setAttribute("lang", lang);
    document.documentElement.setAttribute(
      "dir",
      lang === "ar" ? "rtl" : "ltr"
    );
  }

  // ------------------------------------------------------------------
  // 3. CONTENU DYNAMIQUE (sections PHP / MySQL : événements, artistes,
  //    calendrier). Voir le message du chat pour la modification PHP
  //    correspondante : chaque carte dynamique doit porter un attribut
  //    data-i18n-dynamic contenant du JSON avec les 3 langues, ex :
  //
  //    <article class="event-card"
  //             data-i18n-dynamic='{"fr":{"titre":"...","description":"..."},
  //                                 "en":{"titre":"...","description":"..."},
  //                                 "ar":{"titre":"...","description":"..."}}'>
  //        <h3 data-i18n-field="titre">...</h3>
  //        <p  data-i18n-field="description">...</p>
  //    </article>
  // ------------------------------------------------------------------
  function applyDynamicTranslations(lang) {
    document.querySelectorAll("[data-i18n-dynamic]").forEach((card) => {
      let data;
      try {
        data = JSON.parse(card.getAttribute("data-i18n-dynamic"));
      } catch (e) {
        console.warn("[i18n] JSON invalide dans data-i18n-dynamic", e, card);
        return;
      }

      const localized = data[lang] || data[DEFAULT_LANG];
      if (!localized) return;

      card.querySelectorAll("[data-i18n-field]").forEach((field) => {
        const fieldName = field.getAttribute("data-i18n-field");
        if (localized[fieldName] !== undefined) {
          field.textContent = localized[fieldName];
        }
      });
    });
  }

  // ------------------------------------------------------------------
  // 4. Fonction principale : change / applique la langue
  // ------------------------------------------------------------------
function changeLanguage(lang) {
  
  if (lang === 'ar') {
    document.documentElement.dir = 'rtl';
    document.documentElement.lang = 'ar';
  } else {
    document.documentElement.dir = 'ltr';
    document.documentElement.lang = lang;
  }

  // 1. Traduction dyal l-textes
  document.querySelectorAll('[data-i18n]').forEach(element => {
    const key = element.getAttribute('data-i18n');
    if (typeof translations !== 'undefined' && translations[lang] && translations[lang][key]) {
      
      // 👇 ZID HAD L-A'SṬAR HNA (L-HAL DIAL INPUT PLACEHOLDER) 👇
      if (element.tagName === 'INPUT' || element.tagName === 'TEXTAREA') {
        element.setAttribute('placeholder', translations[lang][key]);
      } else {
        element.textContent = translations[lang][key];
      }

    }
  });

  // 2. Traduction dyal [data-i18n-placeholder] (Ila knti dayrha f HTML)
  document.querySelectorAll('[data-i18n-placeholder]').forEach(element => {
    const key = element.getAttribute('data-i18n-placeholder');
    if (typeof translations !== 'undefined' && translations[lang] && translations[lang][key]) {
      element.setAttribute('placeholder', translations[lang][key]);
    }
  });

  if (typeof updateDynamicContent === 'function') {
    updateDynamicContent(lang);
  }

  localStorage.setItem('boujloud_lang', lang);

  document.dispatchEvent(
    new CustomEvent("boujloud:langchange", { detail: { lang } })
  );
}

window.changeLanguage = changeLanguage;
window.setLanguage = changeLanguage; 

window.changeLanguage = changeLanguage;

  // Exposé globalement pour l'attribut onchange="changeLanguage(this.value)"
  window.changeLanguage = changeLanguage;
  window.getCurrentLang = getCurrentLang;
  window.i18nGet = t; // utile depuis main.js : i18nGet("events.no_results", getCurrentLang())

  // ------------------------------------------------------------------
  // 5. Auto-traduction du contenu injecté après coup (AJAX / innerHTML)
  //    Utile pour la liste de recherche d'événements (#eventsList) et
  //    le calendrier (#calendarGrid), qui sont réécrits par main.js.
  // ------------------------------------------------------------------
  const observer = new MutationObserver((mutations) => {
    let shouldReapply = false;
    for (const m of mutations) {
      if (m.addedNodes.length > 0) {
        shouldReapply = true;
        break;
      }
    }
    if (shouldReapply) {
      const lang = getCurrentLang();
      applyStaticTranslations(lang);
      applyDynamicTranslations(lang);
    }
  });

  // ------------------------------------------------------------------
  // 6. Initialisation
  // ------------------------------------------------------------------
  document.addEventListener("DOMContentLoaded", () => {
    const lang = getCurrentLang();
    applyStaticTranslations(lang);
    applyDynamicTranslations(lang);

    const select = document.getElementById("langSelect");
    if (select) select.value = lang;

    // On observe les conteneurs qui sont réécrits dynamiquement en JS
    ["eventsList", "calendarGrid"].forEach((id) => {
      const node = document.getElementById(id);
      if (node) observer.observe(node, { childList: true, subtree: true });
    });
  });
})();


function updateDynamicContent(lang) {
  document.querySelectorAll('[data-i18n-dynamic]').forEach(card => {
    try {
      const translations = JSON.parse(card.getAttribute('data-i18n-dynamic'));
      
      if (translations && translations[lang]) {
        card.querySelectorAll('[data-i18n-field]').forEach(element => {
          const field = element.getAttribute('data-i18n-field');
          if (translations[lang][field]) {
            element.textContent = translations[lang][field];
          }
        });
      }
    } catch (e) {
      console.error("Erreur de lecture du JSON i18n:", e);
    }
  });
}

function setLanguage(lang) {
  document.documentElement.dir = (lang === 'ar') ? 'rtl' : 'ltr';
  document.documentElement.lang = lang;

  document.querySelectorAll('[data-i18n]').forEach(element => {
    const key = element.getAttribute('data-i18n');
    if (translations[lang] && translations[lang][key]) {
      element.textContent = translations[lang][key];
    }
  });

  updateDynamicContent(lang);

  localStorage.setItem('selectedLanguage', lang);
}