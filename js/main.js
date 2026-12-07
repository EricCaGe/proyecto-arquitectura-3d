import * as THREE from "three";

/* ==========================================================================
   CONTENEDOR Y MEDIDAS
   ========================================================================== */
const contenedor = document.getElementById("lienzo-3d");

const medidas = () => ({
  ancho: contenedor.clientWidth || window.innerWidth,
  alto: contenedor.clientHeight || window.innerHeight,
});

const reducirMovimiento = window.matchMedia("(prefers-reduced-motion: reduce)").matches;


/* ==========================================================================
   AMBIENTES: colores de NOCHE y de DÍA (aquí se cambia toda la paleta 3D)
   ========================================================================== */
const C = (hex) => new THREE.Color(hex);

const AMBIENTE = {
  //                      noche            día
  cieloAlto:   [C(0x060a12), C(0x8fb8de)],  // parte alta del cielo
  horizonte:   [C(0x25304f), C(0xe9f0f6)],  // cielo en el horizonte (y color de la niebla)
  cesped:      [C(0x14281c), C(0x3b6e47)],  // verde oscuro / verde día
  luzSol:      [C(0x8fb0ff), C(0xfff0d4)],  // luna azulada / sol cálido
  luzAmbiente: [C(0x9fb4ff), C(0xffffff)],
};

const INTENSIDAD = {
  sol:      [0.9, 2.4],   // [noche, día]
  ambiente: [0.28, 0.7],  // baja de noche
  detalle:  [1.1, 0.35],  // brillo de los filos cian
  cristal:  [0.34, 0.2],  // opacidad de los ventanales
};

const POS_SOL = [new THREE.Vector3(-7, 10, 8), new THREE.Vector3(8, 14, 6)]; // [noche, día]

// Altura del horizonte en pantalla (0 = arriba, 1 = abajo). Depende de la cámara de abajo.
const HORIZONTE = 0.18;

const mezclar = (par, t) => par[0].clone().lerp(par[1], t);
const mezclarNum = (par, t) => par[0] + (par[1] - par[0]) * t;


/* ==========================================================================
   ESCENA, CÁMARA Y RENDERIZADOR
   ========================================================================== */
const escena = new THREE.Scene();
escena.fog = new THREE.Fog(0x000000, 30, 110);   // el color se ajusta según el ambiente

const { ancho, alto } = medidas();
const camara = new THREE.PerspectiveCamera(45, ancho / alto, 0.1, 600);
camara.position.set(16, 9, 16);   // vista elevada tipo dron
camara.lookAt(0, 3, 0);

const renderizador = new THREE.WebGLRenderer({ antialias: true });
renderizador.setPixelRatio(Math.min(window.devicePixelRatio, 2));
renderizador.setSize(ancho, alto);
renderizador.shadowMap.enabled = true;
renderizador.shadowMap.type = THREE.PCFSoftShadowMap;   // sombras suaves
contenedor.appendChild(renderizador.domElement);


/* ==========================================================================
   CIELO: degradado vertical dibujado en un canvas 2D y usado como fondo
   ========================================================================== */
const lienzoCielo = document.createElement("canvas");
lienzoCielo.width = 2;
lienzoCielo.height = 256;
const ctxCielo = lienzoCielo.getContext("2d");

const texturaCielo = new THREE.CanvasTexture(lienzoCielo);
texturaCielo.colorSpace = THREE.SRGBColorSpace;
escena.background = texturaCielo;

function dibujarCielo(alto, horizonte) {
  const g = ctxCielo.createLinearGradient(0, 0, 0, lienzoCielo.height);
  g.addColorStop(0, alto.getStyle());
  g.addColorStop(HORIZONTE, horizonte.getStyle());   // llega al horizonte...
  g.addColorStop(1, horizonte.getStyle());           // ...y se mantiene debajo
  ctxCielo.fillStyle = g;
  ctxCielo.fillRect(0, 0, lienzoCielo.width, lienzoCielo.height);
  texturaCielo.needsUpdate = true;
}


/* ==========================================================================
   LUCES
   ========================================================================== */
const luzAmbiente = new THREE.AmbientLight(0xffffff, 0.3);
escena.add(luzAmbiente);

const sol = new THREE.DirectionalLight(0xffffff, 1);
sol.castShadow = true;
sol.shadow.mapSize.set(2048, 2048);
sol.shadow.camera.left = -12;
sol.shadow.camera.right = 12;
sol.shadow.camera.top = 12;
sol.shadow.camera.bottom = -12;
sol.shadow.camera.near = 1;
sol.shadow.camera.far = 40;
sol.shadow.bias = -0.0005;
sol.shadow.normalBias = 0.02;
escena.add(sol);


/* ==========================================================================
   CÉSPED: plano grande con textura procedural (ruido) teñida por el color
   ========================================================================== */
function crearTexturaCesped() {
  const lado = 256;
  const lienzo = document.createElement("canvas");
  lienzo.width = lienzo.height = lado;
  const ctx = lienzo.getContext("2d");

  ctx.fillStyle = "#d8d8d8";
  ctx.fillRect(0, 0, lado, lado);
  for (let i = 0; i < 5000; i++) {           // "briznas" en tonos de gris
    const g = 150 + Math.random() * 105;
    ctx.fillStyle = `rgb(${g},${g},${g})`;
    ctx.fillRect(Math.random() * lado, Math.random() * lado, 1 + Math.random() * 2, 2 + Math.random() * 4);
  }

  const textura = new THREE.CanvasTexture(lienzo);
  textura.wrapS = textura.wrapT = THREE.RepeatWrapping;
  textura.repeat.set(100, 100);
  textura.colorSpace = THREE.SRGBColorSpace;
  textura.anisotropy = 8;
  return textura;
}

const materialCesped = new THREE.MeshStandardMaterial({
  map: crearTexturaCesped(),
  roughness: 1,
});
const suelo = new THREE.Mesh(new THREE.PlaneGeometry(400, 400), materialCesped);
suelo.rotation.x = -Math.PI / 2;
suelo.receiveShadow = true;
escena.add(suelo);


/* ==========================================================================
   MATERIALES DE LA CASA
   ========================================================================== */
const mat = {
  blanco:     new THREE.MeshStandardMaterial({ color: 0xf2f3f5, roughness: 0.85 }),
  concreto:   new THREE.MeshStandardMaterial({ color: 0xc9cdd3, roughness: 0.9 }),
  grisOscuro: new THREE.MeshStandardMaterial({ color: 0x3a3f4a, roughness: 0.7 }),
  cristal: new THREE.MeshStandardMaterial({
    color: 0x4afdc6,
    transparent: true,
    opacity: 0.34,
    roughness: 0.05,
    metalness: 0.3,
    side: THREE.DoubleSide,
    depthWrite: false,
  }),
  detalle: new THREE.MeshStandardMaterial({
    color: 0x4afdc6,
    emissive: 0x4afdc6,
    emissiveIntensity: 1.1,
    roughness: 0.4,
  }),
};

/* Crea una caja y la añade a un grupo */
function caja(grupo, material, [w, h, d], [x, y, z], sombra = true) {
  const malla = new THREE.Mesh(new THREE.BoxGeometry(w, h, d), material);
  malla.position.set(x, y, z);
  malla.castShadow = sombra;
  malla.receiveShadow = true;
  grupo.add(malla);
  return malla;
}


/* ==========================================================================
   LA CASA
   ========================================================================== */
const casa = new THREE.Group();     // este grupo es el que gira sobre el eje Y
const modelo = new THREE.Group();   // contenido descentrado para girar sobre su centro
modelo.position.x = -0.5;
casa.add(modelo);

// Losa de cimentación
caja(modelo, mat.concreto, [10, 0.3, 7], [0, 0.15, 0]);

// Núcleo macizo (escalera / servicios)
caja(modelo, mat.blanco, [2.4, 2.4, 3], [-2.4, 1.5, -0.5]);

// Ventanales de planta baja
caja(modelo, mat.cristal, [8.2, 2.4, 5.2], [0, 1.5, 0], false);

// Columnas perimetrales (3 x 2)
for (const x of [-4.2, 0, 4.2]) {
  for (const z of [-2.7, 2.7]) {
    caja(modelo, mat.grisOscuro, [0.22, 2.4, 0.22], [x, 1.5, z]);
  }
}

// Losa del primer piso + filo cian
caja(modelo, mat.concreto, [9, 0.3, 6], [0, 2.85, 0]);
caja(modelo, mat.detalle, [9, 0.05, 0.05], [0, 2.85, 3.03], false);

// Barandilla de cristal en la terraza
caja(modelo, mat.cristal, [0.05, 0.9, 6], [-4.45, 3.45, 0], false);
caja(modelo, mat.cristal, [3, 0.9, 0.05], [-3, 3.45, 2.95], false);

// Volumen superior (en voladizo hacia +X)
caja(modelo, mat.blanco, [6, 2.2, 4], [1.5, 4.1, 0]);

// Ventanal frontal y lateral del volumen superior
caja(modelo, mat.cristal, [5.2, 1.6, 0.06], [1.5, 4.1, 2.03], false);
caja(modelo, mat.cristal, [0.06, 1.6, 3.2], [4.53, 4.1, 0], false);

// Parteluces (marcos verticales)
for (const x of [-0.5, 0.8, 2.1, 3.4]) {
  caja(modelo, mat.grisOscuro, [0.06, 1.6, 0.08], [x, 4.1, 2.06]);
}

// Losa de cubierta con voladizo + filo cian
caja(modelo, mat.concreto, [7.6, 0.25, 5.2], [1.6, 5.325, 0]);
caja(modelo, mat.detalle, [7.6, 0.05, 0.05], [1.6, 5.2, 2.63], false);

escena.add(casa);


/* ==========================================================================
   CICLO DÍA / NOCHE
   t = 0 → noche · t = 1 → día. Se interpola para que la transición sea suave.
   ========================================================================== */
let t = 0;          // valor actual
let objetivo = 0;   // valor al que se dirige

function aplicarAmbiente(t) {
  const horizonte = mezclar(AMBIENTE.horizonte, t);

  dibujarCielo(mezclar(AMBIENTE.cieloAlto, t), horizonte);
  escena.fog.color.copy(horizonte);                 // el césped se funde con el horizonte
  materialCesped.color.copy(mezclar(AMBIENTE.cesped, t));

  sol.color.copy(mezclar(AMBIENTE.luzSol, t));
  sol.intensity = mezclarNum(INTENSIDAD.sol, t);
  sol.position.lerpVectors(POS_SOL[0], POS_SOL[1], t);

  luzAmbiente.color.copy(mezclar(AMBIENTE.luzAmbiente, t));
  luzAmbiente.intensity = mezclarNum(INTENSIDAD.ambiente, t);

  mat.detalle.emissiveIntensity = mezclarNum(INTENSIDAD.detalle, t);
  mat.cristal.opacity = mezclarNum(INTENSIDAD.cristal, t);
}

aplicarAmbiente(t);   // estado inicial: noche


/* ==========================================================================
   BOTÓN MODO DÍA / NOCHE
   ========================================================================== */
const boton = document.getElementById("btn-modo");
const iconoBoton = boton.querySelector("i");
const textoBoton = boton.querySelector("span");

boton.addEventListener("click", () => {
  const esDia = objetivo === 0;          // si estaba en noche, pasamos a día
  objetivo = esDia ? 1 : 0;

  document.body.classList.toggle("modo-dia", esDia);   // cambia el CSS de la página

  // El botón muestra la acción siguiente
  iconoBoton.className = esDia ? "fa-solid fa-moon" : "fa-solid fa-sun";
  textoBoton.textContent = esDia ? "Modo noche" : "Modo día";
  boton.setAttribute("aria-label", esDia ? "Cambiar a modo noche" : "Cambiar a modo día");
});


/* ==========================================================================
   ANIMACIÓN
   ========================================================================== */
renderizador.setAnimationLoop(() => {
  if (!reducirMovimiento) casa.rotation.y += 0.003;   // giro lento sobre Y

  if (t !== objetivo) {                               // transición suave día/noche
    t = reducirMovimiento ? objetivo : t + (objetivo - t) * 0.06;
    if (Math.abs(objetivo - t) < 0.002) t = objetivo;
    aplicarAmbiente(t);
  }

  renderizador.render(escena, camara);
});


/* ==========================================================================
   RESPONSIVE
   ========================================================================== */
window.addEventListener("resize", () => {
  const { ancho, alto } = medidas();
  camara.aspect = ancho / alto;
  camara.updateProjectionMatrix();
  renderizador.setSize(ancho, alto);
});