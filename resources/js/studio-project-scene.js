import {
    ACESFilmicToneMapping, AmbientLight, BoxGeometry, CanvasTexture, Color,
    CylinderGeometry, DirectionalLight, Group, Mesh, MeshBasicMaterial,
    MeshStandardMaterial, PerspectiveCamera, PlaneGeometry, PointLight,
    Scene, SRGBColorSpace, TorusGeometry, WebGLRenderer, MathUtils,
} from 'three'
import { RoundedBoxGeometry } from 'three/addons/geometries/RoundedBoxGeometry.js'

const builders = {
    'berbergo-beauty': salon,
    'berbergo-store': store,
    'moonpik-panel': panel,
    'istanbul-erkek-berberleri-odasi': chamber,
}

const pastel = '#eeecf9'
const dark = '#13122a'
const paint = (color, metalness = .1, roughness = .32) => new MeshStandardMaterial({ color, metalness, roughness })
const rounded = (width, height, depth, radius) => new RoundedBoxGeometry(width, height, depth, 3, radius)

function insert(parent, geometry, material, x = 0, y = 0, z = 0) {
    const mesh = new Mesh(geometry, material)
    mesh.position.set(x, y, z)
    parent.add(mesh)
    return mesh
}

function lettering(ctx, text, x, y, size, color = dark, weight = 600) {
    ctx.fillStyle = color
    ctx.font = `${weight} ${size}px "Segoe UI", sans-serif`
    ctx.fillText(text, x, y)
}

function rectangle(ctx, x, y, width, height, radius, color) {
    ctx.beginPath()
    ctx.roundRect(x, y, width, height, radius)
    ctx.fillStyle = color
    ctx.fill()
}

function display(group, width, height, pixelsWide, pixelsHigh, distance, draw) {
    const canvas = document.createElement('canvas')
    canvas.width = pixelsWide
    canvas.height = pixelsHigh
    const ctx = canvas.getContext('2d')
    const map = new CanvasTexture(canvas)
    map.colorSpace = SRGBColorSpace
    map.anisotropy = 4
    insert(group, new PlaneGeometry(width, height), new MeshBasicMaterial({ map, toneMapped: false }), 0, 0, distance)
    return choice => {
        ctx.clearRect(0, 0, pixelsWide, pixelsHigh)
        draw(ctx, choice)
        map.needsUpdate = true
    }
}

function phone(group, width, height, color) {
    insert(group, rounded(width, height, .20, .15), paint(color, .58, .24))
    insert(group, rounded(width - .045, height - .045, .07, .12), paint('#080711', .2), 0, 0, .085)
    insert(group, rounded(.034, .38, .09, .015), paint(color, .48), -width / 2, .45)
}

function salon(group, accent) {
    const handset = new Group()
    handset.rotation.set(-.05, .42, .13)
    handset.position.set(-.57, .03, .35)
    group.add(handset)
    phone(handset, 1.72, 3.23, '#b8a5f2')
    const draw = display(handset, 1.52, 2.98, 432, 846, .123, (ctx, choice) => {
        const gradient = ctx.createLinearGradient(0, 0, 360, 490)
        gradient.addColorStop(0, '#1c1436')
        gradient.addColorStop(.65, '#452a74')
        gradient.addColorStop(1, '#150b29')
        ctx.fillStyle = gradient
        ctx.fillRect(0, 0, 432, 846)
        rectangle(ctx, 152, 12, 128, 25, 13, '#070612')
        lettering(ctx, 'BerberGo', 27, 101, 43, '#ffffff')
        lettering(ctx, 'BEAUTY', 29, 132, 22, accent)
        rectangle(ctx, 20, 179, 392, 442, 23, '#f9f5ff')
        lettering(ctx, 'Yeni randevu', 47, 246, 38)
        lettering(ctx, 'Saç tasarımı · 45 dk', 47, 291, 26, '#625977', 450)
        for (const [index, time] of ['10.00', '11.15', '14.30'].entries()) {
            const selected = choice === index
            rectangle(ctx, 48, 331 + index * 80, 336, 59, 11, selected ? '#302056' : '#ede8f8')
            lettering(ctx, time, 68, 371 + index * 80, 28, selected ? '#fff' : dark)
            if (selected) lettering(ctx, '✓', 335, 370 + index * 80, 25, '#fff')
        }
        lettering(ctx, 'SALON TAKVİMİ', 28, 691, 20, accent)
        lettering(ctx, ['10.00', '11.15', '14.30'][choice], 27, 756, 55, '#fff')
    })

    const laptop = new Group()
    laptop.rotation.set(-.09, -.27, -.08)
    laptop.position.set(.9, .04, -.68)
    group.add(laptop)
    insert(laptop, rounded(1.91, 1.4, .12, .08), paint('#7861ca', .45))
    const drawCalendar = display(laptop, 1.76, 1.25, 600, 426, .065, (ctx, choice) => {
        ctx.fillStyle = '#2a1e47'
        ctx.fillRect(0, 0, 600, 426)
        lettering(ctx, 'Salon takvimi', 36, 69, 43, '#f9f3ff')
        for (let i = 0; i < 3; i++) {
            rectangle(ctx, 33, 110 + 96 * i, 532, 72, 12, i === choice ? '#a482fa' : '#39295a')
            lettering(ctx, ['10.00', '11.15', '14.30'][i], 56, 156 + 96 * i, 35, i === choice ? '#160d2b' : '#d5ceec')
        }
    })
    return choice => { draw(choice); drawCalendar(choice) }
}

function store(group, accent) {
    const jars = []
    for (const [index, x] of [-1.21, .04, 1.17].entries()) {
        const jar = new Group()
        jar.position.set(x, -.3, index === 1 ? .53 : -.34)
        jar.rotation.z = [.12, -.08, -.16][index]
        jar.rotation.y = [.08, -.14, -.35][index]
        group.add(jar)
        const height = [.92, 1.62, 1.13][index]
        insert(jar, new CylinderGeometry(.44, .49, height, 48), paint(['#6599e7', '#204b80', '#b9a6e6'][index], .42))
        insert(jar, new CylinderGeometry(.47, .47, .3, 48), paint('#d4e3f8', .74, .22), 0, height / 2 + .14)
        insert(jar, new CylinderGeometry(.485, .485, .035, 48), paint('#e9edff', .46), 0, -height / 2 + .045)
        const label = display(jar, .72, .51, 460, 326, .49, (ctx, choice) => {
            rectangle(ctx, 0, 0, 460, 326, 12, '#f0f5ff')
            lettering(ctx, 'BerberGo', 28, 82, 47, '#132137', 650)
            lettering(ctx, 'STORE', 30, 123, 27, '#396581')
            lettering(ctx, ['BAKIM', 'STYLING', 'SALON'][index], 31, 212, 37, '#0b345a', 650)
            lettering(ctx, (choice + 1) * 6 + ' ürün', 31, 278, 35, '#24466e')
        })
        jars.push({ jar, label })
    }
    return choice => jars.forEach(({ jar, label }, index) => {
        jar.userData.lift = index <= choice ? .28 : -.15
        label(choice)
    })
}

function browser(group, width, height, color) {
    insert(group, rounded(width, height, .15, .12), paint(color, .4))
    insert(group, rounded(width + .23, .12, .7, .055), paint(color, .58), 0, -height / 2 - .08, .19)
}

function panel(group, accent) {
    const browserGroup = new Group()
    browserGroup.position.set(.17, .08, .26)
    browserGroup.rotation.set(-.1, -.34, -.07)
    group.add(browserGroup)
    browser(browserGroup, 3.5, 2.37, '#78adab')
    const draw = display(browserGroup, 3.29, 2.15, 768, 500, .081, (ctx, choice) => {
        ctx.fillStyle = '#ecf6f3'
        ctx.fillRect(0, 0, 768, 500)
        ctx.fillStyle = '#192d31'
        ctx.fillRect(0, 0, 187, 500)
        lettering(ctx, 'MoonPik', 21, 69, 33, '#f1fffc')
        const titles = ['Ana sayfa', 'Projeler', 'İletişim']
        titles.forEach((title, index) => {
            if (index === choice) rectangle(ctx, 12, 118 + index * 66, 163, 47, 8, '#24564f')
            lettering(ctx, title, 23, 149 + index * 66, 24, '#f1fffc')
        })
        lettering(ctx, 'Site yönetimi', 215, 57, 27, '#24514c')
        const gradient = ctx.createLinearGradient(229, 82, 744, 408)
        gradient.addColorStop(0, '#245954')
        gradient.addColorStop(1, '#102e36')
        rectangle(ctx, 214, 87, 529, 190, 14, gradient)
        lettering(ctx, titles[choice], 243, 173, 52, '#eefffa')
        lettering(ctx, ['Başlık ve kapak', 'Görseller ve açıklamalar', 'Adres ve form'][choice], 245, 223, 25, accent)
        for (let index = 0; index < 3; index++) {
            rectangle(ctx, 214 + 180 * index, 308, 163, 135, 11, '#cfe7e1')
            rectangle(ctx, 235 + 180 * index, 406, 101, 9, 4, '#659b8b')
        }
    })
    return draw
}

function chamber(group, accent) {
    const laptop = new Group()
    laptop.position.set(-.42, .03, -.25)
    laptop.rotation.set(-.12, .28, .08)
    group.add(laptop)
    browser(laptop, 3.25, 2.05, '#c69173')
    const handset = new Group()
    handset.position.set(1.0, -.12, .81)
    handset.rotation.set(.03, -.30, -.14)
    group.add(handset)
    phone(handset, 1.13, 2.21, '#c08351')
    const draw = (ctx, width, height, choice) => {
        ctx.fillStyle = '#2c1917'
        ctx.fillRect(0, 0, width, height)
        lettering(ctx, 'İstanbul', width * .066, height * .14, width * .095, '#fff7ef')
        lettering(ctx, 'Erkek Berberleri Odası', width * .066, height * .218, width * .066, accent)
        rectangle(ctx, width * .065, height * .3, width * .87, height * .29, 11, '#744c38')
        lettering(ctx, ['Eğitim', 'Etkinlik', 'Toplantı'][choice], width * .106, height * .47, width * .101, '#fff6eb')
        lettering(ctx, 'DUYURULAR', width * .066, height * .72, width * .065, accent)
        rectangle(ctx, width * .068, height * .78, width * .69, height * .036, 4, '#a3745f')
        rectangle(ctx, width * .068, height * .855, width * .78, height * .036, 4, '#79503e')
    }
    const wide = display(laptop, 3.02, 1.82, 640, 386, .082, (ctx, choice) => draw(ctx, 640, 386, choice))
    const tall = display(handset, .959, 1.977, 300, 618, .123, (ctx, choice) => draw(ctx, 300, 618, choice))
    return choice => { wide(choice); tall(choice) }
}

function gallery(scene) {
    const wall = new Group()
    // The wall shares eight textures across its panels.
    const covers = ['salon-small', 'crm', 'pazaryeri', 'mobil', 'lunar-orbit-small', 'egitim', 'oyun', 'emlak']
    const materials = covers.map(() => new MeshBasicMaterial({ color: '#2c2050', transparent: true, opacity: .51, toneMapped: false }))
    const geometry = new PlaneGeometry(1.57, .94)
    scene.add(wall)

    for (let column = -4; column <= 4; column++) {
        const angle = column * .305
        for (let row = -2; row < 2; row++) {
            const index = (column * 3 + row * 7 + 40) % covers.length
            const tile = insert(wall, geometry, materials[index], Math.sin(angle) * 5.7, row * 1.05 + .28, -8.1 + 5.7 * (1 - Math.cos(angle)))
            tile.rotation.y = -angle
        }
    }
    covers.forEach((cover, index) => {
        const image = new Image()
        image.decoding = 'async'
        image.onload = () => {
            const canvas = document.createElement('canvas')
            canvas.width = 320
            canvas.height = 192
            const ctx = canvas.getContext('2d')
            const ratio = Math.max(320 / image.naturalWidth, 192 / image.naturalHeight)
            const width = ratio * image.naturalWidth
            const height = ratio * image.naturalHeight
            ctx.drawImage(image, (320 - width) / 2, (192 - height) / 2, width, height)
            const map = new CanvasTexture(canvas)
            map.colorSpace = SRGBColorSpace
            materials[index].map = map
            materials[index].color.set('#b3a3dd')
            materials[index].needsUpdate = true
            scene.dispatchEvent({ type: 'texture' })
        }
        image.src = '/studio/' + cover + '.webp'
    })
    return wall
}

export function createProjectScene(canvas, { reducedMotion, onReady }) {
    const renderer = new WebGLRenderer({ canvas, alpha: true, antialias: true, powerPreference: 'low-power' })
    renderer.outputColorSpace = SRGBColorSpace
    renderer.toneMapping = ACESFilmicToneMapping
    renderer.toneMappingExposure = 1.45
    const scene = new Scene()
    const camera = new PerspectiveCamera(37, 1, .1, 50)
    const models = new Map()
    const wall = gallery(scene)
    const pivot = new Group()
    scene.add(pivot, new AmbientLight('#b6a8ff', 1.7))
    const key = new DirectionalLight('#ffebe7', 2.8)
    key.position.set(-3, 4, 4)
    scene.add(key)
    const fill = new PointLight('#9d79ff', 55, 13)
    fill.position.set(3, .5, 1.8)
    scene.add(fill)
    const rim = new PointLight('#c0a5ff', 24, 10)
    rim.position.set(-1.8, 1.25, -2.1)
    scene.add(rim)
    const accentColor = new Color('#c0a5ff')
    const base = new Group()
    base.position.set(0, -1.73, -.1)
    scene.add(base)
    insert(base, new CylinderGeometry(2.02, 2.2, .13, 72), paint('#251b49', .71, .28))
    const lightRing = new MeshBasicMaterial({ color: '#c0a5ff', transparent: true, opacity: .9, toneMapped: false })
    for (const radius of [1.86, 2.1, 2.36]) {
        const ring = insert(base, new TorusGeometry(radius, .011, 6, 96), lightRing, 0, .079, 0)
        ring.rotation.x = -Math.PI / 2
    }
    let width = 0
    let height = 0
    let cameraDistance = 7.7
    let active
    let leaving
    let change
    let frame = 0
    let portrait = false
    let visible = true
    let contextAvailable = true
    let pointerX = 0
    let pointerY = 0
    let scroll = 0

    function request() {
        if (!frame && visible && contextAvailable && !document.hidden) frame = requestAnimationFrame(render)
    }

    function resize() {
        width = canvas.clientWidth
        height = canvas.clientHeight
        if (!width || !height) return
        portrait = width < 490
        const pixelRatio = Math.min(devicePixelRatio, portrait ? 1.35 : 1.65)
        renderer.setPixelRatio(pixelRatio)
        renderer.setSize(width, height, false)
        camera.aspect = width / height
        cameraDistance = Math.max(7.7, 7.4 / Math.min(1, camera.aspect))
        if (camera.position.z === 0) camera.position.set(0, 1.1, cameraDistance)
        camera.updateProjectionMatrix()
        request()
    }

    function render(time) {
        frame = 0
        if (!active || !width || !height || !visible || !contextAvailable) return
        const blend = reducedMotion.matches ? 1 : .12
        let moving = false
        function ease(object, field, target, rate = blend) {
            object[field] = MathUtils.lerp(object[field], target, rate)
            if (Math.abs(object[field] - target) > .002) moving = true
        }

        const mouseX = reducedMotion.matches ? 0 : pointerX
        const mouseY = reducedMotion.matches ? 0 : pointerY
        const progress = reducedMotion.matches ? 0 : scroll
        let sweep = 0
        if (change) {
            const elapsed = Math.max(0, time - change.started)
            const t = reducedMotion.matches ? 1 : Math.min(1, elapsed / 690)
            const enter = 1 - (1 - t) ** 3
            const exit = t * (2 - t)
            sweep = Math.sin(t * Math.PI) * change.direction
            active.position.set(change.direction * 2.35 * (1 - enter), -.12 * (1 - enter), -3.8 * (1 - enter))
            active.rotation.y = change.direction * .94 * (1 - enter)
            if (leaving) {
                leaving.position.x = MathUtils.lerp(change.fromX, -change.direction * 3.8, exit)
                leaving.position.z = MathUtils.lerp(change.fromZ, -5.3, exit)
                leaving.rotation.y = MathUtils.lerp(change.fromAngle, -change.direction * 1.13, exit)
            }
            if (t === 1) {
                if (leaving) leaving.visible = false
                leaving = undefined
                change = undefined
            } else {
                moving = true
            }
        }

        ease(camera.position, 'x', mouseX * .58 + progress * 1.24 + sweep * .8)
        ease(camera.position, 'y', 1.1 - mouseY * .41 + progress * .72 + Math.abs(sweep) * .32)
        ease(camera.position, 'z', cameraDistance + progress * .63 + Math.abs(sweep) * .4)
        camera.lookAt(0, portrait ? .02 : .08, 0)
        ease(pivot.rotation, 'y', mouseX * .16 - progress * .22)
        ease(wall.rotation, 'y', mouseX * -.21 + progress * .32 - sweep * .24)
        ease(base.rotation, 'y', -progress * .24)
        ease(rim, 'intensity', 24 + Math.abs(sweep) * 38)
        fill.color.lerp(accentColor, blend)
        lightRing.color.lerp(accentColor, blend)
        rim.color.copy(lightRing.color)
        if (Math.abs(lightRing.color.r - accentColor.r) + Math.abs(lightRing.color.g - accentColor.g)
            + Math.abs(lightRing.color.b - accentColor.b) > .003) moving = true
        active.children.forEach(child => {
            if (child.userData.lift !== undefined) ease(child.position, 'y', child.userData.lift)
        })
        renderer.render(scene, camera)
        onReady()
        if (moving) request()
    }

    function select(slug, accent, choice, direction = 1) {
        accentColor.set(accent)
        let model = models.get(slug)
        if (!model) {
            const group = new Group()
            const update = builders[slug](group, accent)
            model = { group, update }
            models.set(slug, model)
            pivot.add(group)
        }
        if (model.group !== active) {
            if (leaving) leaving.visible = false
            leaving = reducedMotion.matches ? undefined : active
            if (!leaving && active) active.visible = false
            change = leaving ? {
                started: performance.now(),
                direction,
                fromX: leaving.position.x,
                fromZ: leaving.position.z,
                fromAngle: leaving.rotation.y,
            } : undefined
            model.group.position.set(0, 0, 0)
            model.group.rotation.y = 0
            active = model.group
            active.visible = true
        }
        model.update(choice)
        request()
    }

    canvas.addEventListener('webglcontextlost', event => {
        event.preventDefault()
        contextAvailable = false
        onReady(false)
    })
    canvas.addEventListener('webglcontextrestored', () => {
        contextAvailable = true
        resize()
    })
    new ResizeObserver(resize).observe(canvas)
    new IntersectionObserver(([entry]) => {
        visible = entry.isIntersecting
        request()
    }).observe(canvas)
    scene.addEventListener('texture', request)
    reducedMotion.addEventListener('change', request)
    document.addEventListener('visibilitychange', request)
    resize()

    return {
        select,
        move(x, y) { pointerX = x; pointerY = y; request() },
        scroll(progress) { scroll = progress; request() },
    }
}
