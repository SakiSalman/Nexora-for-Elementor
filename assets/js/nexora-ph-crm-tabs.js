/* CRM Solution Tabs and CRM Setup Checks: the radio tabs advance every 6s, in step with the progress bar (design bindAt).
   Choosing a tab restarts the count. One timer per widget root; a re-render stops the previous one. */
(() => {
	'use strict'

	const SELECTOR = '[data-nexora-ph-crm-tabs], [data-nexora-ph-crm-checks]'
	const STEP_SECONDS = 6

	const mount = (root) => {
		if (!root || root.nodeType !== 1) return
		if (typeof root._nexoraCrmTabsStop === 'function') root._nexoraCrmTabsStop()

		const box = root.querySelector('.at-tabs, .at-vtabs')
		if (!box) return
		const radios = Array.prototype.filter.call(box.children, (el) => el.matches('input.at-rad'))
		if (radios.length < 2) return

		let ticks = 0
		const handleChange = () => {
			ticks = 0
		}
		const advance = () => {
			const current = radios.findIndex((radio) => radio.checked)
			radios[(current + 1) % radios.length].checked = true
		}
		const timer = setInterval(() => {
			if (!root.isConnected) {
				stop()
				return
			}
			ticks += 1
			if (ticks < STEP_SECONDS) return
			ticks = 0
			advance()
		}, 1000)
		const stop = () => {
			clearInterval(timer)
			box.removeEventListener('change', handleChange)
			root._nexoraCrmTabsStop = null
		}

		box.addEventListener('change', handleChange)
		root._nexoraCrmTabsStop = stop
	}

	const initAll = () => {
		Array.prototype.forEach.call(document.querySelectorAll(SELECTOR), mount)
	}

	const handleElementReady = ($scope) => {
		const el = $scope && $scope[0]
		if (!el || !el.querySelector) return
		mount(el.matches(SELECTOR) ? el : el.querySelector(SELECTOR))
	}

	const addHooks = () => {
		if (typeof elementorFrontend === 'undefined' || !elementorFrontend.hooks) return false
		;['ele-ph-crm-tabs', 'ele-ph-crm-checks'].forEach((name) => {
			elementorFrontend.hooks.addAction(`frontend/element_ready/${name}.default`, handleElementReady)
		})
		return true
	}

	if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initAll)
	else initAll()

	if (addHooks()) return
	if (typeof jQuery === 'undefined') return
	jQuery(window).on('elementor/frontend/init', addHooks)
})()
