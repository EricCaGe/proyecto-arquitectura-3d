const botonesHerramienta = document.querySelectorAll(".btn-herramienta");
const botonCapas = document.querySelector('[data-herramienta="capas"]');
const panelCapas = document.getElementById("panel-capas");
const botonCerrarCapas = document.querySelector("[data-cerrar-capas]");
const contenidoPropiedades = document.getElementById("contenido-propiedades");

const formulariosPropiedades = {
  terreno: `
    <form class="formulario-propiedades" aria-label="Propiedades del terreno">
      <div class="campo-propiedad">
        <label for="terreno-largo">Largo (m)</label>
        <input id="terreno-largo" name="largo" type="number" min="0" step="0.01" required>
      </div>
      <div class="campo-propiedad">
        <label for="terreno-ancho">Ancho (m)</label>
        <input id="terreno-ancho" name="ancho" type="number" min="0" step="0.01" required>
      </div>
      <div class="campo-propiedad">
        <label for="terreno-tipo-suelo">Tipo de suelo</label>
        <select id="terreno-tipo-suelo" name="tipo_suelo" required>
          <option value="" selected disabled>Selecciona un tipo</option>
          <option value="natural">Natural</option>
          <option value="compactado">Compactado</option>
          <option value="rocoso">Rocoso</option>
        </select>
      </div>
      <button class="btn-calcular" type="button">Calcular</button>
    </form>
  `,
  cimentacion: `
    <form class="formulario-propiedades" aria-label="Propiedades de la cimentación">
      <div class="campo-propiedad">
        <label for="cimentacion-tipo-zapata">Tipo de zapata</label>
        <select id="cimentacion-tipo-zapata" name="tipo_zapata" required>
          <option value="" selected disabled>Selecciona un tipo</option>
          <option value="aislada">Aislada</option>
          <option value="corrida">Corrida</option>
          <option value="combinada">Combinada</option>
        </select>
      </div>
      <div class="campo-propiedad">
        <label for="cimentacion-largo">Largo (m)</label>
        <input id="cimentacion-largo" name="largo" type="number" min="0" step="0.01" required>
      </div>
      <div class="campo-propiedad">
        <label for="cimentacion-ancho">Ancho (m)</label>
        <input id="cimentacion-ancho" name="ancho" type="number" min="0" step="0.01" required>
      </div>
      <div class="campo-propiedad">
        <label for="cimentacion-peralte">Peralte (m)</label>
        <input id="cimentacion-peralte" name="peralte" type="number" min="0" step="0.01" required>
      </div>
      <button class="btn-calcular" type="button">Calcular</button>
    </form>
  `,
};

function mostrarCapas(mostrar) {
  panelCapas.classList.toggle("visible", mostrar);
  botonCapas.setAttribute("aria-expanded", String(mostrar));
  botonCapas.classList.toggle("activa", mostrar);
}

botonesHerramienta.forEach((boton) => {
  boton.addEventListener("click", () => {
    if (boton === botonCapas) {
      const mostrar = !panelCapas.classList.contains("visible");
      botonesHerramienta.forEach((elemento) => elemento.classList.remove("activa"));
      mostrarCapas(mostrar);
      contenidoPropiedades.replaceChildren();
      return;
    }

    mostrarCapas(false);
    botonesHerramienta.forEach((elemento) => elemento.classList.remove("activa"));
    boton.classList.add("activa");
    contenidoPropiedades.innerHTML = formulariosPropiedades[boton.dataset.herramienta] ?? "";
  });
});

botonCerrarCapas.addEventListener("click", () => {
  mostrarCapas(false);
  contenidoPropiedades.replaceChildren();
});
