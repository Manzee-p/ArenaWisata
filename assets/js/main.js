(() => {
	'use strict';

	const root = document.documentElement;
	root.classList.add('js');

	const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	const i18n = window.arenaWisata || {};
	const header = document.querySelector('[data-site-header]');
	const desktopQuery = window.matchMedia('(min-width: 821px)');
	const hasIO = 'IntersectionObserver' in window;

	/* ------------------------------------------------------------------
	 * Filter katalog pelatihan
	 * ------------------------------------------------------------------ */
	const trainingFilter = document.querySelector('[data-training-filter]');
	if (trainingFilter) {
		trainingFilter.querySelectorAll('select').forEach((select) => {
			select.addEventListener('change', () => {
				if (typeof trainingFilter.requestSubmit === 'function') trainingFilter.requestSubmit();
				else trainingFilter.submit();
			});
		});
	}

	/* ------------------------------------------------------------------
	 * Menu mobile
	 * ------------------------------------------------------------------ */
	const menuButton = document.querySelector('[data-menu-toggle]');
	const navigation = document.querySelector('[data-primary-nav]');
	const menuLabel = menuButton ? menuButton.querySelector('[data-menu-label]') : null;

	const setMenu = (open) => {
		if (!menuButton || !navigation) return;
		menuButton.setAttribute('aria-expanded', String(open));
		navigation.classList.toggle('is-open', open);
		if (menuLabel) menuLabel.textContent = open ? (i18n.menuClose || 'Tutup menu') : (i18n.menuOpen || 'Menu');
		if (!open) {
			navigation.querySelectorAll('.menu-item-has-children.is-open').forEach((item) => {
				item.classList.remove('is-open');
				item.querySelector(':scope > .submenu-toggle')?.setAttribute('aria-expanded', 'false');
			});
		}
	};

	if (menuButton && navigation) {
		menuButton.addEventListener('click', () => setMenu(menuButton.getAttribute('aria-expanded') !== 'true'));

		// Tombol buka/tutup submenu untuk layar sentuh
		navigation.querySelectorAll('.menu-item-has-children').forEach((item) => {
			const link = item.querySelector(':scope > a');
			const sub = item.querySelector(':scope > .sub-menu');
			if (!link || !sub) return;
			const toggle = document.createElement('button');
			toggle.type = 'button';
			toggle.className = 'submenu-toggle';
			toggle.setAttribute('aria-expanded', 'false');
			toggle.setAttribute('aria-label', `${i18n.submenu || 'Buka submenu'}: ${link.textContent.trim()}`);
			toggle.addEventListener('click', () => {
				const open = item.classList.toggle('is-open');
				toggle.setAttribute('aria-expanded', String(open));
			});
			link.after(toggle);
		});

		navigation.addEventListener('click', (event) => {
			const link = event.target.closest('a');
			if (link && link.getAttribute('href')?.startsWith('#')) setMenu(false);
		});

		const onBreakpoint = (event) => { if (event.matches) setMenu(false); };
		if (desktopQuery.addEventListener) desktopQuery.addEventListener('change', onBreakpoint);
		else if (desktopQuery.addListener) desktopQuery.addListener(onBreakpoint);
	}

	/* ------------------------------------------------------------------
	 * Panel pencarian di header
	 * ------------------------------------------------------------------ */
	const searchButton = document.querySelector('[data-search-toggle]');
	const searchPanel = document.querySelector('[data-header-search]');

	const setSearch = (open) => {
		if (!searchButton || !searchPanel) return;
		searchButton.setAttribute('aria-expanded', String(open));
		searchPanel.hidden = !open;
		if (open) searchPanel.querySelector('input[type="search"]')?.focus();
	};

	if (searchButton && searchPanel) {
		searchButton.addEventListener('click', () => setSearch(searchButton.getAttribute('aria-expanded') !== 'true'));
	}

	// Tutup menu/pencarian: Escape & klik di luar
	document.addEventListener('keydown', (event) => {
		if (event.key !== 'Escape') return;
		if (menuButton?.getAttribute('aria-expanded') === 'true') { setMenu(false); menuButton.focus(); }
		if (searchButton?.getAttribute('aria-expanded') === 'true') { setSearch(false); searchButton.focus(); }
	});
	document.addEventListener('click', (event) => {
		if (header && header.contains(event.target)) return;
		setMenu(false);
		setSearch(false);
	});

	/* ------------------------------------------------------------------
	 * Scroll: header berubah, progress bar, tombol kembali ke atas
	 * ------------------------------------------------------------------ */
	const progressBar = document.createElement('div');
	progressBar.className = 'scroll-progress';
	progressBar.setAttribute('aria-hidden', 'true');
	document.body.appendChild(progressBar);

	const toTop = document.createElement('button');
	toTop.type = 'button';
	toTop.className = 'back-to-top';
	toTop.setAttribute('aria-label', i18n.backToTop || 'Kembali ke atas');
	toTop.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 14 6-6 6 6"></path></svg>';
	toTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' }));
	document.body.appendChild(toTop);

	// Admin bar WordPress: di layar <=600px posisinya absolute (ikut ter-scroll), jadi offset header dihitung ulang
	const adminBar = document.getElementById('wpadminbar');
	const syncAdminBar = () => {
		if (!adminBar) return;
		if (window.getComputedStyle(adminBar).position === 'fixed') {
			document.body.style.removeProperty('--adminbar-offset');
		} else {
			document.body.style.setProperty('--adminbar-offset', `${Math.max(0, Math.round(adminBar.getBoundingClientRect().bottom))}px`);
		}
	};
	window.addEventListener('resize', syncAdminBar);

	let ticking = false;
	const onScroll = () => {
		syncAdminBar();
		const y = window.scrollY;
		const max = root.scrollHeight - window.innerHeight;
		if (header) header.classList.toggle('is-scrolled', y > 24);
		progressBar.style.transform = `scaleX(${max > 0 ? Math.min(y / max, 1) : 0})`;
		toTop.classList.toggle('is-visible', y > 600);
		ticking = false;
	};
	window.addEventListener('scroll', () => {
		if (!ticking) { ticking = true; window.requestAnimationFrame(onScroll); }
	}, { passive: true });
	onScroll();

	/* ------------------------------------------------------------------
	 * Filter katalog: kirim otomatis, penanda filter aktif, state loading
	 * ------------------------------------------------------------------ */
	const filter = document.querySelector('[data-training-filter]');
	if (filter) {
		const results = document.querySelector('.catalog-results');
		const selects = [...filter.querySelectorAll('select')];

		const markActive = (select) => {
			const isDefaultSort = select.name === 'training_sort' && select.value === 'date';
			select.classList.toggle('is-active', select.value !== '' && select.value !== '0' && !isDefaultSort);
		};
		const setLoading = (loading) => {
			filter.classList.toggle('is-loading', loading);
			results?.classList.toggle('is-loading', loading);
			filter.querySelector('button[type="submit"]')?.classList.toggle('is-loading', loading);
		};

		selects.forEach((select) => {
			markActive(select);
			select.addEventListener('change', () => {
				markActive(select);
				if (typeof filter.requestSubmit === 'function') filter.requestSubmit();
				else filter.submit();
			});
		});
		filter.addEventListener('submit', () => setLoading(true));
		window.addEventListener('pageshow', (event) => { if (event.persisted) setLoading(false); });
	}

	/* ------------------------------------------------------------------
	 * Animasi muncul saat di-scroll
	 * ------------------------------------------------------------------ */
	if (!reduceMotion && hasIO) {
		const targets = document.querySelectorAll(
			'[data-reveal], .training-card, .training-group > h2, .pagination, .empty-state, .detail-section, .registration-card, .related-training h2, .detail-facts p, .act-month__label, .act-item, .blog-featured, .blog-section-title, .blog-card, .activity-card, .activity-story-hero__copy, .activity-story-hero__visual, .activity-reading, .activity-story-note'
		);
		const observer = new IntersectionObserver((entries, obs) => {
			entries.forEach((entry) => {
				if (!entry.isIntersecting) return;
				const el = entry.target;
				el.classList.add('is-visible');
				obs.unobserve(el);
				// Lepas atribut setelah animasi selesai agar efek hover kartu tidak bentrok
				window.setTimeout(() => {
					el.removeAttribute('data-reveal');
					el.classList.remove('is-visible');
					el.style.removeProperty('--reveal-delay');
				}, 1300);
			});
		}, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });

		targets.forEach((el) => {
			const siblings = el.parentElement ? [...el.parentElement.children] : [el];
			el.style.setProperty('--reveal-delay', `${(siblings.indexOf(el) % 3) * 90}ms`);
			el.setAttribute('data-reveal', '');
			observer.observe(el);
		});
	}

	/* ------------------------------------------------------------------
	 * Tab detail pelatihan (penanda section aktif)
	 * ------------------------------------------------------------------ */
	const tabs = document.querySelector('[data-detail-tabs]');
	if (tabs) {
		const links = [...tabs.querySelectorAll('a[href^="#"]')];
		const sections = links.map((link) => document.querySelector(link.getAttribute('href'))).filter(Boolean);
		if (hasIO && sections.length) {
			const observer = new IntersectionObserver((entries) => {
				entries.forEach((entry) => {
					if (!entry.isIntersecting) return;
					links.forEach((link) => {
						const active = link.hash === `#${entry.target.id}`;
						link.classList.toggle('is-active', active);
						if (active) link.scrollIntoView({ block: 'nearest', inline: 'center', behavior: reduceMotion ? 'auto' : 'smooth' });
					});
				});
			}, { rootMargin: '-25% 0px -65% 0px' });
			sections.forEach((section) => observer.observe(section));
		}
	}

	/* ------------------------------------------------------------------
	 * Form registrasi multi-langkah
	 * ------------------------------------------------------------------ */
	const form = document.querySelector('[data-multistep-form]');
	if (form) {
		const steps = [...form.querySelectorAll('[data-form-step]')];
		const bars = [...form.querySelectorAll('.step-progress__bars span')];
		const next = form.querySelector('[data-step-next]');
		const back = form.querySelector('[data-step-back]');
		const submit = form.querySelector('[data-step-submit]');
		const label = form.querySelector('[data-step-label]');
		const progress = form.querySelector('[data-progress]');
		const summary = form.querySelector('[data-registration-summary]');
		let activeStep = 0;

		const renderStep = () => {
			steps.forEach((step, index) => { step.hidden = index !== activeStep; step.classList.toggle('is-active', index === activeStep); });
			bars.forEach((bar, index) => { bar.classList.toggle('is-current', index === activeStep); bar.classList.toggle('is-complete', index < activeStep); });
			if (back) back.hidden = activeStep === 0;
			if (next) next.hidden = activeStep === steps.length - 1;
			if (submit) submit.hidden = activeStep !== steps.length - 1;
			if (label) label.textContent = `Langkah ${activeStep + 1} dari ${steps.length}`;
			if (progress) progress.setAttribute('aria-label', `Langkah ${activeStep + 1} dari ${steps.length}`);
			if (activeStep === steps.length - 1 && summary) {
				const training = form.querySelector('[name="training_title"]')?.value || '—';
				const company = form.querySelector('[name="company"]')?.value || '—';
				const name = form.querySelector('[name="full_name"]')?.value || '—';
				const email = form.querySelector('[name="email"]')?.value || '—';
				summary.textContent = `Pelatihan: ${training} · Perusahaan: ${company} · Nama: ${name} · Email: ${email}`;
			}
			steps[activeStep]?.querySelector('input:not([type="hidden"]), textarea')?.focus({ preventScroll: true });
		};

		// Setelah pindah langkah, pastikan bagian atas form terlihat (penting di HP)
		const keepFormInView = () => {
			if (form.getBoundingClientRect().top < 80) {
				form.scrollIntoView({ block: 'start', behavior: reduceMotion ? 'auto' : 'smooth' });
			}
		};

		const currentStepIsValid = () => {
			const requiredFields = [...steps[activeStep].querySelectorAll('input, textarea, select')].filter((field) => field.required);
			for (const field of requiredFields) {
				if (!field.reportValidity()) return false;
			}
			return true;
		};

		next?.addEventListener('click', () => {
			if (!currentStepIsValid()) return;
			activeStep = Math.min(activeStep + 1, steps.length - 1);
			renderStep();
			keepFormInView();
		});
		back?.addEventListener('click', (event) => {
			event.preventDefault();
			if (activeStep === 0) return;
			activeStep = Math.max(activeStep - 1, 0);
			renderStep();
			keepFormInView();
		});
		form.addEventListener('submit', (event) => {
			const invalid = [...form.querySelectorAll('input, textarea, select')].find((field) => field.required && !field.checkValidity());
			if (invalid) {
				event.preventDefault();
				activeStep = Math.max(0, steps.findIndex((step) => step.contains(invalid)));
				renderStep();
				invalid.reportValidity();
				return;
			}
			submit?.classList.add('is-loading');
		});
	}
})();
