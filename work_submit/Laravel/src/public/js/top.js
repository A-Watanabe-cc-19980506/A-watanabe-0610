document.addEventListener('DOMContentLoaded', function () {
  var radios = document.querySelectorAll('input[name="tab-item"]');
  var containers = {
    'tab-1': document.getElementById('tab-1-container'),
    'tab-2': document.getElementById('tab-2-container'),
    'tab-3': document.getElementById('tab-3-container'),
  };

  function updateTab() {
    radios.forEach(function (radio) {
      containers[radio.id].style.display = radio.checked ? '' : 'none';
    });
  }

  radios.forEach(function (radio) {
    radio.addEventListener('change', updateTab);
  });

  updateTab();
});
