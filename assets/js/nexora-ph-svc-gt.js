/* Go-To-Market / Fintech presets.
   CM Comparison Table: every answer gets the name of its column, so phones can show one card per question.
   CE Services: on screens where the tab strip scrolls sideways, arrows show that there is more and step through the tabs,
   and the selected tab is kept in view. The tabs themselves are plain radio inputs and work without this file.
   Cards and tabs that switch a hidden radio: a click selects without moving the page. */
(function () {
	'use strict'

	var SVG = '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="'

	function button(cls, label, d) {
		var b = document.createElement('button')
		b.type = 'button'
		b.className = 'sb-arw ' + cls
		b.setAttribute('aria-label', label)
		b.innerHTML = SVG + d + '"/></svg>'
		return b
	}

	function mount(box) {
		if (box._nexoraSb) return
		var strip = box.querySelector('.sb-tl')
		if (!strip) return
		var labels = Array.prototype.slice.call(strip.querySelectorAll('label[for]'))
		// Each tab with the radio input it switches, in tab order.
		var tabs = labels
			.map(function (l) { return { label: l, input: document.getElementById(l.htmlFor) } })
			.filter(function (t) { return t.input && box.contains(t.input) })
		if (tabs.length < 2) return
		box._nexoraSb = true

		var prev = button('is-prev', 'Previous tab', 'M15 5l-7 7 7 7')
		var next = button('is-next', 'Next tab', 'M9 5l7 7-7 7')
		box.appendChild(prev)
		box.appendChild(next)

		function current() {
			for (var i = 0; i < tabs.length; i++) if (tabs[i].input.checked) return i
			return 0
		}
		function measure() {
			// Measured without the arrow gutters, so the result does not depend on the current state.
			box.classList.remove('has-scroll')
			var over = strip.scrollWidth - strip.clientWidth > 1
			box.classList.toggle('has-scroll', over)
			if (over) box.style.setProperty('--sb-th', strip.offsetHeight + 'px')
		}
		function sync(smooth) {
			var i = current()
			prev.disabled = i <= 0
			next.disabled = i >= tabs.length - 1
			if (!box.classList.contains('has-scroll')) return
			var sr = strip.getBoundingClientRect()
			var tr = tabs[i].label.getBoundingClientRect()
			var left = Math.max(tr.left - sr.left + strip.scrollLeft - (strip.clientWidth - tr.width) / 2, 0)
			var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches
			if (typeof strip.scrollTo === 'function') strip.scrollTo({ left: left, behavior: smooth && !reduce ? 'smooth' : 'auto' })
			else strip.scrollLeft = left
		}
		function step(d) {
			var i = current() + d
			if (i < 0 || i >= tabs.length) return
			tabs[i].input.checked = true
			sync(true)
		}

		prev.addEventListener('click', function () { step(-1) })
		next.addEventListener('click', function () { step(1) })
		tabs.forEach(function (t) {
			t.input.addEventListener('change', function () { sync(true) })
		})
		var refresh = function () { measure(); sync(false) }
		if ('ResizeObserver' in window) {
			var width = 0
			new ResizeObserver(function () {
				// Only the width matters; the height changes with every tab.
				if (box.clientWidth === width) return
				width = box.clientWidth
				refresh()
			}).observe(box)
		} else window.addEventListener('resize', refresh, { passive: true })
		refresh()
	}

	function mountTable(table) {
		var head = table.querySelector('.cq-h')
		if (!head) return
		var names = Array.prototype.map.call(head.children, function (c) { return c.textContent.trim() })
		Array.prototype.forEach.call(table.querySelectorAll('.cq-r:not(.cq-h):not(.cq-f)'), function (row) {
			Array.prototype.forEach.call(row.children, function (cell, i) {
				if (i && names[i] && cell.textContent.trim()) cell.setAttribute('data-cq', names[i])
			})
		})
		table.classList.add('is-cards')
	}

	// A label click focuses its radio, and the hidden radios sit at the top of the section, so the browser scrolled up to them.
	// Select the radio here instead, focusing it without scrolling. Keyboard use is unchanged.
	function pick(e) {
		var t = e.target
		if (e.defaultPrevented || !t || !t.closest || t.closest('a,button,input,select,textarea')) return
		var label = t.closest('.nx-gt label[for]')
		var input = label && document.getElementById(label.htmlFor)
		if (!input || input.type !== 'radio' || input.disabled) return
		e.preventDefault()
		input.focus({ preventScroll: true })
		input.click()
	}
	document.addEventListener('click', pick)

	function scan(scope) {
		Array.prototype.forEach.call(scope.querySelectorAll('.nx-gt .sb'), mount)
		Array.prototype.forEach.call(scope.querySelectorAll('.nx-gt .cq'), mountTable)
	}
	function initAll() {
		scan(document)
	}
	if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initAll)
	else initAll()

	function hook() {
		if (typeof elementorFrontend === 'undefined' || !elementorFrontend.hooks) return false
		;['ele-ph-ce-services', 'ele-ph-cm-compare'].forEach(function (name) {
			elementorFrontend.hooks.addAction('frontend/element_ready/' + name + '.default', function ($scope) {
				if ($scope && $scope[0]) scan($scope[0])
			})
		})
		return true
	}
	if (!hook()) window.addEventListener('elementor/frontend/init', hook)
})()
