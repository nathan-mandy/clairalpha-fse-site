document.addEventListener("DOMContentLoaded", () => {
	const bars = document.querySelectorAll(".progress-fill");

	const observer = new IntersectionObserver((entries, obs) => {
		entries.forEach(entry => {
			if (entry.isIntersecting) {
				const el = entry.target;
				const value = el.getAttribute("data-value");
				el.style.width = value + "%";
				obs.unobserve(el); // run only once
			}
		});
	}, { threshold: 0.3 });

	bars.forEach(bar => observer.observe(bar));
});
