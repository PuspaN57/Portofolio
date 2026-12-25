import * as THREE from 'three';
import { OrbitControls } from 'three/examples/jsm/controls/OrbitControls.js';
import { GLTFLoader } from 'three/examples/jsm/loaders/GLTFLoader.js';
import { DRACOLoader } from 'three/examples/jsm/loaders/DRACOLoader.js';

/**
 * Inisialisasi viewer Three.js pada elemen container.
 * @param {HTMLElement} container
 * @param {string} modelUrl - endpoint stream
 * @param {object} options
 */
export function initThreeViewer(container, modelUrl, options = {}) {
    const {
        thumbnailUrl = null,
        environment = 'studio',
        onProgress = null,
        onError = null,
    } = options;

    // Cek WebGL support
    if (!isWebGLAvailable()) {
        showFallback(container, thumbnailUrl, 'WebGL tidak didukung browser ini.');
        return null;
    }

    const width = container.clientWidth;
    const height = container.clientHeight;

    // Scene
    const scene = new THREE.Scene();
    scene.background = new THREE.Color(0x151515);

    // Camera
    const camera = new THREE.PerspectiveCamera(45, width / height, 0.1, 1000);
    camera.position.set(0, 1.5, 4);

    // Renderer
    const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: false });
    renderer.setSize(width, height);
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.0;
    container.appendChild(renderer.domElement);

    // Controls
    const controls = new OrbitControls(camera, renderer.domElement);
    controls.enableDamping = true;
    controls.dampingFactor = 0.05;
    controls.enableZoom = true;
    controls.enablePan = true;
    controls.enableRotate = true;
    controls.minDistance = 1;
    controls.maxDistance = 20;
    controls.target.set(0, 0.5, 0);
    controls.update();

    // Lights — preset "studio"
    const lights = createLighting(scene, environment);

    // Loader + progress
    const loader = new GLTFLoader();
    const dracoLoader = new DRACOLoader();
    dracoLoader.setDecoderPath('https://www.gstatic.com/draco/versioned/decoders/1.5.6/');
    loader.setDRACOLoader(dracoLoader);

    let model = null;
    let wireframe = false;
    let originalMaterials = new Map();

    loader.load(
        modelUrl,
        (gltf) => {
            model = gltf.scene;
            scene.add(model);

            // Auto fit camera
            const box = new THREE.Box3().setFromObject(model);
            const size = box.getSize(new THREE.Vector3());
            const center = box.getCenter(new THREE.Vector3());
            const maxDim = Math.max(size.x, size.y, size.z);
            const distance = maxDim * 2.2;

            camera.position.set(center.x, center.y + maxDim * 0.3, center.z + distance);
            controls.target.copy(center);
            controls.update();

            // Simpan material asli untuk wireframe toggle
            model.traverse((child) => {
                if (child.isMesh && child.material) {
                    originalMaterials.set(child.uuid, child.material.clone());
                }
            });

            if (onProgress) onProgress(100);
        },
        (xhr) => {
            if (xhr.lengthComputable && onProgress) {
                const percent = Math.round((xhr.loaded / xhr.total) * 100);
                onProgress(percent);
            }
        },
        (error) => {
            console.error('Model load error:', error);
            showFallback(container, thumbnailUrl, 'Gagal memuat model 3D.');
            if (onError) onError(error);
        }
    );

    // Animation loop
    let rafId;
    function animate() {
        rafId = requestAnimationFrame(animate);
        controls.update();
        renderer.render(scene, camera);
    }
    animate();

    // Resize observer
    const resizeObserver = new ResizeObserver(() => {
        const w = container.clientWidth;
        const h = container.clientHeight;
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
        renderer.setSize(w, h);
    });
    resizeObserver.observe(container);

    // API kontrol
    return {
        resetCamera() {
            if (!model) return;
            const box = new THREE.Box3().setFromObject(model);
            const center = box.getCenter(new THREE.Vector3());
            const size = box.getSize(new THREE.Vector3());
            const maxDim = Math.max(size.x, size.y, size.z);
            camera.position.set(center.x, center.y + maxDim * 0.3, center.z + maxDim * 2.2);
            controls.target.copy(center);
            controls.update();
        },

        toggleWireframe() {
            if (!model) return;
            wireframe = !wireframe;
            model.traverse((child) => {
                if (child.isMesh) {
                    const originals = Array.isArray(child.material) ? child.material : [child.material];
                    originals.forEach((mat) => {
                        mat.wireframe = wireframe;
                    });
                }
            });
            return wireframe;
        },

        setLighting(preset) {
            lights.dispose();
            lights.replaceWith(createLighting(scene, preset));
        },

        setMaterialPreview(mode) {
            // 'original' | 'clay'
            if (!model) return;
            model.traverse((child) => {
                if (child.isMesh) {
                    if (mode === 'clay') {
                        child.material = new THREE.MeshStandardMaterial({ color: 0xcccccc, roughness: 0.8 });
                    } else {
                        const original = originalMaterials.get(child.uuid);
                        if (original) child.material = original.clone();
                    }
                }
            });
        },

        fullscreen() {
            if (container.requestFullscreen) container.requestFullscreen();
            else if (container.webkitRequestFullscreen) container.webkitRequestFullscreen();
        },

        dispose() {
            cancelAnimationFrame(rafId);
            resizeObserver.disconnect();
            controls.dispose();
            renderer.dispose();
            originalMaterials.clear();
            if (container.contains(renderer.domElement)) {
                container.removeChild(renderer.domElement);
            }
        },
    };
}

function isWebGLAvailable() {
    try {
        const canvas = document.createElement('canvas');
        return !!(window.WebGLRenderingContext && (canvas.getContext('webgl') || canvas.getContext('experimental-webgl')));
    } catch (e) {
        return false;
    }
}

function showFallback(container, thumbnailUrl, message) {
    container.innerHTML = `
        <div class="flex flex-col items-center justify-center h-full text-center p-6">
            ${thumbnailUrl ? `<img src="${thumbnailUrl}" alt="Model thumbnail" class="max-h-64 rounded-lg mb-4" />` : ''}
            <p class="font-mono text-sm text-muted">${message}</p>
        </div>
    `;
}

function createLighting(scene, preset) {
    const group = new THREE.Group();
    const ambient = new THREE.AmbientLight(0xffffff, 0.4);
    group.add(ambient);

    if (preset === 'studio') {
        const key = new THREE.DirectionalLight(0xffffff, 1.2);
        key.position.set(5, 10, 7);
        group.add(key);
        const fill = new THREE.DirectionalLight(0xE88A43, 0.6);
        fill.position.set(-5, 3, -5);
        group.add(fill);
        const rim = new THREE.PointLight(0xffffff, 0.5);
        rim.position.set(0, 5, -5);
        group.add(rim);
    } else if (preset === 'dramatic') {
        const spot = new THREE.SpotLight(0xffffff, 2);
        spot.position.set(3, 8, 5);
        spot.angle = Math.PI / 6;
        spot.penumbra = 0.5;
        group.add(spot);
        const rim = new THREE.PointLight(0xE88A43, 1.5);
        rim.position.set(-4, 2, -4);
        group.add(rim);
    } else if (preset === 'neutral') {
        const hemi = new THREE.HemisphereLight(0xffffff, 0x444444, 1);
        group.add(hemi);
    }

    scene.add(group);

    return {
        dispose() {
            scene.remove(group);
            group.traverse((o) => {
                if (o.isLight) o.dispose?.();
            });
        },
        replaceWith(newObj) {
            scene.remove(group);
            scene.add(newObj.group ?? newObj);
        },
    };
}