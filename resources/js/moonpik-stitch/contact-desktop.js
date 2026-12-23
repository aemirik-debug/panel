export default function init(root, byId, listen) {
    function selectProjectType(btn, label) {
          byId('selected-project-type').value = label;
          root.querySelectorAll('.project-type-chip').forEach((chip) => {
            chip.classList.remove('border-moonpik-teal', 'bg-moonpik-teal', 'text-light-on-primary');
            chip.classList.add('border-light-outline-variant', 'bg-light-surface-container-low', 'text-light-on-surface');
          });
          btn.classList.remove('border-light-outline-variant', 'bg-light-surface-container-low', 'text-light-on-surface');
          btn.classList.add('border-moonpik-teal', 'bg-moonpik-teal', 'text-light-on-primary');
        }
    listen(root, {
        'action-1': function (event) { byId('mobile-nav-drawer').showModal() },
        'action-2': function (event) { selectProjectType(this, 'Web Platformu / Portal') },
        'action-3': function (event) { selectProjectType(this, 'Mobil Uygulama (iOS & Android)') },
        'action-4': function (event) { selectProjectType(this, 'Özel SaaS / CRM') },
        'action-5': function (event) { selectProjectType(this, 'E-Ticaret / B2B Mağaza') },
        'action-6': function (event) { selectProjectType(this, 'Yapay Zekâ Otomasyonu') },
        'action-7': function (event) { selectProjectType(this, 'Kurumsal Dönüşüm') },
        'action-8': function (event) { byId('mobile-nav-drawer').close() },
    });
}
