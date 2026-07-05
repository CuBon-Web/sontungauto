(function () {
    "use strict";

    var PAGE_LANG = "vi";
    var LANG_LABELS = { vi: "VI", en: "EN", ko: "KO", ru: "RU" };
    var TARGET_LANGS = ["en", "ko", "ru"];

    function getCookie(name) {
        var parts = document.cookie ? document.cookie.split(";") : [];
        for (var i = 0; i < parts.length; i++) {
            var part = parts[i].trim();
            if (part.indexOf(name + "=") === 0) {
                return part.substring(name.length + 1);
            }
        }
        return "";
    }

    function setGoogtransCookie(value) {
        var host = window.location.hostname;
        var expires = new Date();
        expires.setFullYear(expires.getFullYear() + 1);
        var exp = "; expires=" + expires.toUTCString() + "; path=/";

        document.cookie = "googtrans=" + value + exp;
        if (host && host !== "localhost") {
            document.cookie = "googtrans=" + value + exp + "; domain=" + host;
            if (host.indexOf(".") !== -1) {
                document.cookie = "googtrans=" + value + exp + "; domain=." + host;
            }
        }
    }

    function deleteAllGoogtransCookies() {
        var host = window.location.hostname;
        var exp = "; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/";

        document.cookie = "googtrans=" + exp;
        if (host && host !== "localhost") {
            document.cookie = "googtrans=" + exp + "; domain=" + host;
            if (host.indexOf(".") !== -1) {
                document.cookie = "googtrans=" + exp + "; domain=." + host;
            }
        }
    }

    function getCurrentLang() {
        var value = getCookie("googtrans");
        if (!value) {
            return PAGE_LANG;
        }
        var parts = value.split("/").filter(Boolean);
        if (!parts.length) {
            return PAGE_LANG;
        }
        var target = parts[parts.length - 1];
        return TARGET_LANGS.indexOf(target) !== -1 ? target : PAGE_LANG;
    }

    function applyLang(lang) {
        if (!lang || TARGET_LANGS.indexOf(lang) === -1 && lang !== PAGE_LANG) {
            return;
        }

        if (lang === PAGE_LANG) {
            deleteAllGoogtransCookies();
        } else {
            deleteAllGoogtransCookies();
            setGoogtransCookie("/auto/" + lang);
        }

        window.location.reload();
    }

    function updateActiveState(root, lang) {
        var labelEl = root.querySelector(".gg-translate-label");
        if (labelEl) {
            labelEl.textContent = LANG_LABELS[lang] || lang.toUpperCase();
        }
        root.querySelectorAll("[data-lang]").forEach(function (btn) {
            btn.classList.toggle("is-active", btn.getAttribute("data-lang") === lang);
        });
    }

    function syncAllSwitchers(lang) {
        document.querySelectorAll("[data-gg-translate]").forEach(function (root) {
            updateActiveState(root, lang);
        });
    }

    function closeAll(except) {
        document.querySelectorAll("[data-gg-translate].is-open").forEach(function (el) {
            if (el !== except) {
                el.classList.remove("is-open");
                var toggle = el.querySelector(".gg-translate-toggle");
                if (toggle) {
                    toggle.setAttribute("aria-expanded", "false");
                }
            }
        });
    }

    function initSwitcher(root) {
        var toggle = root.querySelector(".gg-translate-toggle");
        var menu = root.querySelector(".gg-translate-menu");
        if (!toggle || !menu) {
            return;
        }

        syncAllSwitchers(getCurrentLang());

        toggle.addEventListener("click", function (e) {
            e.stopPropagation();
            var isOpen = root.classList.toggle("is-open");
            toggle.setAttribute("aria-expanded", isOpen ? "true" : "false");
            if (isOpen) {
                closeAll(root);
                root.classList.add("is-open");
            }
        });

        menu.querySelectorAll("[data-lang]").forEach(function (btn) {
            btn.addEventListener("click", function (e) {
                e.preventDefault();
                e.stopPropagation();
                var lang = btn.getAttribute("data-lang");
                if (!lang || lang === getCurrentLang()) {
                    root.classList.remove("is-open");
                    toggle.setAttribute("aria-expanded", "false");
                    return;
                }
                applyLang(lang);
            });
        });
    }

    function initAllSwitchers() {
        document.querySelectorAll("[data-gg-translate]").forEach(function (root) {
            if (!root.dataset.ggInit) {
                root.dataset.ggInit = "1";
                initSwitcher(root);
            }
        });
        syncAllSwitchers(getCurrentLang());
    }

    document.addEventListener("click", function () {
        closeAll(null);
    });

    window.googleTranslateElementInit = function () {
        if (!window.google || !google.translate || !google.translate.TranslateElement) {
            return;
        }
        new google.translate.TranslateElement(
            {
                pageLanguage: PAGE_LANG,
                includedLanguages: "en,ko,ru",
                autoDisplay: false,
                multilanguagePage: true,
                layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
            },
            "google_translate_element"
        );
        initAllSwitchers();
    };

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initAllSwitchers);
    } else {
        initAllSwitchers();
    }
})();
