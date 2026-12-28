/**
 * DONDONG 3D IMMERSIVE EXPERIENCE
 * Inspired by Fizzi Three.js cinematic 3D product storytelling.
 * Features:
 * - Parametric DonDong Ambarella Beverage Container with PBR physical glass, frosted liquid & cap
 * - Procedural condensation bump map & multi-variant high-resolution label texture
 * - Orbiting realistic 3D Kedondong (Ambarella) fruit & translucent ice cubes
 * - 6-Scene GSAP ScrollTrigger choreography with smooth camera & model transitions
 * - Interactive Flavor Switcher with 360° spin & dynamic lighting
 * - Mobile responsive framing & prefers-reduced-motion compliance
 */

(function () {
    'use strict';

    if (typeof THREE === 'undefined') {
        console.warn('Three.js not loaded. 3D experience will be disabled.');
        return;
    }

    const container = document.getElementById('webgl-stage');
    if (!container) return;

    // Check prefers-reduced-motion
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (prefersReducedMotion || !window.gsap || !window.ScrollTrigger) return;

    // State
    let scene, camera, renderer;
    let bottleMotion, bottleGroup, bottleMesh, liquidMesh, labelMesh, capMesh;
    let fruitGroup, fruitWhole, fruitSlice;
    let iceCubes = [];
    let droplets = [];
    let lights = {};
    let mouse = { x: 0, y: 0, targetX: 0, targetY: 0 };
    let isMobile = window.innerWidth < 1024;
    let currentVariant = 0;
    let animationFrameId = null;
    let isVisible = true;

    // Flavor Profiles matching authentic DonDong product catalog
    const FLAVOR_PROFILES = [
        {
            id: 'original',
            name: 'DonDong! Original Ambarella',
            tagline: 'Sweet Kedondong Papaya & Yogurt',
            badge: '✨ Best Seller',
            liquidColor: 0x22c55e,
            liquidEmissive: 0x052e16,
            lightTint: 0x4ade80,
            bgGradient: 'radial-gradient(ellipse at 50% 30%, rgba(34,197,94,0.18) 0%, rgba(5,17,8,0.98) 75%)',
            labelColorA: '#064e26',
            labelColorB: '#15803d',
            accentColor: '#facc15'
        },
        {
            id: 'kiamboy',
            name: 'DonDong! Ambarella Kiamboy RTD',
            tagline: 'Ambarella Kiamboy & Yogurt Drink',
            badge: '🔥 Perut Pedas Langsung Tuntas',
            liquidColor: 0xeab308,
            liquidEmissive: 0x451a03,
            lightTint: 0xfde047,
            bgGradient: 'radial-gradient(ellipse at 50% 30%, rgba(234,179,8,0.16) 0%, rgba(5,17,8,0.98) 75%)',
            labelColorA: '#14532d',
            labelColorB: '#ca8a04',
            accentColor: '#fb923c'
        },
        {
            id: 'munsuri',
            name: 'Munsuri Dong Family Pouch',
            tagline: 'Timun Suri + Kedondong Yogurt (30 Gelas)',
            badge: '🏡 Family Size',
            liquidColor: 0x38bdf8,
            liquidEmissive: 0x082f49,
            lightTint: 0x38bdf8,
            bgGradient: 'radial-gradient(ellipse at 50% 30%, rgba(56,189,248,0.16) 0%, rgba(5,17,8,0.98) 75%)',
            labelColorA: '#042f2e',
            labelColorB: '#0284c7',
            accentColor: '#34d399'
        }
    ];

    // =========================================================================
    // 1. TEXTURE GENERATION (Condensation & High-Res Branded Label)
    // =========================================================================

    function createCondensationTexture() {
        const canvas = document.createElement('canvas');
        canvas.width = 512;
        canvas.height = 512;
        const ctx = canvas.getContext('2d');

        ctx.fillStyle = '#808080';
        ctx.fillRect(0, 0, 512, 512);

        // Scattered fine water droplets
        for (let i = 0; i < 450; i++) {
            const x = Math.random() * 512;
            const y = Math.random() * 512;
            const radius = Math.random() * 4 + 1.2;

            const grad = ctx.createRadialGradient(x - radius * 0.3, y - radius * 0.3, radius * 0.1, x, y, radius);
            grad.addColorStop(0, '#ffffff');
            grad.addColorStop(0.6, '#b0b0b0');
            grad.addColorStop(1, '#606060');

            ctx.fillStyle = grad;
            ctx.beginPath();
            ctx.arc(x, y, radius, 0, Math.PI * 2);
            ctx.fill();
        }

        // Larger dripping water trails
        for (let i = 0; i < 15; i++) {
            const x = Math.random() * 512;
            let y = Math.random() * 400;
            const length = Math.random() * 40 + 20;
            const w = Math.random() * 3 + 2;

            ctx.fillStyle = '#d0d0d0';
            ctx.beginPath();
            ctx.ellipse(x, y + length, w, w * 1.5, 0, 0, Math.PI * 2);
            ctx.fill();
        }

        const texture = new THREE.CanvasTexture(canvas);
        texture.wrapS = THREE.RepeatWrapping;
        texture.wrapT = THREE.RepeatWrapping;
        texture.repeat.set(2, 4);
        return texture;
    }

    function createLabelTexture(profile) {
        const canvas = document.createElement('canvas');
        canvas.width = 1024;
        canvas.height = 1024;
        const ctx = canvas.getContext('2d');

        // Background gradient
        const bgGrad = ctx.createLinearGradient(0, 0, 1024, 0);
        bgGrad.addColorStop(0, profile.labelColorA);
        bgGrad.addColorStop(0.5, profile.labelColorB);
        bgGrad.addColorStop(1, profile.labelColorA);
        ctx.fillStyle = bgGrad;
        ctx.fillRect(0, 0, 1024, 1024);

        // Gold metallic hairline borders top and bottom
        ctx.fillStyle = profile.accentColor;
        ctx.fillRect(0, 40, 1024, 12);
        ctx.fillRect(0, 972, 1024, 12);

        // Inner decorative frame
        ctx.strokeStyle = 'rgba(255, 255, 255, 0.2)';
        ctx.lineWidth = 3;
        ctx.strokeRect(60, 80, 904, 864);

        // Subtitle badge
        ctx.fillStyle = '#ffffff';
        ctx.font = '900 32px "Plus Jakarta Sans", sans-serif';
        ctx.textAlign = 'center';
        ctx.letterSpacing = '6px';
        ctx.fillText('GIẢI NHIỆT SAU MÓN CAY', 512, 180);

        // Tagline Pill
        ctx.fillStyle = 'rgba(0, 0, 0, 0.35)';
        ctx.beginPath();
        ctx.roundRect(262, 210, 500, 56, [28]);
        ctx.fill();

        ctx.fillStyle = profile.accentColor;
        ctx.font = '800 24px "Plus Jakarta Sans", sans-serif';
        ctx.fillText('PERUT PEDAS LANGSUNG TUNTAS', 512, 246);

        // Grand Brand Wordmark "Đông"
        ctx.shadowColor = 'rgba(0, 0, 0, 0.6)';
        ctx.shadowBlur = 24;
        ctx.shadowOffsetY = 12;

        ctx.fillStyle = '#faf7e8';
        ctx.font = '900 190px "Outfit", sans-serif';
        ctx.fillText('Đông', 512, 450);

        // Orange Circumflex Accent
        ctx.shadowColor = 'transparent';
        ctx.fillStyle = '#e57e25';
        ctx.beginPath();
        ctx.moveTo(470, 290);
        ctx.lineTo(512, 250);
        ctx.lineTo(554, 290);
        ctx.lineTo(538, 305);
        ctx.lineTo(512, 280);
        ctx.lineTo(486, 305);
        ctx.closePath();
        ctx.fill();

        // Product Name and Flavor Designation
        ctx.fillStyle = '#ffffff';
        ctx.font = '800 44px "Outfit", sans-serif';
        ctx.fillText(profile.name.toUpperCase(), 512, 570);

        ctx.fillStyle = 'rgba(255, 255, 255, 0.85)';
        ctx.font = '500 28px "Plus Jakarta Sans", sans-serif';
        ctx.fillText(profile.tagline, 512, 630);

        // Vitamin & Quality Seal Badges (3 round emblems)
        const badgeY = 770;
        const badges = [
            { title: '100%', sub: 'KEDONDONG' },
            { title: 'HIGH', sub: 'VIT C' },
            { title: 'ALAMI', sub: 'NO PRESERV' }
        ];

        badges.forEach((b, i) => {
            const bx = 260 + i * 252;
            ctx.fillStyle = 'rgba(255, 255, 255, 0.12)';
            ctx.beginPath();
            ctx.arc(bx, badgeY, 68, 0, Math.PI * 2);
            ctx.fill();
            ctx.strokeStyle = profile.accentColor;
            ctx.lineWidth = 4;
            ctx.stroke();

            ctx.fillStyle = '#ffffff';
            ctx.font = '900 28px "Outfit", sans-serif';
            ctx.fillText(b.title, bx, badgeY - 4);
            ctx.fillStyle = profile.accentColor;
            ctx.font = '800 18px "Plus Jakarta Sans", sans-serif';
            ctx.fillText(b.sub, bx, badgeY + 26);
        });

        // Bottom Certifications
        ctx.fillStyle = 'rgba(255, 255, 255, 0.7)';
        ctx.font = '600 20px "Plus Jakarta Sans", sans-serif';
        ctx.fillText('BPOM RI MD • HALAL INDONESIA • NETTO 350ML', 512, 920);

        const texture = new THREE.CanvasTexture(canvas);
        texture.anisotropy = 4;
        return texture;
    }

    // =========================================================================
    // 2. SCENE & LIGHTING SETUP
    // =========================================================================

    function initScene() {
        scene = new THREE.Scene();
        scene.fog = new THREE.FogExp2(0x051108, 0.04);

        camera = new THREE.PerspectiveCamera(38, window.innerWidth / window.innerHeight, 0.1, 100);
        updateCameraFraming();

        renderer = new THREE.WebGLRenderer({
            antialias: true,
            alpha: true,
            powerPreference: 'high-performance'
        });

        renderer.setSize(window.innerWidth, window.innerHeight);
        renderer.setPixelRatio(Math.min(window.devicePixelRatio, 1.75));
        renderer.toneMapping = THREE.ACESFilmicToneMapping;
        renderer.toneMappingExposure = 1.15;
        renderer.outputEncoding = THREE.sRGBEncoding;

        container.appendChild(renderer.domElement);

        // Lighting Architecture (Studio Commercial Grade)
        lights.ambient = new THREE.AmbientLight(0xffffff, 0.5);
        scene.add(lights.ambient);

        // Warm Key Light (Direct Sun/Studio)
        lights.key = new THREE.DirectionalLight(0xfffae0, 1.8);
        lights.key.position.set(4, 6, 4);
        scene.add(lights.key);

        // Cool Emerald Fill Light
        lights.fill = new THREE.DirectionalLight(0x4ade80, 1.2);
        lights.fill.position.set(-4, 2, 2);
        scene.add(lights.fill);

        // High-Intensity Electric Rim Light (Contour Edge Sparkle)
        lights.rim = new THREE.DirectionalLight(0x86efac, 2.4);
        lights.rim.position.set(0, 5, -5);
        scene.add(lights.rim);

        // Floating dynamic glow point light
        lights.glow = new THREE.PointLight(0x22c55e, 2.0, 8);
        lights.glow.position.set(0, 0, 2);
        scene.add(lights.glow);
    }

    function updateCameraFraming() {
        if (!camera) return;
        isMobile = window.innerWidth < 1024;
        if (isMobile) {
            camera.position.set(0, 0, 7.2);
            camera.fov = 42;
        } else {
            camera.position.set(0, 0, 8.2);
            camera.fov = 36;
        }
        // Keep fruit within the narrower portrait camera frustum.
        if (fruitGroup) {
            fruitGroup.scale.setScalar(Math.min(1, camera.aspect * 0.95));
        }
        camera.updateProjectionMatrix();
    }

    // =========================================================================
    // 3. PARAMETRIC 3D BEVERAGE BOTTLE CREATION
    // =========================================================================

    function createDonDongBottle() {
        bottleGroup = new THREE.Group();

        const condensationMap = createCondensationTexture();
        const initialProfile = FLAVOR_PROFILES[0];
        const labelTexture = createLabelTexture(initialProfile);

        // Bottle Lathe Profile Curves
        // Radii & Y Heights to produce authentic ready-to-drink beverage bottle
        const points = [];
        // Base indent
        points.push(new THREE.Vector2(0.0, -1.8));
        points.push(new THREE.Vector2(0.65, -1.78));
        points.push(new THREE.Vector2(0.72, -1.7));
        points.push(new THREE.Vector2(0.75, -1.5));
        // Lower body
        points.push(new THREE.Vector2(0.75, -0.6));
        // Waist taper
        points.push(new THREE.Vector2(0.68, -0.2));
        points.push(new THREE.Vector2(0.68, 0.4));
        // Upper body expansion
        points.push(new THREE.Vector2(0.74, 0.8));
        // Shoulder taper
        points.push(new THREE.Vector2(0.72, 1.2));
        points.push(new THREE.Vector2(0.55, 1.55));
        points.push(new THREE.Vector2(0.36, 1.75));
        // Neck
        points.push(new THREE.Vector2(0.35, 2.05));
        points.push(new THREE.Vector2(0.38, 2.1));
        points.push(new THREE.Vector2(0.34, 2.12));

        const bottleGeometry = new THREE.LatheGeometry(points, 48);

        // Outer Frosted Glass / PET Material
        const bottleMaterial = new THREE.MeshPhysicalMaterial({
            color: 0xffffff,
            transmission: 0.88,
            opacity: 1,
            transparent: true,
            roughness: 0.12,
            metalness: 0.05,
            ior: 1.48,
            reflectivity: 0.85,
            clearcoat: 0.9,
            clearcoatRoughness: 0.08,
            bumpMap: condensationMap,
            bumpScale: 0.025,
            side: THREE.DoubleSide
        });

        bottleMesh = new THREE.Mesh(bottleGeometry, bottleMaterial);
        bottleGroup.add(bottleMesh);

        // Liquid Core (Slightly smaller inside lathe)
        const liquidPoints = points.map(p => new THREE.Vector2(Math.max(0, p.x * 0.95), p.y < 1.7 ? p.y * 0.98 : 1.7));
        const liquidGeometry = new THREE.LatheGeometry(liquidPoints, 40);
        const liquidMaterial = new THREE.MeshPhysicalMaterial({
            color: initialProfile.liquidColor,
            emissive: initialProfile.liquidEmissive,
            emissiveIntensity: 0.35,
            roughness: 0.2,
            transmission: 0.75,
            thickness: 1.2,
            transparent: true,
            opacity: 0.96
        });
        liquidMesh = new THREE.Mesh(liquidGeometry, liquidMaterial);
        bottleGroup.add(liquidMesh);

        // Branded Label Sleeve (Middle cylinder wrapping waist)
        const labelGeometry = new THREE.CylinderGeometry(0.745, 0.745, 1.25, 48, 1, true);
        const labelMaterial = new THREE.MeshStandardMaterial({
            map: labelTexture,
            roughness: 0.32,
            metalness: 0.15,
            side: THREE.DoubleSide
        });
        labelMesh = new THREE.Mesh(labelGeometry, labelMaterial);
        labelMesh.position.y = 0.3;
        labelMesh.rotation.y = Math.PI; // Center label face to front camera
        bottleGroup.add(labelMesh);

        // Signature Ridged Green Cap
        const capGroup = new THREE.Group();
        const capCylinder = new THREE.Mesh(
            new THREE.CylinderGeometry(0.39, 0.39, 0.42, 36),
            new THREE.MeshStandardMaterial({
                color: 0x15803d,
                roughness: 0.35,
                metalness: 0.25
            })
        );
        capGroup.add(capCylinder);

        // Cap Top Bevel
        const capTop = new THREE.Mesh(
            new THREE.SphereGeometry(0.38, 32, 16, 0, Math.PI * 2, 0, Math.PI * 0.25),
            new THREE.MeshStandardMaterial({
                color: 0x166534,
                roughness: 0.3,
                metalness: 0.3
            })
        );
        capTop.position.y = 0.18;
        capGroup.add(capTop);

        capGroup.position.y = 2.22;
        capMesh = capGroup;
        bottleGroup.add(capMesh);

        // Initial Transform & Scale
        bottleGroup.scale.set(0.95, 0.95, 0.95);
        bottleGroup.position.set(0, -0.15, 0);

        bottleMotion = new THREE.Group();
        bottleMotion.rotation.order = 'YXZ';
        bottleMotion.add(...bottleGroup.children.slice());
        bottleGroup.add(bottleMotion);
        scene.add(bottleGroup);
    }

    // =========================================================================
    // 4. ORBITING FRESHNESS ELEMENTS (Ambarella Fruit, Ice & Splashes)
    // =========================================================================

    function createOrbitingElements() {
        fruitGroup = new THREE.Group();

        // 1. Procedural Ambarella (Kedondong) Skin Texture
        const fruitCanvas = document.createElement('canvas');
        fruitCanvas.width = 256;
        fruitCanvas.height = 256;
        const fctx = fruitCanvas.getContext('2d');
        const fgrad = fctx.createLinearGradient(0, 0, 256, 256);
        fgrad.addColorStop(0, '#557c24');
        fgrad.addColorStop(0.5, '#76a735');
        fgrad.addColorStop(1, '#3e5c1a');
        fctx.fillStyle = fgrad;
        fctx.fillRect(0, 0, 256, 256);

        // Natural fruit speckles
        for (let i = 0; i < 200; i++) {
            fctx.fillStyle = Math.random() > 0.5 ? 'rgba(40,65,15,0.45)' : 'rgba(160,200,80,0.35)';
            fctx.beginPath();
            fctx.arc(Math.random() * 256, Math.random() * 256, Math.random() * 2 + 1, 0, Math.PI * 2);
            fctx.fill();
        }
        const fruitTexture = new THREE.CanvasTexture(fruitCanvas);

        // Ambarella Whole Fruit (Oblong Ovoid Geometry)
        const fruitGeo = new THREE.SphereGeometry(0.48, 28, 28);
        fruitGeo.scale(0.85, 1.25, 0.85); // Kedondong shape

        const fruitMat = new THREE.MeshStandardMaterial({
            map: fruitTexture,
            roughness: 0.5,
            metalness: 0.1
        });

        fruitWhole = new THREE.Mesh(fruitGeo, fruitMat);
        fruitWhole.position.set(-2.2, 0.8, -0.6);
        fruitWhole.rotation.set(0.3, 0.5, 0.4);
        fruitGroup.add(fruitWhole);

        // Sliced Half Kedondong (Showing interior flesh & characteristic center)
        const sliceGroup = new THREE.Group();
        const halfGeo = new THREE.SphereGeometry(0.46, 28, 28, 0, Math.PI * 2, 0, Math.PI * 0.5);
        halfGeo.scale(0.85, 1.25, 0.85);
        const outerHalf = new THREE.Mesh(halfGeo, fruitMat);
        sliceGroup.add(outerHalf);

        // Inner flesh disc
        const innerGeo = new THREE.CircleGeometry(0.46 * 0.85, 32);
        const innerCanvas = document.createElement('canvas');
        innerCanvas.width = 256;
        innerCanvas.height = 256;
        const ictx = innerCanvas.getContext('2d');
        const igrad = ictx.createRadialGradient(128, 128, 20, 128, 128, 120);
        igrad.addColorStop(0, '#f2ebd2'); // pale yellow-white core
        igrad.addColorStop(0.6, '#d9e9a8');
        igrad.addColorStop(1, '#8dbf3b');
        ictx.fillStyle = igrad;
        ictx.fillRect(0, 0, 256, 256);

        // Spiky Kedondong Seed Center
        ictx.fillStyle = '#8a652a';
        ictx.beginPath();
        ictx.arc(128, 128, 24, 0, Math.PI * 2);
        ictx.fill();

        const innerMat = new THREE.MeshBasicMaterial({
            map: new THREE.CanvasTexture(innerCanvas),
            side: THREE.DoubleSide
        });
        const innerDisc = new THREE.Mesh(innerGeo, innerMat);
        innerDisc.rotation.x = Math.PI / 2;
        sliceGroup.add(innerDisc);

        sliceGroup.position.set(2.1, -1.1, -0.4);
        sliceGroup.rotation.set(-0.4, 0.6, 0.5);
        fruitSlice = sliceGroup;
        fruitGroup.add(fruitSlice);

        scene.add(fruitGroup);

        // 2. Realistic Floating Glass Ice Cubes
        const iceGeo = new THREE.BoxGeometry(0.4, 0.4, 0.4);
        const iceMat = new THREE.MeshPhysicalMaterial({
            color: 0xffffff,
            transmission: 0.92,
            roughness: 0.08,
            ior: 1.31,
            transparent: true,
            opacity: 0.85
        });

        const iceCoords = [
            { x: -1.8, y: -0.6, z: 0.6, rx: 0.3, ry: 0.5 },
            { x: 1.9, y: 1.2, z: 0.4, rx: 0.8, ry: -0.4 },
            { x: -1.3, y: 1.6, z: -0.8, rx: 0.2, ry: 0.9 },
            { x: 1.5, y: -1.4, z: 0.8, rx: -0.5, ry: 0.3 }
        ];

        iceCoords.forEach((coord, i) => {
            const cube = new THREE.Mesh(iceGeo, iceMat);
            cube.position.set(coord.x, coord.y, coord.z);
            cube.rotation.set(coord.rx, coord.ry, 0);
            cube.userData = {
                originX: coord.x,
                originY: coord.y,
                originZ: coord.z,
                speedX: 0.008 + i * 0.003,
                speedY: 0.01 + i * 0.002
            };
            iceCubes.push(cube);
            scene.add(cube);
        });

        // 3. Floating Sparkling Condensation Droplets
        const dropGeo = new THREE.SphereGeometry(0.06, 12, 12);
        const dropMat = new THREE.MeshPhysicalMaterial({
            color: 0xffffff,
            transmission: 0.95,
            roughness: 0.05,
            ior: 1.33,
            transparent: true
        });

        for (let i = 0; i < 14; i++) {
            const droplet = new THREE.Mesh(dropGeo, dropMat);
            const radius = 1.3 + Math.random() * 1.4;
            const theta = Math.random() * Math.PI * 2;
            const y = (Math.random() - 0.5) * 3.5;

            droplet.position.set(
                Math.cos(theta) * radius,
                y,
                Math.sin(theta) * radius
            );
            droplet.scale.setScalar(Math.random() * 0.8 + 0.5);
            droplet.userData = { theta, radius, y, speed: 0.005 + Math.random() * 0.008 };
            droplets.push(droplet);
            scene.add(droplet);
        }
    }

    // =========================================================================
    // 5. GSAP SCROLLTRIGGER 3D CHOREOGRAPHY (Continuous Storytelling)
    // =========================================================================

    function initScrollAnimation() {
        if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined' || prefersReducedMotion) {
            return;
        }

        gsap.registerPlugin(ScrollTrigger);

        // Match the model to the reserved space in the hero, then expand to full stage.
        const slot = document.querySelector('.hero-product');
        const bounds = () => slot.getBoundingClientRect();
        gsap.fromTo(container, {
            x: () => bounds().left + bounds().width / 2 - innerWidth / 2,
            y: () => bounds().top + scrollY + bounds().height / 2 - innerHeight / 2,
            scale: () => bounds().height / innerHeight * 1.25
        }, {
            x: 0, y: 0, scale: 1, opacity: () => isMobile ? 0.32 : 0.65,
            scrollTrigger: {
                trigger: '#scene-2', start: 'top bottom', end: 'top top',
                scrub: true, invalidateOnRefresh: true
            }
        });

        const sections = Array.from(document.querySelectorAll('main .scene-container'));
        const mainTl = gsap.timeline({ paused: true, defaults: { duration: 1 } });
        const responsiveX = desktopX => () => isMobile ? desktopX * 0.2 : desktopX;

        // SCENE 1 -> SCENE 2: The Taste (Rotate to reveal label profile & glide right)
        mainTl
            .to(bottleGroup.position, {
                x: responsiveX(2.1),
                y: 0.05,
                z: () => isMobile ? -0.4 : 0.1,
                ease: 'power2.inOut'
            }, 0)
            .to(bottleGroup.rotation, {
                x: 0.12,
                y: 1.15,
                z: -0.06,
                ease: 'power2.inOut'
            }, 0)
            .to(fruitWhole.position, {
                x: responsiveX(-1.5),
                y: -0.2,
                z: 0.4,
                ease: 'power2.inOut'
            }, 0)
            .to(lights.glow, {
                intensity: 2.8,
                ease: 'none'
            }, 0);

        // SCENE 2 -> SCENE 3: The Fruit Story (Glide across to left, dynamic angle)
        mainTl
            .to(bottleGroup.position, {
                x: responsiveX(-2.0),
                y: -0.1,
                z: () => isMobile ? -0.3 : 0.2,
                ease: 'power2.inOut'
            }, 1)
            .to(bottleGroup.rotation, {
                x: -0.15,
                y: -0.85,
                z: 0.08,
                ease: 'power2.inOut'
            }, 1)
            .to(fruitSlice.position, {
                x: responsiveX(1.4),
                y: 0.3,
                z: 0.8,
                ease: 'power2.inOut'
            }, 1);

        // SCENE 3 -> SCENE 4: Product Showcase (Center-right stance, facing user)
        mainTl
            .to(bottleGroup.position, {
                x: responsiveX(1.6),
                y: 0.1,
                z: () => isMobile ? -0.2 : 0.3,
                ease: 'power2.inOut'
            }, 2)
            .to(bottleGroup.rotation, {
                x: 0.05,
                y: 0.15,
                z: -0.02,
                ease: 'power2.inOut'
            }, 2);

        // SCENE 4 -> SCENE 5: Testimonials Splash (Ascend, burst droplets outward)
        mainTl
            .to(bottleGroup.position, {
                x: 0,
                y: 0.55,
                z: -0.4,
                ease: 'power2.inOut'
            }, 3)
            .to(bottleGroup.rotation, {
                x: 0.28,
                y: 3.14,
                z: 0.05,
                ease: 'power2.inOut'
            }, 3);

        // Burst ice cubes & droplets outward in Scene 5
        iceCubes.forEach((cube, idx) => {
            mainTl.to(cube.position, {
                x: cube.userData.originX * 1.6,
                y: cube.userData.originY * 1.4,
                z: cube.userData.originZ * 1.8,
                ease: 'power2.out'
            }, 3);
        });

        // SCENE 5 -> SCENE 6: Grand CTA Order Hub (Heroic stance with high-impact rim shine)
        mainTl
            .to(bottleGroup.position, {
                x: responsiveX(1.5),
                y: -0.15,
                z: 0.1,
                ease: 'power2.inOut'
            }, 4)
            .to(bottleGroup.rotation, {
                x: 0.05,
                y: 0.4,
                z: -0.04,
                ease: 'power2.inOut'
            }, 4)
            .to(lights.rim, {
                intensity: 3.2,
                ease: 'power2.out'
            }, 4);

        // Map each section to one transition, including tall mobile sections.
        let stops = [];
        function syncScroll(trigger) {
            const y = trigger.scroll();
            const next = stops.findIndex(top => top > y);
            if (next < 0) {
                mainTl.time(stops.length);
                return;
            }
            const start = Math.max(stops[next - 1] || 0, stops[next] - innerHeight);
            const progress = Math.max(0, (y - start) / (stops[next] - start));
            mainTl.time(next + progress);
        }

        ScrollTrigger.create({
            start: 0, end: 'max',
            onRefresh(trigger) {
                updateCameraFraming();
                mainTl.time(0).invalidate();
                stops = sections.slice(1).map(section => section.getBoundingClientRect().top + scrollY);
                syncScroll(trigger);
            },
            onUpdate: syncScroll
        });
    }

    // =========================================================================
    // 6. INTERACTIVE FLAVOR SWITCHER API (Fizzi Carousel Inspired)
    // =========================================================================

    window.switchDonDongVariant = function (index) {
        if (!bottleGroup || index === currentVariant || !FLAVOR_PROFILES[index]) return;
        currentVariant = index;
        const profile = FLAVOR_PROFILES[index];

        // 1. Cinematic 360-degree rotation spin
        if (typeof gsap !== 'undefined') {
            gsap.to(bottleMotion.rotation, {
                y: Math.PI * 2, overwrite: true,
                onComplete: () => { bottleMotion.rotation.y = 0; },
                duration: 1.1,
                ease: 'power3.out'
            });

            // 2. Liquid color morph
            if (liquidMesh) {
                gsap.to(liquidMesh.material.color, {
                    r: new THREE.Color(profile.liquidColor).r,
                    g: new THREE.Color(profile.liquidColor).g,
                    b: new THREE.Color(profile.liquidColor).b,
                    duration: 0.8
                });
                gsap.to(liquidMesh.material.emissive, {
                    r: new THREE.Color(profile.liquidEmissive).r,
                    g: new THREE.Color(profile.liquidEmissive).g,
                    b: new THREE.Color(profile.liquidEmissive).b,
                    duration: 0.8
                });
            }

            // 3. Dynamic Glow & Fill Light Shift
            if (lights.glow) {
                gsap.to(lights.glow.color, {
                    r: new THREE.Color(profile.lightTint).r,
                    g: new THREE.Color(profile.lightTint).g,
                    b: new THREE.Color(profile.lightTint).b,
                    duration: 0.8
                });
            }

            // 4. Background Ambient Stage Aura
            const bgStage = document.getElementById('cinematic-video-stage');
            if (bgStage) {
                bgStage.style.transition = 'background 0.8s ease';
                bgStage.style.background = profile.bgGradient;
            }
        }

        // 5. Update Label Texture
        if (labelMesh) {
            const oldTexture = labelMesh.material.map;
            labelMesh.material.map = createLabelTexture(profile);
            labelMesh.material.needsUpdate = true;
            if (oldTexture) oldTexture.dispose();
        }

        // 6. Synchronize DOM active variant pill/tab states
        document.querySelectorAll('[data-variant-idx]').forEach(el => {
            const idx = parseInt(el.getAttribute('data-variant-idx'), 10);
            if (idx === currentVariant) {
                el.classList.add('ring-2', 'ring-tropical-400', 'bg-white/15', 'scale-[1.03]');
                el.classList.remove('opacity-60');
            } else {
                el.classList.remove('ring-2', 'ring-tropical-400', 'bg-white/15', 'scale-[1.03]');
                el.classList.add('opacity-60');
            }
        });
    };

    // =========================================================================
    // 7. MOUSE PARALLAX & ANIMATION RENDER LOOP
    // =========================================================================

    function onMouseMove(e) {
        mouse.targetX = (e.clientX / window.innerWidth - 0.5) * 2;
        mouse.targetY = (e.clientY / window.innerHeight - 0.5) * 2;
    }

    function onResize() {
        if (!camera || !renderer) return;
        camera.aspect = window.innerWidth / window.innerHeight;
        updateCameraFraming();
        renderer.setSize(window.innerWidth, window.innerHeight);
    }

    function onVisibilityChange() {
        isVisible = !document.hidden;
    }

    let clock = new THREE.Clock();

    function animate() {
        animationFrameId = requestAnimationFrame(animate);

        if (!isVisible) return;

        const elapsedTime = clock.getElapsedTime();

        // Smooth mouse lerping
        mouse.x += (mouse.targetX - mouse.x) * 0.05;
        mouse.y += (mouse.targetY - mouse.y) * 0.05;

        // Subtle levitation & floating sine-wave wobble on bottle
        if (bottleGroup && !prefersReducedMotion) {
            bottleMotion.position.y = Math.sin(elapsedTime * 1.8) * 0.05;
            bottleMotion.rotation.z = Math.cos(elapsedTime * 1.4) * 0.025;
            bottleMotion.rotation.x = mouse.y * 0.1;
            bottleMotion.position.x = mouse.x * 0.08;
        }

        // Orbiting ice cubes rotation & floating
        iceCubes.forEach((cube) => {
            cube.rotation.x += cube.userData.speedX;
            cube.rotation.y += cube.userData.speedY;
            cube.position.y = cube.userData.originY + Math.sin(elapsedTime * 2 + cube.userData.originX) * 0.08;
        });

        // Orbiting kedondong fruit gentle motion
        if (fruitWhole) {
            fruitWhole.rotation.y += 0.004;
            fruitWhole.rotation.x = 0.3 + Math.sin(elapsedTime * 1.2) * 0.08;
        }
        if (fruitSlice) {
            fruitSlice.rotation.y -= 0.003;
            fruitSlice.rotation.z = 0.5 + Math.cos(elapsedTime * 1.5) * 0.06;
        }

        // Water droplets gentle drift
        droplets.forEach((d) => {
            d.userData.theta += d.userData.speed;
            d.position.x = Math.cos(d.userData.theta) * d.userData.radius;
            d.position.z = Math.sin(d.userData.theta) * d.userData.radius;
            d.position.y = d.userData.y + Math.sin(elapsedTime * 1.5 + d.userData.theta) * 0.06;
        });

        renderer.render(scene, camera);
    }

    // =========================================================================
    // 8. LIFECYCLE INITIALIZATION
    // =========================================================================

    function init() {
        try {
            initScene();
        } catch (error) {
            console.warn('WebGL unavailable', error);
            return;
        }
        createDonDongBottle();
        createOrbitingElements();
        initScrollAnimation();

        window.addEventListener('mousemove', onMouseMove, { passive: true });
        window.addEventListener('resize', onResize, { passive: true });
        document.addEventListener('visibilitychange', onVisibilityChange);

        animate();
        document.documentElement.classList.add('has-model');
        renderer.domElement.addEventListener('webglcontextlost', () => {
            document.documentElement.classList.remove('has-model');
        });
        renderer.domElement.addEventListener('webglcontextrestored', () => {
            document.documentElement.classList.add('has-model');
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
