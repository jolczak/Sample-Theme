export function lockScroll() {
	document.documentElement.style.setProperty(
		'--scroll-y',
		`${window.scrollY}px`
	);

	const scrollY =
		document.documentElement.style.getPropertyValue('--scroll-y');
	const body = document.body;
	body.style.position = 'fixed';
	body.style.top = `-${scrollY}`;
}

export function unlockScroll() {
	const body = document.body;
	const scrollY = body.style.top;
	body.style.position = '';
	body.style.top = '';
	window.scrollTo(0, parseInt(scrollY || '0') * -1);
	document.documentElement.style.removeProperty('--scroll-y');
}

export function scrollToSection(e) {
	e.preventDefault();
	const targetID = e.currentTarget.getAttribute('href');
	const targetElement = document.querySelector(targetID);

	if (targetElement === null) return;

	const targetPosition = targetElement.getBoundingClientRect();
	let offset = document.querySelector('.site-header').clientHeight + 50;
	if (document.body.classList.contains('admin-bar')) {
		offset += 40;
	}

	var new_position = targetPosition.top + window.pageYOffset - offset;

	window.scrollTo({
		left: 0,
		top: new_position,
		behavior: 'smooth',
	});
}

export function equalizeElements() {
	const containers = document.querySelectorAll('[data-equalize="parent"]');

	if (!containers.length) return;

	Array.from(containers).forEach((container) => {
		const minWidth = container.getAttribute('data-equalize-min-width');

		if (document.body.clientWidth < minWidth) return;

		const subjects = container.querySelectorAll(
			'[data-equalize="subject"]'
		);
		let targetHeight;

		if (container.getAttribute('data-equalize-type') === 'tallest') {
			let heights = [];
			Array.from(subjects).forEach((subject) => {
				heights.push(subject.clientHeight);
			});
			targetHeight = Math.max(...heights);
		} else {
			targetHeight = container.querySelector(
				'[data-equalize="target"]'
			).clientHeight;
		}

		Array.from(subjects).forEach((subject) => {
			subject.setAttribute('style', 'height:' + targetHeight + 'px');
		});
	});
}

export function runWhenInView(elementSelector, callback) {
	var observer = new IntersectionObserver(function (entries, observer) {
		entries.forEach(function (entry) {
			if (entry.isIntersecting) {
				// console.log(entry.target);
				callback(entry.target);
				observer.unobserve(entry.target);
			}
		});
	});

	// var element = document.querySelector(elementSelector);
	var element = elementSelector;
	!!element && observer.observe(element);
}

export function runOnElementInteraction(elementSelector, eventTypes, callback) {
	var element = document.querySelector(elementSelector);
	var eventHandler = function () {
		callback(element);
		eventTypes.forEach(function (eventType) {
			element.removeEventListener(eventType, eventHandler);
		});
	};
	eventTypes.forEach(function (eventType) {
		element.addEventListener(eventType, eventHandler);
	});
}

export function runOnUserInteraction(elementSelector, callback) {
	var eventTypes = [
		'keydown',
		'mouseover',
		'touchmove',
		'touchstart',
		'wheel',
	];
	var element = document.querySelector(elementSelector);
	var eventHandler = function () {
		callback(element);
		eventTypes.forEach(function (eventType) {
			window.removeEventListener(eventType, eventHandler);
		});
	};
	eventTypes.forEach(function (eventType) {
		window.addEventListener(eventType, eventHandler, false);
	});
}

export function fnDelay(fn, msDelay) {
	let timeoutID;
	return function (...args) {
		clearTimeout(timeoutID);
		timeoutID = setTimeout(fn, msDelay, ...args);
	};
}

export function isVisible(target) {
	const { top, bottom } = target.getBoundingClientRect();
	const vHeight = window.innerHeight || document.documentElement.clientHeight;

	return (top > 0 || bottom > 0) && top < vHeight;
}
