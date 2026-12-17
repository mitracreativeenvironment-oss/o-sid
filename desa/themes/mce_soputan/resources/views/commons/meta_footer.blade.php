@php defined('BASEPATH') || exit('No direct script access allowed'); @endphp

@php
	$mceJsVer = function ($rel) {
		$full = FCPATH . theme_path() . '/' . ltrim($rel, '/');
		return is_file($full) ? filemtime($full) : THEME_VERSION;
	};
@endphp
<script src="{{ base_url(theme_path() . '/assets/js/wow.min.js?v=' . $mceJsVer('assets/js/wow.min.js')) }}"></script>
<script src="{{ base_url(theme_path() . '/assets/js/slick.min.js?v=' . $mceJsVer('assets/js/slick.min.js')) }}"></script>
<script src="{{ base_url(theme_path() . '/assets/js/custom.js?v=' . $mceJsVer('assets/js/custom.js')) }}"></script>
<script src="{{ base_url(theme_path() . '/assets/js/classie.js?v=' . $mceJsVer('assets/js/classie.js')) }}"></script>
<script src="{{ base_url(theme_path() . '/assets/js/cbscroll.js?v=' . $mceJsVer('assets/js/cbscroll.js')) }}"></script>
<script>
	new cbpScroller( document.getElementById( 'cbp-so-scroller' ) );
</script>
<script>
    $.extend($.fn.dataTable.defaults, {
        lengthMenu: [
        [10, 25, 50, 100, -1],
        [10, 25, 50, 100, "Semua"]
        ],
        pageLength: 10,
        language: {
        url: "{{ asset('bootstrap/js/dataTables.indonesian.lang') }}",
        }
    });
</script>
<script>
	(function () {
		var cachedHeroThreshold = null;
		function computeThreshold() {
			var bodyWrap = document.querySelector('.absolute-body');
			var heroStage = document.querySelector('.homestyle .hero-stage');
			var headerEl = document.querySelector('.homestyle .header');
			if (heroStage && headerEl && window.innerWidth > 992) {
				var heroH = heroStage.offsetHeight || window.innerHeight;
				var wasScrolled = bodyWrap && bodyWrap.classList.contains('whenscroll');
				if (!wasScrolled || cachedHeroThreshold === null) {
					var hdrH = headerEl.offsetHeight || 120;
					cachedHeroThreshold = Math.max(40, heroH - hdrH);
				}
				return cachedHeroThreshold;
			}
			return 70;
		}
		function syncScrollHeader() {
			var bodyWrap = document.querySelector('.absolute-body');
			if (!bodyWrap) return;
			var scrollTop = Math.max(
				window.pageYOffset || 0,
				document.documentElement ? document.documentElement.scrollTop : 0,
				document.body ? document.body.scrollTop : 0
			);
			var threshold = computeThreshold();
			var isScrolled = bodyWrap.classList.contains('whenscroll');
			if (!isScrolled && scrollTop >= threshold) {
				bodyWrap.classList.add('whenscroll');
			} else if (isScrolled && scrollTop < Math.max(10, threshold - 8)) {
				bodyWrap.classList.remove('whenscroll');
			}
		}
		window.addEventListener('scroll', syncScrollHeader, { passive: true });
		window.addEventListener('resize', function () {
			cachedHeroThreshold = null;
			syncScrollHeader();
		});
		window.addEventListener('load', function () {
			cachedHeroThreshold = null;
			syncScrollHeader();
		});
		document.addEventListener('DOMContentLoaded', syncScrollHeader);
	})();
</script>
<script>
	(function () {
		var canvas = document.getElementById('mceHeaderConstellation');
		if (!canvas || !canvas.getContext) return;
		var headerEl = canvas.closest('.header');
		if (!headerEl) return;
		var ctx = canvas.getContext('2d');
		var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		var dpr = Math.min(window.devicePixelRatio || 1, 2);
		var width = 0;
		var height = 0;
		var nodes = [];
		var pointer = { x: -9999, y: -9999, active: false };
		var rafId = null;

		function buildNodes() {
			var area = Math.max(1, width * height);
			var targetCount = Math.max(22, Math.min(48, Math.round(area / 3600)));
			nodes = [];
			for (var i = 0; i < targetCount; i++) {
				var isAccent = i % 5 === 0;
				nodes.push({
					x: Math.random() * width,
					y: Math.random() * height,
					vx: (Math.random() - 0.5) * 0.42,
					vy: (Math.random() - 0.5) * 0.34,
					r: isAccent ? 1.8 + Math.random() * 1.1 : 1.0 + Math.random() * 1.1,
					phase: Math.random() * Math.PI * 2,
					accent: isAccent
				});
			}
		}

		function resizeCanvas() {
			var rect = headerEl.getBoundingClientRect();
			var w = Math.max(1, Math.round(rect.width));
			var h = Math.max(1, Math.round(rect.height));
			if (w === width && h === height) return;
			width = w;
			height = h;
			dpr = Math.min(window.devicePixelRatio || 1, 2);
			canvas.width = Math.round(width * dpr);
			canvas.height = Math.round(height * dpr);
			ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
			buildNodes();
			if (reducedMotion) renderFrame(0);
		}

		function renderFrame(ts) {
			if (!width || !height) return;
			ctx.clearRect(0, 0, width, height);
			var time = (ts || 0) * 0.0018;
			var maxDist = width < 768 ? 85 : 115;

			for (var i = 0; i < nodes.length; i++) {
				var n = nodes[i];
				if (!reducedMotion) {
					n.x += n.vx;
					n.y += n.vy;
					if (n.x < -8) n.x = width + 8;
					else if (n.x > width + 8) n.x = -8;
					if (n.y < -8) n.y = height + 8;
					else if (n.y > height + 8) n.y = -8;
				}
			}

			for (var i = 0; i < nodes.length; i++) {
				var a = nodes[i];
				for (var j = i + 1; j < nodes.length; j++) {
					var b = nodes[j];
					var dx = a.x - b.x;
					var dy = a.y - b.y;
					var dist = Math.sqrt(dx * dx + dy * dy);
					if (dist < maxDist) {
						var alpha = (1 - dist / maxDist) * 0.34;
						ctx.beginPath();
						ctx.moveTo(a.x, a.y);
						ctx.lineTo(b.x, b.y);
						ctx.strokeStyle = (a.accent || b.accent)
							? 'rgba(255, 214, 70, ' + (alpha * 0.95).toFixed(3) + ')'
							: 'rgba(255, 255, 255, ' + alpha.toFixed(3) + ')';
						ctx.lineWidth = (a.accent || b.accent) ? 0.95 : 0.7;
						ctx.stroke();
					}
				}

				if (pointer.active) {
					var pdx = a.x - pointer.x;
					var pdy = a.y - pointer.y;
					var pdist = Math.sqrt(pdx * pdx + pdy * pdy);
					if (pdist < 140) {
						var pAlpha = (1 - pdist / 140) * 0.62;
						ctx.beginPath();
						ctx.moveTo(a.x, a.y);
						ctx.lineTo(pointer.x, pointer.y);
						ctx.strokeStyle = 'rgba(255, 214, 70, ' + pAlpha.toFixed(3) + ')';
						ctx.lineWidth = 1.05;
						ctx.stroke();
					}
				}
			}

			for (var k = 0; k < nodes.length; k++) {
				var node = nodes[k];
				var pulse = 0.65 + 0.35 * Math.sin(time + node.phase);
				ctx.beginPath();
				ctx.arc(node.x, node.y, node.r * (0.9 + 0.15 * pulse), 0, Math.PI * 2);
				if (node.accent) {
					ctx.fillStyle = 'rgba(255, 214, 70, ' + (0.65 + 0.3 * pulse).toFixed(3) + ')';
					ctx.shadowColor = 'rgba(255, 214, 70, 0.75)';
					ctx.shadowBlur = 7;
				} else {
					ctx.fillStyle = 'rgba(255, 255, 255, ' + (0.45 + 0.35 * pulse).toFixed(3) + ')';
					ctx.shadowColor = 'rgba(255, 255, 255, 0.55)';
					ctx.shadowBlur = 4;
				}
				ctx.fill();
				ctx.shadowBlur = 0;
			}

			if (pointer.active) {
				ctx.beginPath();
				ctx.arc(pointer.x, pointer.y, 2.8, 0, Math.PI * 2);
				ctx.fillStyle = 'rgba(255, 214, 70, 0.9)';
				ctx.shadowColor = 'rgba(255, 214, 70, 0.85)';
				ctx.shadowBlur = 10;
				ctx.fill();
				ctx.shadowBlur = 0;
			}
		}

		function loop(ts) {
			if (!document.hidden) renderFrame(ts);
			rafId = window.requestAnimationFrame(loop);
		}

		headerEl.addEventListener('mousemove', function (e) {
			var rect = headerEl.getBoundingClientRect();
			pointer.x = e.clientX - rect.left;
			pointer.y = e.clientY - rect.top;
			pointer.active = true;
		}, { passive: true });
		headerEl.addEventListener('mouseleave', function () {
			pointer.active = false;
		});

		if (window.ResizeObserver) {
			new ResizeObserver(resizeCanvas).observe(headerEl);
		}
		window.addEventListener('resize', resizeCanvas);
		window.addEventListener('load', resizeCanvas);
		resizeCanvas();
		if (!reducedMotion) {
			rafId = window.requestAnimationFrame(loop);
		}
	})();
</script>
@if (!setting('inspect_element'))
<script src="{{ asset('js/disabled.min.js') }}"></script>
@endif
