export default function init(root, byId, listen) {
    function toggleChip(btn) {
          const active = btn.classList.contains('bg-moonpik-teal');
          if (active) {
            btn.classList.remove('bg-moonpik-teal', 'border-moonpik-teal', 'text-light-on-primary');
            btn.classList.add('bg-light-surface-container-low', 'border-light-outline-variant', 'text-light-on-surface');
          } else {
            btn.classList.add('bg-moonpik-teal', 'border-moonpik-teal', 'text-light-on-primary');
            btn.classList.remove('bg-light-surface-container-low', 'border-light-outline-variant', 'text-light-on-surface');
          }
        }
    listen(root, {
        'action-1': function (event) { byId('mobile-nav-drawer').showModal() },
        'action-2': function (event) { toggleChip(this) },
        'action-3': function (event) { byId('mobile-nav-drawer').close() },
    });
    root.querySelectorAll('.scope-chip').forEach(chip => chip.addEventListener('click', () => { chip.closest('form').elements.subject.value = chip.textContent.trim(); }));
}
