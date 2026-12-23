import QRCode from 'qrcode';

for (const details of document.querySelectorAll('[data-menu-qr]')) {
    const canvas = details.querySelector('canvas');
    const download = details.querySelector('[data-qr-download]');

    details.addEventListener('toggle', async () => {
        if (!details.open || !download.hidden) return;

        try {
            await QRCode.toCanvas(canvas, details.dataset.menuQr, { width: 184, margin: 2 });
            download.href = canvas.toDataURL('image/png');
            download.hidden = false;
        } catch {
            canvas.hidden = true;
        }
    });

    if (location.hash === '#qr-menu') details.open = true;
}
