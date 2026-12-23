
const stage = document.querySelector('[data-project-stage]')

if (stage) {
    const motion = matchMedia('(prefers-reduced-motion: reduce)')
    const finePointer = matchMedia('(pointer: fine)')
    const canvas = stage.querySelector('canvas')
    const viewport = stage.querySelector('.studio-stage-viewport')
    const photo = stage.querySelector('.studio-stage-photo img')
    const sitePreview = stage.querySelector('.studio-stage-site')
    const nav = stage.querySelector('nav')
    const arrows = stage.querySelector('.studio-stage-arrows')
    const links = [...nav.querySelectorAll('[data-scene]')]
    const kind = stage.querySelector('.studio-stage-kind')
    const title = stage.querySelector('h2')
    const result = stage.querySelector('.studio-stage-result')
    const detail = stage.querySelector('.studio-stage-link')
    const visit = stage.querySelector('.studio-stage-visit')
    const field = stage.querySelector('fieldset')
    const choices = stage.querySelector('.studio-stage-choices')
    const selections = new Map()
    const transitions = [stage.querySelector('.studio-stage-heading'), field, detail]
    let animations = []
    let index = 0
    let scene
    let ticking = false

    function describe(slug, value, position) {
        switch (slug) {
            case 'berbergo-beauty':
                return `Salon takvimi · ${value} · 45 dakika`
            case 'moonpik-panel':
                return ['Başlık ve kapak görseli', 'Proje görselleri ve açıklamaları', 'Adres ve iletişim formu'][position]
            default:
                return `${value} duyurusu · Web ve mobil önizleme`
        }
    }

    function selectChoice(position, direction = 1) {
        if (field.hidden) return
        const link = links[index]
        const { scene: slug, accent } = link.dataset
        selections.set(slug, position)
        Array.from(choices.children).forEach((choice, i) => choice.setAttribute('aria-pressed', String(i === position)))
        result.textContent = describe(slug, choices.children[position].textContent, position)
        scene?.select(slug, accent, position, direction)
    }

    function selectProject(position, direction = Math.sign(position - index)) {
        index = position
        const link = links[index]
        const { scene: slug, accent, image, prompt } = link.dataset
        const showsWebsite = slug === 'berbergo-store'
        const startingChoices = JSON.parse(link.dataset.choices)
        stage.dataset.activeScene = slug
        field.hidden = startingChoices.length === 0
        if (sitePreview) sitePreview.hidden = !showsWebsite
        stage.style.setProperty('--stage-accent', accent)
        if (photo && photo.getAttribute('src') !== image && index !== 0) photo.src = image
        if (photo && index === 0 && firstPhoto) photo.src = firstPhoto
        links.forEach((item, i) => {
            if (i === index) item.setAttribute('aria-current', 'true')
            else item.removeAttribute('aria-current')
        })
        kind.textContent = link.dataset.kind
        title.textContent = link.querySelector('.studio-project-name').textContent
        detail.href = link.href
        visit.hidden = !link.dataset.site
        if (link.dataset.site) {
            visit.href = link.dataset.site
            visit.querySelector('span').textContent = link.dataset.siteLabel
        } else {
            visit.removeAttribute('href')
        }
        field.querySelector('legend').textContent = prompt
        choices.replaceChildren(...startingChoices.map((label, i) => {
            const button = document.createElement('button')
            button.type = 'button'
            button.textContent = label
            button.addEventListener('click', () => selectChoice(i))
            return button
        }))
        if (showsWebsite) result.textContent = 'Profesyonel ürünler, markalar ve kampanyalar tek mağazada.'
        else selectChoice(selections.get(slug) ?? 0, direction)
        animations.forEach(animation => animation.cancel())
        if (direction && !motion.matches) {
            const animated = showsWebsite && sitePreview ? [...transitions, sitePreview] : transitions
            animations = animated.map((element, i) => element.animate(
                [{ opacity: .24, transform: `translateX(${direction * 16}px) translateY(7px)` },
                    { opacity: 1, transform: 'translate(0)' }],
                { duration: 430 + 60 * i, easing: 'cubic-bezier(.16, 1, .3, 1)' },
            ))
        }
    }

    function updateScroll() {
        ticking = false
        const rect = viewport.getBoundingClientRect()
        const progress = Math.max(0, Math.min(1, -rect.top / rect.height))
        scene?.scroll(progress)
    }

    const firstPhoto = photo?.getAttribute('src')
    selectProject(0)
    if (arrows) {
        arrows.hidden = false
        for (const button of arrows.querySelectorAll('button')) {
            button.addEventListener('click', () => {
                const direction = Number(button.dataset.slide)
                selectProject((index + direction + links.length) % links.length, direction)
            })
        }
    }
    links.forEach((link, i) => link.addEventListener('click', event => {
        if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return
        event.preventDefault()
        selectProject(i)
    }))
    nav.addEventListener('keydown', event => {
        if (!['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) return
        event.preventDefault()
        const next = event.key === 'Home' ? 0 : event.key === 'End' ? links.length - 1
            : (index + (event.key === 'ArrowRight' ? 1 : -1) + links.length) % links.length
        selectProject(next)
        links[next].focus()
    })
    viewport.addEventListener('pointermove', event => {
        if (!scene || motion.matches || !finePointer.matches || event.pointerType !== 'mouse') return
        const bounds = viewport.getBoundingClientRect()
        const x = (event.clientX - bounds.left) / bounds.width
        const y = (event.clientY - bounds.top) / bounds.height
        stage.style.setProperty('--spot-x', `${52 + x * 30}%`)
        stage.style.setProperty('--spot-y', `${28 + y * 34}%`)
        scene.move(x * 2 - 1, y * 2 - 1)
    }, { passive: true })
    viewport.addEventListener('pointerleave', () => {
        stage.style.removeProperty('--spot-x')
        stage.style.removeProperty('--spot-y')
        scene?.move(0, 0)
    }, { passive: true })
    window.addEventListener('scroll', () => {
        if (!scene || ticking) return
        ticking = true
        requestAnimationFrame(updateScroll)
    }, { passive: true })

    // Prefer the photograph and interactive controls whenever WebGL cannot initialize.
    const observer = new IntersectionObserver(async ([entry]) => {
        if (!entry.isIntersecting) return
        observer.disconnect()
        try {
            const { createProjectScene } = await import('./studio-project-scene')
            scene = createProjectScene(canvas, {
                reducedMotion: motion,
                onReady: (ready = true) => stage.classList.toggle('has-3d', ready),
            })
            selectChoice(selections.get(links[index].dataset.scene))
            updateScroll()
        } catch {
            stage.classList.remove('has-3d')
        }
    })
    observer.observe(viewport)
}
