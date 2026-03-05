document.addEventListener("DOMContentLoaded", () => {
    const isTouchDevice = !!(window.Modernizr && Modernizr.touch);

    // Dropdown hover
    document.querySelectorAll(".nav .dropdown").forEach((dropdown) => {
        const menu = dropdown.querySelector("ul");
        if (!menu) return;
        dropdown.addEventListener("mouseenter", () => {
            menu.style.visibility = "visible";
            menu.style.display = "block";
        });
        dropdown.addEventListener("mouseleave", () => {
            menu.style.display = "none";
        });
    });

    // Sticky header behavior
    if (!isTouchDevice) {
        const headerWrapper = document.querySelector(".header-wrapper");
        const transparentHeader = document.querySelector(".header-wrapper.header-transparent");
        const headerStyle02 = document.querySelector(".header-style02");
        const topBar = document.getElementById("top-bar-wrapper");
        const mainNav = document.querySelector(".header-style01 .main-nav");
        const logoBorder = document.querySelector(".sticky-logo-wrapper .logo-border");

        // marginTop: defer to after load + rAF so all CSS is settled before reading offsetHeight (avoids forced reflow)
        window.addEventListener("load", () => {
            requestAnimationFrame(() => {
                if (headerWrapper) {
                    const next = headerWrapper.nextElementSibling;
                    if (next && next.id !== "mobile-header") {
                        next.style.marginTop = `${headerWrapper.offsetHeight}px`;
                    }
                }
            });
        }, { once: true });

        const onScroll = () => {
            const scrollTop = window.scrollY || document.documentElement.scrollTop;
            const transparentHeight = transparentHeader ? transparentHeader.offsetHeight : 0;
            const headerStyle02Height = headerStyle02 ? headerStyle02.offsetHeight : 0;
            const topBarHeight = topBar ? topBar.offsetHeight : 0;

            if (scrollTop > transparentHeight) {
                transparentHeader && transparentHeader.classList.add("solid-color");
                mainNav && (mainNav.style.marginTop = "35px");
                logoBorder && logoBorder.classList.add("logo-border-1");
            } else {
                transparentHeader && transparentHeader.classList.remove("solid-color");
                mainNav && (mainNav.style.marginTop = "35px");
                logoBorder && logoBorder.classList.remove("logo-border-1");
            }

            if (headerWrapper) {
                headerWrapper.style.top = scrollTop > headerStyle02Height ? `${-(topBarHeight + 20)}px` : "0";
            }
        };

        window.addEventListener("scroll", onScroll, { passive: true });
        if ((window.scrollY || document.documentElement.scrollTop) > 0) onScroll();
    }

    // Tabs
    document.querySelectorAll(".tabs").forEach((tabsEl) => {
        const tabItems = tabsEl.querySelectorAll("li");
        const contentWrap = tabsEl.nextElementSibling;
        if (!contentWrap || !contentWrap.classList.contains("tab-content-wrap")) return;
        const panels = contentWrap.querySelectorAll(".tab-content");
        panels.forEach((panel) => (panel.style.display = "none"));
        if (tabItems[0]) tabItems[0].classList.add("active");
        if (panels[0]) panels[0].style.display = "block";

        tabsEl.addEventListener("click", (event) => {
            const li = event.target.closest("li");
            if (!li || !tabsEl.contains(li)) return;
            event.preventDefault();

            tabItems.forEach((item) => item.classList.remove("active"));
            li.classList.add("active");
            panels.forEach((panel) => (panel.style.display = "none"));

            const anchor = li.querySelector("a[href^='#']");
            if (!anchor) return;
            const target = contentWrap.querySelector(anchor.getAttribute("href"));
            if (target) target.style.display = "block";
        });
    });

    // Accordion
    document.querySelectorAll(".accordion").forEach((accordion) => {
        accordion.querySelectorAll(".content").forEach((content) => (content.style.display = "none"));
        const activeTitle = accordion.querySelector(".title.active");
        if (activeTitle && activeTitle.nextElementSibling) {
            activeTitle.nextElementSibling.style.display = "block";
        }

        accordion.addEventListener("click", (event) => {
            const title = event.target.closest(".title");
            if (!title || !accordion.contains(title)) return;
            event.preventDefault();

            accordion.querySelectorAll(".title").forEach((t) => t.classList.remove("active"));
            accordion.querySelectorAll(".content").forEach((c) => (c.style.display = "none"));

            const next = title.nextElementSibling;
            if (next && next.classList.contains("content")) {
                title.classList.add("active");
                next.style.display = "block";
            }
        });
    });

    // Scroll-up button
    const scrollUp = document.querySelector(".scroll-up");
    if (scrollUp) {
        const toggleScrollUp = () => {
            scrollUp.style.display = (window.scrollY || document.documentElement.scrollTop) > 100 ? "block" : "none";
        };
        window.addEventListener("scroll", toggleScrollUp, { passive: true });
        toggleScrollUp();
        scrollUp.addEventListener("click", (event) => {
            event.preventDefault();
            window.scrollTo({ top: 0, behavior: "smooth" });
        });
    }

    // Ensure animated elements are visible even without waypoint plugin
    if (document.querySelector(".animated")) {
        document.querySelectorAll(".animated").forEach((el) => {
            if (!el.style.opacity || el.style.opacity === "0") {
                el.style.opacity = "1";
            }
        });
    }

    // Geometry reads + SVG replacement deferred to window.load to avoid forced reflow
    // during DOMContentLoaded while async CSS (Bootstrap) may still be applying.
    window.addEventListener("load", () => {
        // Hover details center offset — rAF avoids forced reflow after CSS application
        requestAnimationFrame(() => {
            const hoverDetails = document.querySelector(".hover-details");
            if (hoverDetails) {
                const width = hoverDetails.getBoundingClientRect().width / 2;
                hoverDetails.style.marginLeft = `-${width}px`;
            }
        });

        // Replace SVG images with inline SVG — run idle so it doesn't block load metrics
        const replaceWithInlineSvg = async (img) => {
            const src = img.getAttribute("src");
            if (!src || !src.endsWith(".svg")) return;
            try {
                const response = await fetch(src, { cache: "force-cache" });
                if (!response.ok) return;
                const text = await response.text();
                const parser = new DOMParser();
                const doc = parser.parseFromString(text, "image/svg+xml");
                const svg = doc.querySelector("svg");
                if (!svg) return;
                if (img.id) svg.id = img.id;
                if (img.className) svg.setAttribute("class", `${img.className} replaced-svg`);
                svg.removeAttribute("xmlns:a");
                img.replaceWith(svg);
            } catch (_) {
                // Ignore fetch/parser failures to avoid breaking page rendering.
            }
        };

        const runSvgReplacement = () => {
            document.querySelectorAll("img.svg-white, .icon-container img").forEach((img) => {
                replaceWithInlineSvg(img);
            });
        };

        if ("requestIdleCallback" in window) {
            requestIdleCallback(runSvgReplacement, { timeout: 2000 });
        } else {
            setTimeout(runSvgReplacement, 200);
        }
    }, { once: true });
});
