document.addEventListener('DOMContentLoaded', function () {

  var counters = document.querySelectorAll('[data-count-target]');
  counters.forEach(function (el) {
    var target = parseInt(el.getAttribute('data-count-target') || '0', 10);
    var duration = 900;
    var start = 0;
    var startTime = null;
    function step(timestamp) {
      if (!startTime) startTime = timestamp;
      var progress = Math.min((timestamp - startTime) / duration, 1);
      var value = Math.floor(progress * (target - start) + start);
      el.textContent = value;
      if (progress < 1) {
        window.requestAnimationFrame(step);
      }
    }
    window.requestAnimationFrame(step);
  });


  var mobileMenuBtn = document.getElementById('mobileMenuBtn');
  if (mobileMenuBtn) {
    mobileMenuBtn.addEventListener('click', function () {
      var nav = document.getElementById('mobileNav');
      if (nav) nav.classList.toggle('hidden');
    });
  }
});
