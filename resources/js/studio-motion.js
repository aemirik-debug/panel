const reduced = matchMedia('(prefers-reduced-motion: reduce)')
const fine = matchMedia('(pointer:fine)')

for (const catalog of document.querySelectorAll('.orbit-catalog')) {
    const bar = catalog.querySelector('.orbit-filters')
    if (!bar) continue
    bar.hidden = false
    const tiles = [...catalog.querySelectorAll('[data-group]')]
    bar.addEventListener('click', event => {
        const choice = event.target.closest('button')
        if (!choice) return
        for (const button of bar.querySelectorAll('button')) {
            button.setAttribute('aria-pressed', String(choice === button))
        }
        for (const tile of tiles) {
            tile.hidden = !!choice.dataset.filter && tile.dataset.group !== choice.dataset.filter
        }
        catalog.querySelector('[role="status"]').textContent = tiles.filter(tile => !tile.hidden).length + ' hizmet gösteriliyor.'
    })
}

for (const card of document.querySelectorAll('.orbit-tile, .orbit-case-link')) {
    const target = card.querySelector('.orbit-thumbnail,.orbit-cover')
    let pending
    card.addEventListener('pointermove', event => {
        if (!fine.matches || reduced.matches || !target || pending) return
        pending = requestAnimationFrame(() => {
            pending = null
            const rect = card.getBoundingClientRect()
            const x = (event.clientX - rect.left) / rect.width
            const y = (event.clientY - rect.top) / rect.height
            target.style.setProperty('--tilt-x', (x-.5)*7+'deg')
            target.style.setProperty('--tilt-y', (.5-y)*6+'deg')
            target.style.setProperty('--lx', x*100+'%')
            target.style.setProperty('--ly', y*130+'%')
        })
    }, {passive:true})
    card.addEventListener('pointerleave', () => {
        cancelAnimationFrame(pending)
        pending = null
        target?.style.removeProperty('--tilt-x')
        target?.style.removeProperty('--tilt-y')
    })
}

// A rotating, rippling sphere made from latitude rings. Pause entirely offscreen.
const canvas = document.querySelector('.orbit-core canvas')
const ctx = canvas?.getContext('2d')
if (ctx) {
    let frame, last = -100, visible = false, tilt = 0
    function render(time) {
        frame = null
        if (visible && !document.hidden && !reduced.matches) frame = requestAnimationFrame(render)
        if (frame && time - last < 40) return
        last = time
        const angle = reduced.matches ? 0 : time*.00032
        const pitch = .3 + tilt + Math.sin(angle) * .3
        const ct = Math.cos(pitch), st = Math.sin(pitch)
        ctx.clearRect(0, 0, 640, 640)
        for (let i = 1; i < 38; i++) {
            const a = i*Math.PI/38
            const r = Math.sin(a)
            const n = Math.round(r*100)
            ctx.fillStyle = 'hsl('+(178+117*i/38)+' 98% 79%)'
            for (let j = 0; j < n; j++) {
                const b = j*2*Math.PI/n + angle
                const radius = 232 + 23*Math.sin(4*b+angle*2+3*a)*r + 12*Math.cos(7*a+angle*3)
                const x = r*Math.cos(b)*radius, y = Math.cos(a)*radius, z = r*Math.sin(b)*radius
                const depth = (z*ct-y*st)/275
                const size = 1.75 + depth
                ctx.globalAlpha = .55 + depth*.44
                ctx.beginPath()
                ctx.arc(320+x, 320+y*ct+z*st, size, 0, Math.PI*2)
                ctx.fill()
            }
        }
    }
    function refresh() {
        cancelAnimationFrame(frame)
        last = -100
        render(performance.now())
    }
    canvas.closest('.orbit-lab').addEventListener('pointermove', e => {
        if (fine.matches && !reduced.matches) tilt = (e.clientY/innerHeight-.5)*.6
    }, {passive:true})
    if ('IntersectionObserver' in window) {
        new IntersectionObserver(([entry]) => {
            visible = entry.isIntersecting
            refresh()
        }).observe(canvas)
    } else refresh()
    document.addEventListener('visibilitychange', refresh)
    reduced.addEventListener('change', refresh)
}
