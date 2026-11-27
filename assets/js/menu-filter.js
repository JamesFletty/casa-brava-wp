/*
 * Casa Brava: live course + dietary filter.
 * The markup is a working GET form (server-side filtering on /menu/); this
 * script filters in place instead, keeps the URL shareable, and announces
 * the result count through a polite live region.
 */
(() => {
	'use strict';
	document.querySelectorAll('[data-cb-menu]').forEach((board) => {
		const form = board.querySelector('[data-cb-filter]');
		const status = board.querySelector('[data-cb-status]');
		const empty = board.querySelector('[data-cb-empty]');
		const dishes = Array.from(board.querySelectorAll('.cb-dish'));
		const groups = Array.from(board.querySelectorAll('[data-course-group]'));
		if (!form || !dishes.length) { return; }

		form.classList.add('js-filter');
		const value = (name) => (form.querySelector(`input[name="${name}"]:checked`) || {}).value || '';

		const apply = (updateUrl) => {
			const course = value('cb_course');
			const diet = value('diet');
			let shown = 0;
			dishes.forEach((dish) => {
				const okCourse = !course || dish.dataset.course.split(' ').includes(course);
				const okDiet = !diet || dish.dataset.diet.split(' ').includes(diet);
				dish.hidden = !(okCourse && okDiet);
				if (!dish.hidden) { shown += 1; }
			});
			groups.forEach((g) => { g.hidden = !g.querySelector('.cb-dish:not([hidden])'); });
			if (empty) { empty.hidden = shown > 0; }
			if (status) {
				status.textContent = (course || diet)
					? `Showing ${shown} of ${dishes.length} dishes`
					: `${dishes.length} dishes tonight`;
			}
			if (updateUrl && history.replaceState) {
				const url = new URL(location.href);
				['cb_course', 'diet'].forEach((k) => url.searchParams.delete(k));
				if (course) { url.searchParams.set('cb_course', course); }
				if (diet) { url.searchParams.set('diet', diet); }
				history.replaceState(null, '', url);
			}
		};

		// Honour a shared URL (?diet=vegetarian&cb_course=pasta).
		const params = new URLSearchParams(location.search);
		['cb_course', 'diet'].forEach((name) => {
			const v = params.get(name);
			const input = v && form.querySelector(`input[name="${name}"][value="${CSS.escape(v)}"]`);
			if (input) { input.checked = true; }
		});

		// A server-filtered page only holds a subset; let the form reload it.
		if (board.hasAttribute('data-server-filtered')) {
			form.addEventListener('change', () => form.submit());
			return;
		}
		form.addEventListener('change', () => apply(true));
		form.addEventListener('submit', (e) => { e.preventDefault(); apply(true); });
		apply(false);
	});
})();
