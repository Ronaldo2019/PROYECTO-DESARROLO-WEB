// Funcionalidad 1: Mostrar la fecha y hora en vivo
function actualizarReloj() {
    const ahora = new Date();
    // Formateo para que se vea ordenado y localizado
    const opciones = { year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit' };
    const fechaHoraString = ahora.toLocaleString('es-SV', opciones); 
    
    document.getElementById('reloj').textContent = fechaHoraString;
}

// Llamar la función cada 1000 milisegundos (1 segundo) para que el reloj avance
setInterval(actualizarReloj, 1000);
actualizarReloj(); // Llamada inicial para que no aparezca vacío al cargar

// Funcionalidad 2: Cambiar el color del fondo (Alternar Tema Oscuro)
const btnTema = document.getElementById('btnTema');

btnTema.addEventListener('click', function() {
    // La propiedad toggle quita la clase si existe, o la pone si no existe
    document.body.classList.toggle('dark-theme');
    
    // Cambiar el texto del botón dependiendo del tema
    if (document.body.classList.contains('dark-theme')) {
        btnTema.textContent = "Cambiar a Modo Claro";
    } else {
        btnTema.textContent = "Cambiar a Modo Oscuro";
    }
});

// Funcionalidad 3: Menú Responsivo (Hamburguesa)
const menuBtn = document.getElementById('mobile-menu');
const navMenu = document.getElementById('nav-menu');

menuBtn.addEventListener('click', () => {
    navMenu.classList.toggle('show'); // Abre/Cierra el menú
    menuBtn.classList.toggle('open'); // Anima el botón (opcional, ver CSS abajo)
});

// Variables del carrito
let carrito = [];
const listaCarrito = document.querySelector('#lista-carrito');
const contadorCarrito = document.querySelector('#contador-carrito');
const precioTotal = document.querySelector('#precio-total');
const btnCarrito = document.querySelector('#btnCarrito');
const carritoDropdown = document.querySelector('#carrito-dropdown');
const btnVaciar = document.querySelector('#btnVaciar');

// Event Listeners principales
document.addEventListener('DOMContentLoaded', () => {
    // 1. Cargar carrito desde localStorage si existe
    carrito = JSON.parse(localStorage.getItem('carritoStore')) || [];
    actualizarHTML();

    // 2. Escuchar clics en todos los botones "Agregar al carrito"
    const botonesAgregar = document.querySelectorAll('.btn-comprar');
    botonesAgregar.forEach(boton => {
        boton.addEventListener('click', agregarProducto);
    });

    // 3. Mostrar/Ocultar el carrito al darle clic al botón 🛒
    btnCarrito.addEventListener('click', () => {
        carritoDropdown.classList.toggle('carrito-oculto');
    });

    // 4. Vaciar el carrito
    btnVaciar.addEventListener('click', () => {
        carrito = [];
        actualizarHTML();
    });
});

// Función para leer los datos del producto
function agregarProducto(e) {
    const boton = e.target;
    // Obtener la tarjeta completa del producto
    const tarjetaProducto = boton.closest('.tarjeta-producto');

    // Crear un objeto con la información del producto
    const infoProducto = {
        imagen: tarjetaProducto.querySelector('.img-producto').src,
        titulo: tarjetaProducto.querySelector('h3').textContent,
        precio: parseFloat(tarjetaProducto.querySelector('.precio').textContent.replace('$', '')),
        cantidad: 1
    };

    // Revisar si el producto ya existe en el carrito
    const existe = carrito.some(producto => producto.titulo === infoProducto.titulo);
    if (existe) {
        // Actualizar la cantidad
        carrito = carrito.map(producto => {
            if (producto.titulo === infoProducto.titulo) {
                producto.cantidad++;
                return producto; // Retorna el producto actualizado
            } else {
                return producto; // Retorna los objetos que no son los duplicados
            }
        });
    } else {
        // Agregar el nuevo producto al array
        carrito.push(infoProducto);
    }

    actualizarHTML();
}




function guardarEnStorage() {
    localStorage.setItem('carritoStore', JSON.stringify(carrito));
}

document.addEventListener("DOMContentLoaded", function() {
    const track = document.getElementById("carruselTrack");
    const prevBtn = document.getElementById("prevBtn");
    const nextBtn = document.getElementById("nextBtn");

    if(track && prevBtn && nextBtn) {
        // Cuánto se va a desplazar el carrusel en cada clic (ajustable)
        const scrollAmount = 300; 

        nextBtn.addEventListener("click", () => {
            track.scrollLeft += scrollAmount;
        });

        prevBtn.addEventListener("click", () => {
            track.scrollLeft -= scrollAmount;
        });
    }
});

document.addEventListener("DOMContentLoaded", function () {
    // Buscamos todos los botones de comprar en la página
    const botonesComprar = document.querySelectorAll(".btn-comprar");

    botonesComprar.forEach(boton => {
        boton.addEventListener("click", function () {
            // Obtenemos el ID del producto guardado en el botón
            const idProducto = this.getAttribute("data-id");

            // Si por algún motivo el botón no tiene ID, no hacemos nada
            if (!idProducto) return;

            // Creamos los datos que enviaremos por POST
            const datos = new FormData();
            datos.append("id_producto", idProducto);

            // Enviamos la información a agregar_carrito.php mediante Fetch API (AJAX)
            fetch("agregar_carrito.php", {
                method: "POST",
                body: datos
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === "success") {
                    // Animación visual temporal para avisar al usuario
                    const textoOriginal = this.innerText;
                    this.innerText = "¡Agregado! ✓";
                    this.style.backgroundColor = "#28a745"; // Cambia temporalmente a verde

                    setTimeout(() => {
                        this.innerText = textoOriginal;
                        this.style.backgroundColor = ""; // Restaura el color original del CSS
                    }, 1500);

                    console.log("Artículos totales en el carrito:", data.total_carrito);
                    // Aquí más adelante podrás actualizar un contador visual en tu menú flotante
                } else {
                    alert("Hubo un problema al agregar el producto.");
                }
            })
            .catch(error => {
                console.error("Error en la petición:", error);
            });
        });
    });
});