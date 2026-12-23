import './studio-motion'
import './studio-project-stage'

const menu = document.querySelector('.orbit-mobile')

if (menu) {
    document.addEventListener('click', event => {
        if (event.target.closest('a') || !menu.contains(event.target)) menu.open = false
    })
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && menu.open) {
            menu.open = false
            menu.querySelector('summary').focus()
        }
    })
}

// Motion is optional. The content, navigation and disclosures work without JavaScript.
const motion = matchMedia('(prefers-reduced-motion: no-preference)')
const scene = document.querySelector('.orbit-hero:not(.has-project-stage)')
if (scene && matchMedia('(pointer: fine)').matches) {
    scene.addEventListener('pointermove', event => {
        if (!motion.matches) return
        const bounds = scene.getBoundingClientRect()
        scene.style.setProperty('--pan-x', (0.5 - (event.clientX - bounds.left) / bounds.width) * 15 + 'px')
        scene.style.setProperty('--pan-y', (0.5 - (event.clientY - bounds.top) / bounds.height) * 10 + 'px')
        scene.style.setProperty('--drift', ((event.clientX - bounds.left) / bounds.width - 0.5) * 14 + 'px')
    }, { passive: true })
    scene.addEventListener('pointerleave', () => ['--drift','--pan-x','--pan-y'].forEach(key => scene.style.removeProperty(key)))
}

if (motion.matches && 'IntersectionObserver' in window) {
    const observer = new IntersectionObserver(entries => {
        for (const { isIntersecting, target } of entries) {
            if (!isIntersecting) continue
            target.classList.add('orbit-enter')
            observer.unobserve(target)
        }
    }, { threshold: 0.05 })
    document.querySelectorAll('.orbit-feature, .orbit-process, .orbit-invite').forEach(el => observer.observe(el))
}
