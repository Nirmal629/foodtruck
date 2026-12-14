@once
  <script>
    (function() {
      function formatRemaining(diffSeconds) {
        if (diffSeconds <= 0) {
          return 'Arriving shortly';
        }
        const days = Math.floor(diffSeconds / 86400);
        const hours = Math.floor((diffSeconds % 86400) / 3600);
        const mins = Math.floor((diffSeconds % 3600) / 60);
        const secs = diffSeconds % 60;

        const pad = (n) => String(n).padStart(2, '0');
        if (days > 0) {
          return `${days}d ${hours}h ${pad(mins)}m ${pad(secs)}s`;
        }
        if (hours > 0) {
          return `${hours}h ${pad(mins)}m ${pad(secs)}s`;
        }
        return `${pad(mins)}m ${pad(secs)}s`;
      }

      function updateOrderCountdowns() {
        const nodes = document.querySelectorAll('.js-order-eta-countdown[data-eta]');
        if (!nodes.length) return;
        const nowMs = Date.now();
        nodes.forEach(function(el) {
          const targetMs = Date.parse(el.getAttribute('data-eta'));
          if (Number.isNaN(targetMs)) return;
          const diffSeconds = Math.floor((targetMs - nowMs) / 1000);
          el.textContent = formatRemaining(diffSeconds);
        });
      }

      document.addEventListener('DOMContentLoaded', function() {
        updateOrderCountdowns();
        if (document.querySelector('.js-order-eta-countdown[data-eta]')) {
          setInterval(updateOrderCountdowns, 1000);
        }
      });
    })();
  </script>
@endonce
