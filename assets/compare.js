// Shows the before and after pages at a real screen width, scaled to fit.
(function () {
  var width = 390;
  var buttons = document.querySelectorAll('[data-w]');
  function fit() {
    document.querySelectorAll('.ex-frame').forEach(function (frame) {
      var iframe = frame.firstElementChild;
      var room = frame.parentNode.clientWidth - 2;
      var height = width < 600 ? 780 : 1000;
      var scale = Math.min(1, room / width);
      iframe.style.width = width + 'px';
      iframe.style.height = height + 'px';
      iframe.style.transform = 'scale(' + scale + ')';
      frame.style.height = height * scale + 2 + 'px';
    });
  }
  buttons.forEach(function (button) {
    button.addEventListener('click', function () {
      width = Number(button.dataset.w);
      buttons.forEach(function (other) {
        other.setAttribute('aria-pressed', String(other === button));
      });
      fit();
    });
  });
  window.addEventListener('resize', fit);
  fit();
})();
