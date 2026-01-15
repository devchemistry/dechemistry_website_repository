<?php
// ================= GLOBAL HEADER (INDEPENDENT) =================

// Use global config (BASE_URL is currently a FULL URL in your config.php)
include_once __DIR__ . '/config.php';

// Convert full BASE_URL into a PATH-only base for internal links + active highlighting
// Example:
// BASE_URL = "http://localhost/DevChemistry.in-website"
// BASE_PATH becomes "/DevChemistry.in-website"
$BASE_PATH = parse_url(BASE_URL, PHP_URL_PATH);
$BASE_PATH = rtrim($BASE_PATH ?? '', '/');
if ($BASE_PATH === '') { $BASE_PATH = ''; }
?>

<style>
/* ================= HEADER STYLES ================= */

.site-header {
  background-color: #ffffff;
  border-bottom: 1px solid #e5e5e5;

  /* Sticky header */
  position: sticky;
  top: 0;
  z-index: 1000;
}

.header-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 14px 20px;
  display: flex;
  align-items: center;
  justify-content: space-between;
}

/* LOGO */
.logo a {
  text-decoration: none;
  font-size: 20px;
  font-weight: 700;
  color: #2E5367;
}

/* NAV */
.main-nav {
  position: relative;
}

/* ✅ CRITICAL FIX:
   Only top-level UL should be flex.
   This prevents dropdown UL from becoming horizontal. */
.main-nav > ul {
  list-style: none;
  display: flex;
  align-items: center;
  gap: 22px;
  margin: 0;
  padding: 0;
}

.main-nav a {
  text-decoration: none;
  font-size: 15px;
  font-weight: 500;
  color: #2E5367;
}

.main-nav a:hover {
  color: #0A7DB2;
}

/* Active link highlighting */
.main-nav a.active {
  color: #0A7DB2;
  font-weight: 700;
}

/* CTA */
.nav-cta {
  background-color: #2E5367;
  color: #ffffff !important;
  padding: 8px 16px;
  border-radius: 4px;
  font-size: 14px;
}

.nav-cta:hover {
  background-color: #0A7DB2;
}

/* DROPDOWN */
.has-dropdown {
  position: relative;
}

.dropdown-head {
  display: flex;
  align-items: center;
  gap: 6px;
}

.dropdown-toggle {
  background: none;
  border: none;
  cursor: pointer;
  font-size: 14px;
  line-height: 1;
  color: #2E5367;
  padding: 6px 6px;
}

.dropdown-toggle:hover {
  color: #0A7DB2;
}

/* Smooth dropdown animation (opacity + translate) */
.dropdown {
  position: absolute;
  top: calc(100% + 8px);
  left: 0;
  min-width: 220px;
  background-color: #ffffff;
  border: 1px solid #e5e5e5;
  z-index: 999;
  border-radius: 6px;
  padding: 6px 0;

  /* Animation setup */
  opacity: 0;
  transform: translateY(-6px);
  pointer-events: none;

  /* IMPORTANT: dropdown must be vertical always */
  display: block;
}

.has-dropdown.open > .dropdown {
  opacity: 1;
  transform: translateY(0);
  pointer-events: auto;
  transition: opacity 180ms ease, transform 180ms ease;
}

.dropdown li {
  margin: 0;
  padding: 0;
}

.dropdown li a {
  display: block;
  padding: 10px 14px;
  font-size: 14px;
  color: #2E5367;
}

.dropdown li a:hover {
  background: #f5f7f9;
  color: #0A7DB2;
}

/* MOBILE */
.menu-toggle {
  display: none;
  background: none;
  border: none;
  font-size: 26px;
  cursor: pointer;
  color: #2E5367;
}

/* Overlay behind mobile menu */
.nav-overlay {
  display: none;
}

/* Desktop hover support for dropdown */
@media (min-width: 901px) {
  .has-dropdown:hover > .dropdown {
    opacity: 1;
    transform: translateY(0);
    pointer-events: auto;
    transition: opacity 180ms ease, transform 180ms ease;
  }
}

/* RESPONSIVE */
@media (max-width: 900px) {
  .menu-toggle {
    display: block;
  }

  .main-nav {
    position: absolute;
    top: 64px;
    left: 0;
    right: 0;
    background-color: #ffffff;
    display: none;
    border-top: 1px solid #e5e5e5;
    z-index: 1001;
  }

  .main-nav.active {
    display: block;
  }

  .main-nav > ul {
    flex-direction: column;
    align-items: flex-start;
    padding: 20px;
    gap: 14px;
  }

  /* Mobile overlay shown only when nav is active */
  .nav-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.35);
    display: none;
    z-index: 1000;
  }

  .nav-overlay.active {
    display: block;
  }

  /* Mobile dropdown becomes inline stacked list */
  .dropdown {
    position: static;
    border: none;
    padding: 6px 0 6px 14px;
    min-width: unset;
    border-radius: 0;

    /* Keep animation but make it simple */
    transform: none;
    opacity: 1;
    pointer-events: auto;
    display: none;
  }

  .has-dropdown.open > .dropdown {
    display: block;
  }
}
</style>

<!-- ================= HEADER START ================= -->
<header class="site-header" role="banner">
  <div class="header-container">

    <!-- LOGO -->
    <div class="logo">
      <a href="<?php echo BASE_URL; ?>/" aria-label="DEV CHEMISTRY Home">DEV CHEMISTRY</a>
    </div>

    <!-- NAVIGATION -->
    <nav class="main-nav" id="mainNav" aria-label="Primary Navigation">
      <ul class="nav-list">
        <li><a href="<?php echo BASE_URL; ?>/">Home</a></li>

        <!-- DROPDOWN -->
        <li class="has-dropdown">
          <div class="dropdown-head">
            <a href="<?php echo BASE_URL; ?>/courses/" class="dropdown-parent-link">Courses</a>

            <button
              class="dropdown-toggle"
              type="button"
              aria-label="Toggle Courses menu"
              aria-expanded="false"
              aria-controls="coursesDropdown"
              data-dropdown-toggle="coursesDropdown"
            >
              &#9662;
            </button>
          </div>

          <ul class="dropdown" id="coursesDropdown" aria-label="Courses submenu">
            <li><a href="<?php echo BASE_URL; ?>/courses/jee/">JEE Coaching</a></li>
            <li><a href="<?php echo BASE_URL; ?>/courses/neet/">NEET Coaching</a></li>
            <li><a href="<?php echo BASE_URL; ?>/courses/class-9-10/">Class 9–10</a></li>
            <li><a href="<?php echo BASE_URL; ?>/courses/class-11-12/">Class 11–12</a></li>
          </ul>
        </li>

        <li><a href="<?php echo BASE_URL; ?>/about/">About Us</a></li>
        <li><a href="<?php echo BASE_URL; ?>/resources/">Resources</a></li>
        <li><a href="<?php echo BASE_URL; ?>/faqs/">FAQs</a></li>
        <li><a href="<?php echo BASE_URL; ?>/blog/">Blog</a></li>
        <li><a href="<?php echo BASE_URL; ?>/contact/" class="nav-cta">Enquire</a></li>
      </ul>
    </nav>

    <!-- MOBILE TOGGLE -->
    <button
      class="menu-toggle"
      id="menuToggle"
      aria-label="Toggle navigation"
      aria-expanded="false"
      aria-controls="mainNav"
      type="button"
    >
      &#9776;
    </button>

  </div>

  <!-- MOBILE OVERLAY -->
  <div class="nav-overlay" id="navOverlay" aria-hidden="true"></div>
</header>
<!-- ================= HEADER END ================= -->

<script>
// ================= HEADER SCRIPT (PRODUCTION SAFE) =================
(function () {
  function closeAllDropdowns() {
    document.querySelectorAll(".has-dropdown.open").forEach((li) => {
      li.classList.remove("open");
      const btn = li.querySelector(".dropdown-toggle");
      if (btn) btn.setAttribute("aria-expanded", "false");
    });
  }

  function closeMobileMenu() {
    const nav = document.getElementById("mainNav");
    const toggle = document.getElementById("menuToggle");
    const overlay = document.getElementById("navOverlay");

    if (nav) nav.classList.remove("active");
    if (toggle) toggle.setAttribute("aria-expanded", "false");
    if (overlay) overlay.classList.remove("active");
  }

  function openMobileMenu() {
    const nav = document.getElementById("mainNav");
    const toggle = document.getElementById("menuToggle");
    const overlay = document.getElementById("navOverlay");

    if (nav) nav.classList.add("active");
    if (toggle) toggle.setAttribute("aria-expanded", "true");
    if (overlay) overlay.classList.add("active");
  }

  function isMobileView() {
    return window.matchMedia("(max-width: 900px)").matches;
  }

  // Active page highlighting (works even when BASE_URL is a full domain)
  function setActiveNavLink() {
    const nav = document.getElementById("mainNav");
    if (!nav) return;

    const currentPath = window.location.pathname.replace(/\/$/, "") || "/";

    nav.querySelectorAll("a").forEach((a) => {
      const href = a.getAttribute("href");
      if (!href) return;

      // Convert absolute URL to path if needed
      let hrefPath = href;
      try {
        hrefPath = new URL(href, window.location.origin).pathname;
      } catch (e) {}

      hrefPath = hrefPath.replace(/\/$/, "");

      a.classList.remove("active");

      if (hrefPath === currentPath) {
        a.classList.add("active");
      }
    });
  }

  // Event delegation
  document.addEventListener("click", function (e) {
    const menuToggle = e.target.closest("#menuToggle");
    const dropdownBtn = e.target.closest(".dropdown-toggle");
    const overlay = e.target.closest("#navOverlay");
    const clickedNavLink = e.target.closest("#mainNav a");

    // Overlay click closes everything
    if (overlay) {
      closeAllDropdowns();
      closeMobileMenu();
      return;
    }

    // Mobile menu toggle
    if (menuToggle) {
      const nav = document.getElementById("mainNav");
      if (!nav) return;

      const isOpen = nav.classList.contains("active");
      if (isOpen) {
        closeAllDropdowns();
        closeMobileMenu();
      } else {
        openMobileMenu();
      }
      return;
    }

    // Dropdown toggle
    if (dropdownBtn) {
      const parentLi = dropdownBtn.closest(".has-dropdown");
      if (!parentLi) return;

      const isOpen = parentLi.classList.contains("open");

      // Close other dropdowns
      closeAllDropdowns();

      // Toggle this one
      if (!isOpen) {
        parentLi.classList.add("open");
        dropdownBtn.setAttribute("aria-expanded", "true");
      } else {
        parentLi.classList.remove("open");
        dropdownBtn.setAttribute("aria-expanded", "false");
      }
      return;
    }

    // Close mobile menu after clicking any link (mobile only)
    if (clickedNavLink && isMobileView()) {
      closeAllDropdowns();
      closeMobileMenu();
      return;
    }

    // Click outside nav closes dropdowns (desktop behavior)
    const clickedInsideNav = e.target.closest("#mainNav");
    if (!clickedInsideNav) {
      closeAllDropdowns();
      if (isMobileView()) closeMobileMenu();
    }
  });

  // ESC closes everything
  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") {
      closeAllDropdowns();
      closeMobileMenu();
    }
  });

  // Close dropdowns on resize
  window.addEventListener("resize", function () {
    closeAllDropdowns();
    if (!isMobileView()) {
      closeMobileMenu();
    }
  });

  // Run active link highlighter after DOM is ready
  setActiveNavLink();
})();
</script>
