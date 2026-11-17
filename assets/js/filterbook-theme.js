/**
 * Filter Book · Unified Theme Engine
 * Matches reference UI in filterbook-theme exactly
 */

(function () {
	"use strict";

	document.documentElement.classList.add("js");

	const $ = (s, r = document) => r.querySelector(s);
	const $$ = (s, r = document) => [...r.querySelectorAll(s)];

	const inr = (n) => Math.round(n).toLocaleString("en-IN");

	/* ---------- Theme management ---------- */
	function getTheme() {
		return (
			localStorage.getItem("fb-theme") ||
			localStorage.getItem("adm_theme") ||
			"light"
		);
	}

	function applyTheme(theme) {
		document.documentElement.setAttribute("data-theme", theme);
		document.documentElement.dataset.theme = theme;
		localStorage.setItem("fb-theme", theme);
		localStorage.setItem("adm_theme", theme);

		const themeBtn = $("#theme");
		if (themeBtn) {
			const icon = themeBtn.querySelector("i");
			if (icon) {
				icon.className = theme === "dark" ? "bi bi-sun" : "bi bi-moon";
			}
		}
	}

	// Set theme on load
	applyTheme(getTheme());

	const themeBtn = $("#theme");
	if (themeBtn) {
		themeBtn.addEventListener("click", function () {
			const current =
				document.documentElement.dataset.theme === "dark" ? "dark" : "light";
			const next = current === "dark" ? "light" : "dark";
			applyTheme(next);
		});
	}

	/* ---------- Mobile sidebar drawer ---------- */
	const side = $("#side");
	const overlay = $("#ov");
	const menuBtn = $("#menu");
	const closeBtn = $("#close");

	function toggleSidebar(open) {
		if (!side || !overlay) return;
		side.classList.toggle("open", open);
		overlay.classList.toggle("on", open);
		if (menuBtn) {
			menuBtn.setAttribute("aria-expanded", open ? "true" : "false");
		}
	}

	if (menuBtn) menuBtn.addEventListener("click", () => toggleSidebar(true));
	if (closeBtn) closeBtn.addEventListener("click", () => toggleSidebar(false));
	if (overlay) overlay.addEventListener("click", () => toggleSidebar(false));

	$$(".menu a").forEach((a) => {
		a.addEventListener("click", () => {
			if (window.innerWidth <= 991) {
				toggleSidebar(false);
			}
		});
	});

	/* ---------- Global Keyboard Shortcuts ---------- */
	window.addEventListener("keydown", (e) => {
		if (e.key === "Escape") {
			toggleSidebar(false);
			const userPane = $("#userDropdownPane");
			if (userPane) userPane.classList.remove("show");
		}
		if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === "k") {
			const gs = $("#gs");
			if (gs) {
				e.preventDefault();
				gs.focus();
			}
		}
	});

	/* ---------- User Profile Menu Toggle ---------- */
	const userProfileTrigger = $("#userProfileTrigger");
	const userDropdownPane = $("#userDropdownPane");
	if (userProfileTrigger && userDropdownPane) {
		userProfileTrigger.addEventListener("click", function (e) {
			e.stopPropagation();
			userDropdownPane.classList.toggle("show");
		});
		document.addEventListener("click", function (e) {
			if (!userDropdownPane.contains(e.target)) {
				userDropdownPane.classList.remove("show");
			}
		});
	}

	/* ---------- Number count-up animation ---------- */
	function count(el) {
		const to = +el.dataset.to;
		if (isNaN(to)) return;
		const dec = +el.dataset.dec || 0;
		const t0 = performance.now();
		const out = (v) => (el.dataset.fmt ? inr(v) : v.toFixed(dec));
		(function tick(t) {
			const p = Math.min((t - t0) / 1800, 1);
			el.textContent = out(to * (1 - Math.pow(1 - p, 3)));
			if (p < 1) requestAnimationFrame(tick);
		})(t0);
	}

	/* ---------- Reveal & Stagger Animations ---------- */
	function reveal(el) {
		el.classList.add("in");
		el.classList.add("ready");
		$$("[data-to]", el).forEach(count);
		$$("[data-w]", el).forEach((b, i) => {
			setTimeout(
				() => {
					b.style.width = b.dataset.w + "%";
				},
				350 + i * 120,
			);
		});
		$$("circle[data-len]", el).forEach((c) => {
			const svg = c.closest("svg");
			if (!svg) return;
			const C = svg.dataset.c || svg.getAttribute("data-c");
			if (C) {
				c.style.strokeDasharray = `${Math.max(c.dataset.len - 2, 0)} ${C}`;
			}
		});
		const plot = $("#plot", el);
		if (plot) {
			growChart();
		}
	}

	function growChart() {
		$$("#plot .cl").forEach((col, i) => {
			setTimeout(
				() => {
					const s = $(".s", col);
					const b = $(".b", col);
					if (s) {
						s.style.animation = "none";
						s.offsetHeight;
						s.style.animation = "";
					}
					if (b) {
						b.style.animation = "none";
						b.offsetHeight;
						b.style.animation = "";
					}
				},
				i * 60,
			);
		});
	}
	window.growChart = growChart;

	// Stagger delays
	const stagger = (root, sel) =>
		$$(sel, root).forEach((el, i) => el.style.setProperty("--n", i));
	stagger(
		document,
		".side .brand, .menu > *, .side .jb, .side .me",
	);
	$$(".rise").forEach((card) => {
		[".tc", ".md", ".cat", ".tbl tbody tr", ".lg2 div", ".sc"].forEach((s) =>
			stagger(card, s),
		);
	});

	if ("IntersectionObserver" in window) {
		const io = new IntersectionObserver(
			(entries) => {
				entries.forEach((e) => {
					if (e.isIntersecting) {
						reveal(e.target);
						io.unobserve(e.target);
					}
				});
			},
			{ threshold: 0.08 },
		);
		$$(".rise").forEach((el) => io.observe(el));
	} else {
		$$(".rise").forEach(reveal);
	}

	// Also auto-reveal after 300ms in case observer doesn't fire immediately
	setTimeout(() => {
		$$(".rise:not(.in)").forEach(reveal);
	}, 400);

	/* ---------- Dynamic Greeting & Date if present ---------- */
	const hi = $("#hi");
	if (hi && !hi.textContent.trim()) {
		const now = new Date();
		const hr = now.getHours();
		const greet =
			hr < 12 ? "Good morning" : hr < 17 ? "Good afternoon" : "Good evening";
		const userName = hi.dataset.name || "Admin";
		hi.textContent = `${greet}, ${userName}`;
	}

	const dateLong = $("#dateLong");
	if (dateLong && !dateLong.textContent.trim()) {
		const now = new Date();
		dateLong.textContent = now.toLocaleDateString("en-IN", {
			weekday: "long",
			day: "numeric",
			month: "long",
		});
	}

	const todayEl = $("#today");
	if (todayEl && !todayEl.textContent.trim()) {
		const now = new Date();
		todayEl.textContent = now.toLocaleDateString("en-IN", {
			day: "numeric",
			month: "short",
			year: "numeric",
		});
	}

	/* ---------- Schedule Tab Switcher ---------- */
	const tabs = $("#tabs");
	if (tabs) {
		tabs.addEventListener("click", (e) => {
			const b = e.target.closest("button");
			if (!b) return;
			$$("#tabs button").forEach((x) => {
				x.classList.toggle("on", x === b);
				x.setAttribute("aria-selected", x === b);
			});
			const targetKey = b.dataset.k;
			$$("[data-tab-content]").forEach((panel) => {
				panel.style.display =
					panel.dataset.tabContent === targetKey ? "block" : "none";
			});
		});
	}

	/* ---------- Global Auto-dismiss alerts ---------- */
	document.querySelectorAll(".alert-dismissible").forEach(function (el) {
		setTimeout(function () {
			el.style.transition = "opacity 0.4s ease, transform 0.4s ease";
			el.style.opacity = "0";
			el.style.transform = "translateY(-10px)";
			setTimeout(function () {
				el.remove();
			}, 400);
		}, 4000);
	});
})();
