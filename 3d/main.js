import * as THREE from "three";

const contenedor = document.getElementById("lienzo-editor");

if (!contenedor) {
  throw new Error('No se encontró el contenedor "#lienzo-editor".');
}

const escena = new THREE.Scene();
escena.background = new THREE.Color(0x080c12);

const camara = new THREE.PerspectiveCamera(50, 1, 0.1, 100);
camara.position.set(4, 3, 5);
camara.lookAt(0, 0, 0);

const renderizador = new THREE.WebGLRenderer({ antialias: true });
renderizador.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
contenedor.appendChild(renderizador.domElement);

function ajustarTamano() {
  const ancho = contenedor.clientWidth;
  const alto = contenedor.clientHeight;

  if (ancho === 0 || alto === 0) {
    return;
  }

  camara.aspect = ancho / alto;
  camara.updateProjectionMatrix();
  renderizador.setSize(ancho, alto);
}

ajustarTamano();
new ResizeObserver(ajustarTamano).observe(contenedor);

escena.add(new THREE.AmbientLight(0xffffff, 1.4));

const luzDireccional = new THREE.DirectionalLight(0xffffff, 2.2);
luzDireccional.position.set(4, 6, 5);
escena.add(luzDireccional);

const cubo = new THREE.Mesh(
  new THREE.BoxGeometry(1.5, 1.5, 1.5),
  new THREE.MeshStandardMaterial({ color: 0x4afdc6, roughness: 0.35 })
);
escena.add(cubo);

renderizador.setAnimationLoop(() => {
  cubo.rotation.x += 0.004;
  cubo.rotation.y += 0.006;
  renderizador.render(escena, camara);
});

window.addEventListener("resize", ajustarTamano);
