(function () {
  function initTwinSidebar() {
    var sidebar = document.querySelector(".twin-sidebar");
    if (!sidebar) return;

    var icons = sidebar.querySelectorAll(".rail-icon[data-menu]");
    var menus = sidebar.querySelectorAll(".twin-menu");
    var collapseBtn = document.querySelector(".twin-collapse");
    var mobileToggle = document.querySelector(".twin-mobile-toggle");
    var backdrop = document.querySelector(".twin-backdrop");

    icons.forEach(function (btn) {
      btn.addEventListener("click", function () {
        var key = btn.getAttribute("data-menu");

        icons.forEach(function (i) {
          i.classList.remove("active");
        });
        menus.forEach(function (m) {
          m.classList.remove("active");
        });

        btn.classList.add("active");
        var menu = sidebar.querySelector('.twin-menu[data-menu="' + key + '"]');
        if (menu) menu.classList.add("active");

        sidebar.classList.remove("is-collapsed");
        document.body.classList.remove("twin-collapsed");
        if (collapseBtn) collapseBtn.classList.remove("active");
      });
    });

    if (collapseBtn) {
      collapseBtn.addEventListener("click", function () {
        var collapsed = sidebar.classList.toggle("is-collapsed");
        document.body.classList.toggle("twin-collapsed", collapsed);
        collapseBtn.classList.toggle("active", collapsed);
      });
    }

    function openMobile() {
      sidebar.classList.add("is-open");
      if (backdrop) backdrop.classList.add("show");
    }

    function closeMobile() {
      sidebar.classList.remove("is-open");
      if (backdrop) backdrop.classList.remove("show");
    }

    if (mobileToggle) mobileToggle.addEventListener("click", openMobile);
    if (backdrop) backdrop.addEventListener("click", closeMobile);

    var currentPath = (location.pathname.replace(/\/+$/, "") || "/").toLowerCase();
    var activeLink = null;
    var bestLength = -1;

    menus.forEach(function (menu) {
      menu.querySelectorAll("a[href]").forEach(function (a) {
        var hrefPath;
        try {
          hrefPath = new URL(a.getAttribute("href"), location.origin).pathname.replace(/\/+$/, "").toLowerCase();
        } catch (e) {
          hrefPath = (a.getAttribute("href") || "").split("?")[0].split("#")[0].toLowerCase();
        }
        if (!hrefPath) return;
        if (currentPath === hrefPath || currentPath.indexOf(hrefPath + "/") === 0) {
          if (hrefPath.length > bestLength) {
            bestLength = hrefPath.length;
            activeLink = a;
          }
        }
      });
    });

    if (activeLink) {
      menus.forEach(function (menu) {
        menu.querySelectorAll("a[href]").forEach(function (a) {
          if (a.parentElement) a.parentElement.classList.remove("active");
        });
      });
      icons.forEach(function (i) {
        i.classList.remove("active");
      });
      menus.forEach(function (m) {
        m.classList.remove("active");
      });

      activeLink.parentElement.classList.add("active");

      var parentMenu = activeLink.closest(".twin-menu");
      if (parentMenu) {
        parentMenu.classList.add("active");
        var activeIcon = sidebar.querySelector(
          '.rail-icon[data-menu="' + parentMenu.getAttribute("data-menu") + '"]'
        );
        if (activeIcon) activeIcon.classList.add("active");
      }
    }
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initTwinSidebar);
  } else {
    initTwinSidebar();
  }
})();
