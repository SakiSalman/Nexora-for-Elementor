/* Outbound Marketing behavior, shared by the OB widgets and the OB template styles.
   - Pauses CSS animations of sections scrolled off-screen (.ph-off), like the other PH widgets.
   - [data-ob-tabs]: tab / pane switching with arrow keys and auto-advance when the tab fill
     animation ends (design bindOb). Clicking a tab stops auto-advance.
   One mount per widget root; an abort clears the previous editor render. */
(function () {
	'use strict'

	// Widgets this script owns (pauses their off-screen animations) + host widgets that only use its tabs / steps.
	var OWN = ['ob-hero', 'ob-solution', 'ob-metrics', 'abm-tech', 'abm-models', 'cm-solution', 'cm-gtm', 'cm-results', 'cm-brand', 'cm-compare']
	var HOSTS = ['impact', 'ce-problem', 'ob-hero', 'abm-tech']
	var OWN_SEL = OWN.map(function (s) { return '[data-nexora-ph-' + s + ']' }).join(', ')
	var ROOTS = OWN.concat(HOSTS).map(function (s) { return '[data-nexora-ph-' + s + ']' }).join(', ')
	var HOOKS = OWN.concat(HOSTS).filter(function (s, i, a) { return a.indexOf(s) === i }).map(function (s) { return 'ele-ph-' + s })

	function pauseOff(root, signal) {
		if (!('IntersectionObserver' in window)) return
		var nodes = root.querySelectorAll('section')
		if (!nodes.length) return
		var io = new IntersectionObserver(
			function (ents) {
				ents.forEach(function (en) {
					en.target.classList.toggle('ph-off', !en.isIntersecting)
				})
			},
			{ rootMargin: '200px 0px' }
		)
		Array.prototype.forEach.call(nodes, function (el) {
			io.observe(el)
		})
		if (signal) signal.addEventListener('abort', function () { io.disconnect() })
	}

	function tabs(box, signal) {
		var tabEls = Array.prototype.slice.call(box.querySelectorAll('[data-ob-tab]'))
		var panes = Array.prototype.slice.call(box.querySelectorAll('[data-ob-pane]'))
		if (!tabEls.length) return
		var cur = 0
		var opts = signal ? { signal: signal } : false
		var go = function (i, byUser) {
			cur = i
			tabEls.forEach(function (t, j) {
				t.classList.toggle('on', j === i)
				t.setAttribute('aria-selected', j === i ? 'true' : 'false')
				t.setAttribute('tabindex', j === i ? '0' : '-1')
			})
			panes.forEach(function (p, j) {
				p.classList.toggle('on', j === i)
			})
			if (byUser) box.classList.remove('auto')
		}
		tabEls.forEach(function (t, i) {
			t.setAttribute('role', 'tab')
			t.addEventListener('click', function () { go(i, true) }, opts)
			t.addEventListener(
				'keydown',
				function (e) {
					if (e.key === 'ArrowRight') {
						e.preventDefault()
						go((cur + 1) % tabEls.length, true)
						tabEls[cur].focus()
					}
					if (e.key === 'ArrowLeft') {
						e.preventDefault()
						go((cur - 1 + tabEls.length) % tabEls.length, true)
						tabEls[cur].focus()
					}
				},
				opts
			)
			t.addEventListener(
				'animationend',
				function (e) {
					var name = e.animationName || ''
					if (name.indexOf('obtabfill') === -1) return
					if (box.classList.contains('auto') && t.classList.contains('on')) go((i + 1) % tabEls.length, false)
				},
				opts
			)
		})
		panes.forEach(function (p) {
			p.setAttribute('role', 'tabpanel')
		})
		go(0, false)
		var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches
		if (!reduce) box.classList.add('auto')
	}

	/* CM Solution: the step past 55% of the viewport drives the sticky panel (design bindCs). */
	function scrollSteps(sec, signal) {
		var steps = Array.prototype.slice.call(sec.querySelectorAll('.cs-step'))
		if (!steps.length) return
		var panel = sec.querySelector('.cs-panel')
		var tabs = Array.prototype.slice.call(sec.querySelectorAll('.cs-bar span'))
		var raf = 0
		var upd = function () {
			raf = 0
			var vh = window.innerHeight || document.documentElement.clientHeight
			var act = 0
			steps.forEach(function (s, i) {
				if (s.getBoundingClientRect().top < vh * 0.55) act = i
			})
			steps.forEach(function (s, i) { s.classList.toggle('on', i === act) })
			tabs.forEach(function (b, i) { b.classList.toggle('on', i === act) })
			if (panel && panel.getAttribute('data-on') !== String(act)) panel.setAttribute('data-on', String(act))
		}
		var onScroll = function () { if (!raf) raf = requestAnimationFrame(upd) }
		var opts = signal ? { capture: true, passive: true, signal: signal } : true
		window.addEventListener('scroll', onScroll, opts)
		window.addEventListener('resize', onScroll, opts)
		tabs.forEach(function (b) {
			b.addEventListener(
				'click',
				function () {
					var s = steps[+b.getAttribute('data-k')]
					if (s) s.scrollIntoView({ behavior: 'smooth', block: 'center' })
				},
				signal ? { signal: signal } : false
			)
		})
		if (signal) signal.addEventListener('abort', function () { if (raf) cancelAnimationFrame(raf) })
		setTimeout(upd, 300)
	}

	function mount(root) {
		if (!root || root.nodeType !== 1) return
		try {
			if (root._nexoraObAbort && typeof root._nexoraObAbort.abort === 'function') root._nexoraObAbort.abort()
		} catch (e) {}
		var signal = null
		if (typeof AbortController !== 'undefined') {
			try {
				var controller = new AbortController()
				signal = controller.signal
				root._nexoraObAbort = controller
			} catch (e2) {}
		}
		try {
			// impact / ce-problem already pause their own sections; only the OB widgets need it here
			if (root.matches(OWN_SEL)) pauseOff(root, signal)
			Array.prototype.forEach.call(root.querySelectorAll('.cs-sec'), function (sec) {
				scrollSteps(sec, signal)
			})
			Array.prototype.forEach.call(root.querySelectorAll('[data-ob-tabs]'), function (box) {
				tabs(box, signal)
			})
		} catch (e3) {}
	}

	function initAll() {
		Array.prototype.forEach.call(document.querySelectorAll(ROOTS), mount)
	}

	function hook($scope) {
		try {
			var el = $scope && $scope[0]
			if (!el || !el.querySelectorAll) return
			var root = el.matches && el.matches(ROOTS) ? el : el.querySelector(ROOTS)
			if (root) mount(root)
		} catch (e) {}
	}

	if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initAll)
	else initAll()

	function addHooks() {
		if (typeof elementorFrontend === 'undefined' || !elementorFrontend.hooks) return false
		HOOKS.forEach(function (name) {
			elementorFrontend.hooks.addAction('frontend/element_ready/' + name + '.default', hook)
		})
		return true
	}

	if (addHooks()) return
	if (typeof jQuery === 'undefined') return
	jQuery(window).on('elementor/frontend/init', function () {
		try {
			addHooks()
		} catch (e) {}
	})
})()
