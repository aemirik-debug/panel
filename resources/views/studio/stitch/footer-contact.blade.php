<div class="{{ $wideFooter ? 'md:col-span-3' : '' }} flex min-w-0 flex-col gap-gutter-sm">
    <a href="/iletisim" class="font-label text-label-md text-light-on-surface uppercase hover:text-moonpik-teal">İletişim</a>
    <a href="mailto:{{ $companyEmail }}" class="break-all font-body text-body-sm text-moonpik-teal hover:underline">{{ $companyEmail }}</a>
    <a href="tel:{{ $companyPhoneLink }}" class="font-body text-body-sm text-light-on-surface-variant hover:underline">{{ $companyPhone }}</a>
</div>
