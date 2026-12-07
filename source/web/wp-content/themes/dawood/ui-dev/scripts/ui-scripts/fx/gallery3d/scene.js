/**
 * 3D project ring (Three.js). Each project is a neobrutalist card: a black hard-shadow
 * plane, a black border plane and the mock-up on top. The ring drifts slowly, spins
 * faster with scroll speed (and bends + splits its colours a little while it does),
 * can be dragged, raises the card under the cursor and opens it on click.
 *
 * Only imported by ./index.js, on the Work page, on wide mouse screens with WebGL.
 */
import {
	Group,
	Mesh,
	MeshBasicMaterial,
	PerspectiveCamera,
	PlaneGeometry,
	Raycaster,
	Scene,
	ShaderMaterial,
	SRGBColorSpace,
	TextureLoader,
	Vector2,
	WebGLRenderer,
} from 'three';
import { ScrollTrigger } from '@@js/third-party-components/gsap-imports';

const INK = 0x121212;
const CARD_W = 1.6;
const CARD_H = 1.0;
const BORDER = 0.045;
const SHADOW = 0.07;

const vertexShader = /* glsl */ `
	uniform float uBend;
	varying vec2 vUv;
	void main() {
		vUv = uv;
		vec3 pos = position;
		pos.z -= uBend * pos.x * pos.x;
		gl_Position = projectionMatrix * modelViewMatrix * vec4(pos, 1.0);
	}
`;

// Cover-fit the mock-up and split the colour channels a little with scroll speed.
const fragmentShader = /* glsl */ `
	uniform sampler2D uMap;
	uniform float uImageAspect;
	uniform float uPlaneAspect;
	uniform float uSplit;
	uniform float uReady;
	varying vec2 vUv;
	void main() {
		vec2 uv = vUv;
		float r = uPlaneAspect / uImageAspect;
		if (r < 1.0) { uv.x = uv.x * r + (1.0 - r) * 0.5; }
		else { uv.y = uv.y / r + (1.0 - 1.0 / r) * 1.0; }
		vec2 shift = vec2(uSplit, 0.0);
		vec4 base = texture2D(uMap, uv);
		float red = texture2D(uMap, uv + shift).r;
		float blue = texture2D(uMap, uv - shift).b;
		vec3 colour = vec3(red, base.g, blue);
		gl_FragColor = vec4(mix(vec3(0.98, 0.96, 0.89), colour, uReady), 1.0);
		#include <colorspace_fragment>
	}
`;

const createGallery = (container, items) => {
	const renderer = new WebGLRenderer({ antialias: true, alpha: true, powerPreference: 'high-performance' });
	renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
	renderer.outputColorSpace = SRGBColorSpace;
	renderer.domElement.setAttribute('aria-hidden', 'true');
	container.prepend(renderer.domElement);

	const scene = new Scene();
	const camera = new PerspectiveCamera(32, 1, 0.1, 100);
	const ring = new Group();
	scene.add(ring);

	const count = items.length;
	const radius = Math.max(3.2, (count * CARD_W * 1.18) / (Math.PI * 2));
	// Close enough that the front card fills about half the height, and slightly above
	// the ring so the cards on each side show their depth.
	camera.position.set(0, 0.7, radius + 3.4);
	camera.lookAt(0, -0.32, radius - 1.2);

	const geometry = new PlaneGeometry(CARD_W, CARD_H, 32, 1);
	const borderGeometry = new PlaneGeometry(CARD_W + BORDER * 2, CARD_H + BORDER * 2);
	const inkMaterial = new MeshBasicMaterial({ color: INK });
	const loader = new TextureLoader();
	const cards = [];

	items.forEach((item, index) => {
		const angle = (index / count) * Math.PI * 2;
		const card = new Group();
		card.position.set(Math.sin(angle) * radius, 0, Math.cos(angle) * radius);
		card.rotation.y = angle;

		const shadow = new Mesh(borderGeometry, inkMaterial);
		shadow.position.set(SHADOW, -SHADOW, -0.02);
		const border = new Mesh(borderGeometry, inkMaterial);
		border.position.z = -0.01;

		const uniforms = {
			uMap: { value: null },
			uImageAspect: { value: 1.6 },
			uPlaneAspect: { value: CARD_W / CARD_H },
			uBend: { value: 0 },
			uSplit: { value: 0 },
			uReady: { value: 0 },
		};
		const face = new Mesh(geometry, new ShaderMaterial({ uniforms, vertexShader, fragmentShader }));
		face.userData = { item, card };

		loader.load(item.image, (texture) => {
			texture.colorSpace = SRGBColorSpace;
			uniforms.uMap.value = texture;
			uniforms.uImageAspect.value = texture.image.width / texture.image.height;
			uniforms.uReady.value = 1;
		});

		card.add(shadow, border, face);
		ring.add(card);
		cards.push({ card, face, uniforms, lift: 0 });
	});

	// ---- Motion state ----
	let rotation = 0;
	let spin = 0; // extra angular speed from scroll and drag
	let velocity = 0;
	let hovered = null;
	let dragging = false;
	let dragDistance = 0;
	let lastX = 0;
	let visible = false;
	let frame = 0;
	let lastTime = performance.now();

	const pointer = new Vector2(-10, -10);
	const raycaster = new Raycaster();
	const faces = cards.map(({ face }) => face);

	const scrollWatch = ScrollTrigger.create({
		trigger: container,
		start: 'top bottom',
		end: 'bottom top',
		onUpdate: (self) => {
			velocity = self.getVelocity();
		},
	});

	const resize = () => {
		const { width, height } = container.getBoundingClientRect();
		renderer.setSize(width, height, false);
		camera.aspect = width / height;
		camera.updateProjectionMatrix();
	};
	const resizeObserver = new ResizeObserver(resize);
	resizeObserver.observe(container);
	resize();

	const canvas = renderer.domElement;
	const label = container.querySelector('.fx-gallery-label');

	const setPointer = (event) => {
		const box = canvas.getBoundingClientRect();
		pointer.set(((event.clientX - box.left) / box.width) * 2 - 1, -((event.clientY - box.top) / box.height) * 2 + 1);
	};

	canvas.addEventListener('pointermove', (event) => {
		setPointer(event);
		if (dragging) {
			const delta = event.clientX - lastX;
			dragDistance += Math.abs(delta);
			spin += delta * 0.0009;
			lastX = event.clientX;
		}
	});
	canvas.addEventListener('pointerleave', () => pointer.set(-10, -10));
	canvas.addEventListener('pointerdown', (event) => {
		dragging = true;
		dragDistance = 0;
		lastX = event.clientX;
		canvas.setPointerCapture(event.pointerId);
	});
	canvas.addEventListener('pointerup', (event) => {
		dragging = false;
		canvas.releasePointerCapture(event.pointerId);
		if (dragDistance < 6 && hovered) window.location.href = hovered.userData.item.url;
	});

	const pickHovered = () => {
		raycaster.setFromCamera(pointer, camera);
		// Faces are single-sided, so cards turned away from the camera are never hit.
		const next = raycaster.intersectObjects(faces, false)[0]?.object ?? null;
		if (next !== hovered) {
			hovered = next;
			canvas.style.cursor = hovered ? 'pointer' : 'grab';
			if (label) label.textContent = hovered ? hovered.userData.item.title : 'Drag to spin · click a project to open it';
		}
	};

	const tick = (now) => {
		frame = requestAnimationFrame(tick);
		const delta = Math.min((now - lastTime) / 1000, 0.05);
		lastTime = now;

		const scrollSpin = Math.max(-2.5, Math.min(2.5, velocity / 1400));
		velocity *= 0.9;
		spin *= 0.92;
		rotation += (hovered && !dragging ? 0.02 : 0.12) * delta + spin * 0.1 + scrollSpin * delta;
		ring.rotation.y = -rotation;

		const speed = Math.min(Math.abs(scrollSpin) + Math.abs(spin) * 4, 2);
		pickHovered();

		cards.forEach((entry) => {
			const target = entry.face === hovered ? 1 : 0;
			entry.lift += (target - entry.lift) * 0.12;
			entry.face.position.z = entry.lift * 0.12;
			entry.face.scale.setScalar(1 + entry.lift * 0.05);
			entry.uniforms.uBend.value += (speed * 0.09 - entry.uniforms.uBend.value) * 0.1;
			entry.uniforms.uSplit.value += (speed * 0.006 - entry.uniforms.uSplit.value) * 0.1;
		});

		renderer.render(scene, camera);
	};

	const start = () => {
		if (frame) return;
		lastTime = performance.now();
		frame = requestAnimationFrame(tick);
	};
	const stop = () => {
		cancelAnimationFrame(frame);
		frame = 0;
	};

	// Render only while the gallery is on screen and the tab is visible.
	const visibility = new IntersectionObserver(([entry]) => {
		visible = entry.isIntersecting;
		if (visible && !document.hidden) start();
		else stop();
	});
	visibility.observe(container);
	document.addEventListener('visibilitychange', () => (document.hidden || !visible ? stop() : start()));

	canvas.style.cursor = 'grab';

	return () => {
		stop();
		visibility.disconnect();
		resizeObserver.disconnect();
		scrollWatch.kill();
		renderer.dispose();
		canvas.remove();
	};
};

export default createGallery;
