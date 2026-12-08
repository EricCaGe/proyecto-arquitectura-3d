/* ==========================================================================
   ARQUITECTURA · js/proyectos.js
   - Modal "Nuevo proyecto" (usa el <dialog> nativo)
   - Filtros Todos / 3D / 2D y búsqueda por nombre (en el navegador)
   ========================================================================== */

/* ---------- MODAL ---------- */
const modal = document.getElementById("modal-nuevo");

if (modal) {
  const abrir = () => {
    modal.showModal();
    document.getElementById("nombre_proyecto")?.focus();
  };

  document.querySelectorAll("[data-abrir-modal]").forEach((b) => b.addEventListener("click", abrir));
  document.querySelectorAll("[data-cerrar-modal]").forEach((b) => b.addEventListener("click", () => modal.close()));

  // Clic en el fondo oscuro (fuera del contenido) cierra el modal
  modal.addEventListener("click", (e) => {
    if (e.target === modal) modal.close();
  });

  // Si PHP encontró un error al guardar, reabrir el modal para mostrarlo
  if (modal.dataset.abrir === "1") abrir();
}


/* ---------- FILTROS Y BÚSQUEDA ---------- */
const tarjetas = [...document.querySelectorAll(".proyecto")];
const botonesFiltro = document.querySelectorAll(".filtro");
const buscador = document.getElementById("buscador");
const sinResultados = document.getElementById("sin-resultados");

let filtroActual = "todos";

function aplicarFiltros() {
  const texto = buscador.value.trim().toLowerCase();
  let visibles = 0;

  tarjetas.forEach((tarjeta) => {
    const coincideTipo = filtroActual === "todos" || tarjeta.dataset.tipo === filtroActual;
    const coincideTexto = tarjeta.dataset.nombre.includes(texto);
    const mostrar = coincideTipo && coincideTexto;

    tarjeta.hidden = !mostrar;
    if (mostrar) visibles++;
  });

  if (sinResultados) sinResultados.hidden = visibles > 0;
}

botonesFiltro.forEach((boton) => {
  boton.addEventListener("click", () => {
    filtroActual = boton.dataset.filtro;
    botonesFiltro.forEach((b) => b.setAttribute("aria-pressed", String(b === boton)));
    aplicarFiltros();
  });
});

buscador?.addEventListener("input", aplicarFiltros);


/* ---------- Limpiar "?creado=1" de la URL tras mostrar el aviso ---------- */
if (new URLSearchParams(location.search).has("creado")) {
  history.replaceState(null, "", location.pathname);
}
