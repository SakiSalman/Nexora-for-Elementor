/* Prospects Hive success stories. Testimonial carousel from bindExtras(). */
(function () {
	'use strict';

	var SELECTOR = '[data-nexora-ph-stories]';
	var hooked = false;

	function pauseOff(root, signal) {
		if (!('IntersectionObserver' in window)) return;
		var nodes = root.querySelectorAll('section, footer');
		if (!nodes.length) return;
		var io = new IntersectionObserver(
			function (ents) {
				ents.forEach(function (en) {
					en.target.classList.toggle('ph-off', !en.isIntersecting);
				});
			},
			{ rootMargin: '200px 0px' }
		);
		Array.prototype.forEach.call(nodes, function (el) {
			el.classList.add('ph-off');
			io.observe(el);
		});
		if (signal) signal.addEventListener('abort', function () { io.disconnect(); });
	}

	function youtubeId(url) {
		if (!url) return '';
		var m = String(url).match(/(?:youtu\.be\/|youtube(?:-nocookie)?\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/|live\/))([A-Za-z0-9_-]{6,})/);
		return m && m[1] ? m[1] : '';
	}

	function vimeoId(url) {
		if (!url) return '';
		var m = String(url).match(/vimeo\.com\/(?:video\/)?(\d+)/);
		return m && m[1] ? m[1] : '';
	}

	function embedUrl(source, src) {
		if (source === 'youtube') {
			var yid = youtubeId(src);
			if (!yid) return '';
			return 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent(yid) + '?autoplay=1&rel=0&modestbranding=1';
		}
		if (source === 'vimeo') {
			var vid = vimeoId(src);
			if (!vid) return '';
			return 'https://player.vimeo.com/video/' + encodeURIComponent(vid) + '?autoplay=1';
		}
		return '';
	}

	/* One popup for the whole page. It lives in <body>, because the slider track is transformed and would trap it. */
	var popup = null;

	function closePopup() {
		if (!popup) return;
		var p = popup;
		popup = null;
		document.removeEventListener('keydown', p.onKey, true);
		var video = p.el.querySelector('video');
		if (video) {
			try { video.pause(); } catch (e) {}
			video.removeAttribute('src');
		}
		// Removing the iframe or video is what stops the playback.
		if (p.el.parentNode) p.el.parentNode.removeChild(p.el);
		document.documentElement.classList.remove('ph-story-lock');
		if (p.opener && p.opener.isConnected) {
			try { p.opener.focus({ preventScroll: true }); } catch (e2) {}
		}
		if (p.onClose) p.onClose();
	}

	function openPopup(player, opener, onClose) {
		if (popup) return false;
		var source = player.getAttribute('data-source') || 'self';
		var src = player.getAttribute('data-src') || '';
		if (!src) return false;
		var url = source === 'self' ? src : embedUrl(source, src);
		if (!url) return false;

		var label = (opener && opener.getAttribute('aria-label')) || 'Video';
		var el = document.createElement('div');
		el.className = 'ph-story-modal';
		el.setAttribute('role', 'dialog');
		el.setAttribute('aria-modal', 'true');
		el.setAttribute('aria-label', label);

		var box = document.createElement('div');
		box.className = 'ph-story-modal-box';
		if (/\/shorts\//.test(src)) box.classList.add('is-tall');

		var close = document.createElement('button');
		close.type = 'button';
		close.className = 'ph-story-modal-close';
		close.setAttribute('aria-label', 'Close video');
		close.innerHTML = '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M18 6L6 18M6 6l12 12"></path></svg>';

		var media;
		if (source === 'self') {
			media = document.createElement('video');
			media.controls = true;
			media.autoplay = true;
			media.setAttribute('playsinline', '');
			media.addEventListener('loadedmetadata', function () {
				if (media.videoHeight > media.videoWidth) box.classList.add('is-tall');
			});
			media.src = url;
		} else {
			media = document.createElement('iframe');
			media.title = label;
			media.setAttribute('allow', 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share');
			media.setAttribute('allowfullscreen', '');
			media.setAttribute('referrerpolicy', 'strict-origin-when-cross-origin');
			media.src = url;
		}
		media.className = 'ph-story-modal-media';

		box.appendChild(close);
		box.appendChild(media);
		el.appendChild(box);
		el.addEventListener('click', function (e) {
			if (e.target === el || close.contains(e.target)) closePopup();
		});

		var onKey = function (e) {
			if (e.key === 'Escape') {
				e.preventDefault();
				e.stopPropagation();
				closePopup();
				return;
			}
			// Keep Tab inside the popup: close button <-> video.
			if (e.key === 'Tab' && (document.activeElement === close ? e.shiftKey : !el.contains(document.activeElement))) {
				e.preventDefault();
				(document.activeElement === close ? media : close).focus();
			}
		};
		popup = { el: el, opener: opener, onKey: onKey, onClose: onClose };
		document.addEventListener('keydown', onKey, true);
		document.documentElement.classList.add('ph-story-lock');
		document.body.appendChild(el);
		close.focus({ preventScroll: true });
		if (source === 'self') {
			var p = media.play();
			if (p && typeof p.catch === 'function') p.catch(function () {});
		}
		return true;
	}

	function mount(root) {
		if (!root || root.nodeType !== 1) return;
		try {
			if (root._nexoraPhAbort && typeof root._nexoraPhAbort.abort === 'function') root._nexoraPhAbort.abort();
		} catch (e) {}
		var signal = null;
		if (typeof AbortController !== 'undefined') {
			try {
				var controller = new AbortController();
				signal = controller.signal;
				root._nexoraPhAbort = controller;
			} catch (e2) {}
		}
		var pause = function () {};
		var resume = function () {};
		// One listener on the root, tied to this mount: a second mount (Elementor runs one on the live page) replaces it.
		root.addEventListener('click', function (e) {
			var btn = e.target && e.target.closest ? e.target.closest('.ph-story-play') : null;
			var player = btn ? btn.closest('[data-ph-video]') : null;
			if (!player || !root.contains(player)) return;
			e.preventDefault();
			if (openPopup(player, btn, function () { resume(); })) pause();
		}, signal ? { signal: signal } : false);
		var ts = root.querySelector('.ts');
		if (ts) {
			var track = ts.querySelector('.ts-track');
			var slides = Array.prototype.slice.call(ts.querySelectorAll('.ts-slide'));
			var dots = Array.prototype.slice.call(ts.querySelectorAll('.ts-dot'));
			// Dots added for extra slides are copies of the last one: number them by position.
			dots.forEach(function (d, j) {
				d.setAttribute('data-ts-i', String(j));
				d.setAttribute('aria-label', (d.getAttribute('aria-label') || 'Show testimonials').replace(/\s*\d+\s*$/, '') + ' ' + (j + 1));
			});
			var n = Math.max(slides.length, dots.length);
			var i = 0;
			var timer = 0;
			function go(k) {
				if (!track || !n) return;
				i = ((k % n) + n) % n;
				track.style.transform = 'translate3d(' + (-100 * i) + '%,0,0)';
				dots.forEach(function (d, j) { d.classList.toggle('on', j === i); });
			}
			function reset() {
				clearInterval(timer);
				if (popup || (signal && signal.aborted)) return;
				timer = setInterval(function () { go(i + 1); }, 6000);
			}
			pause = function () { clearInterval(timer); };
			resume = function () { if (n) reset(); };
			if (n) {
				go(0);
				reset();
				ts.addEventListener('click', function (e) {
					var b = e.target && e.target.closest ? e.target.closest('button') : null;
					if (!b || !ts.contains(b)) return;
					var dir = b.getAttribute('data-ts');
					var idx = b.getAttribute('data-ts-i');
					if (dir === 'prev') {
						e.preventDefault();
						go(i - 1);
						reset();
						return;
					}
					if (dir === 'next') {
						e.preventDefault();
						go(i + 1);
						reset();
						return;
					}
					if (idx != null && idx !== '') {
						e.preventDefault();
						go(+idx);
						reset();
					}
				}, signal ? { signal: signal } : false);
				ts.addEventListener('mouseenter', function () { clearInterval(timer); }, signal ? { signal: signal } : false);
				ts.addEventListener('mouseleave', reset, signal ? { signal: signal } : false);
				var x0 = null;
				ts.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, signal ? { passive: true, signal: signal } : { passive: true });
				ts.addEventListener('touchend', function (e) {
					if (x0 == null) return;
					var dx = e.changedTouches[0].clientX - x0;
					if (Math.abs(dx) > 40) {
						go(dx < 0 ? i + 1 : i - 1);
						reset();
					}
					x0 = null;
				}, signal ? { signal: signal } : false);
				if (signal) signal.addEventListener('abort', function () { clearInterval(timer); });
			}
		}
		pauseOff(root, signal);
	}

	function initAll() {
		Array.prototype.forEach.call(document.querySelectorAll(SELECTOR), mount);
	}

	function onReady($scope) {
		try {
			if (!$scope || !$scope[0] || !$scope[0].querySelector) return;
			var el = $scope[0];
			var root = el.matches && el.matches(SELECTOR) ? el : el.querySelector(SELECTOR);
			if (root) mount(root);
		} catch (e) {}
	}

	if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initAll);
	else initAll();

	if (typeof elementorFrontend !== 'undefined' && elementorFrontend.hooks) {
		elementorFrontend.hooks.addAction('frontend/element_ready/ele-ph-stories.default', onReady);
	} else if (!hooked && typeof jQuery !== 'undefined') {
		hooked = true;
		jQuery(window).on('elementor/frontend/init', function () {
			try {
				if (typeof elementorFrontend === 'undefined' || !elementorFrontend.hooks) return;
				elementorFrontend.hooks.addAction('frontend/element_ready/ele-ph-stories.default', onReady);
			} catch (e) {}
		});
	}
})();
