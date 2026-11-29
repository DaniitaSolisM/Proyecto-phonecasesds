<?php
declare(strict_types=1);

require_once __DIR__ . '/../modelos/Producto.php';

// Todo texto que viene de los datos se escapa antes de imprimirse en HTML.
function escapar(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

function mostrarTarjetaProducto(Producto $producto, int $nivelTitulo = 2): void
{
    $titulo = 'h' . $nivelTitulo;
    $nombre = escapar($producto->obtenerNombre());
    $categoria = escapar($producto->obtenerCategoria()->obtenerNombre());
    ?>
    <article>
        <img src="https://placehold.co/200X150" alt="Detalle de foto">
        <div class="tarjeta-producto-info">
            <<?= $titulo ?>><?= $nombre ?></<?= $titulo ?>>
            <p class="etiqueta-categoria">Categoría: <?= $categoria ?></p>
            <p class="tarjeta-producto-precio">Precio: <?= $producto->obtenerPrecioFormatear() ?></p>
            <?php mostrarDisponibilidad($producto); ?>
            <a class="enlace-detalle" href="funda-detalle.php?id=<?= $producto->obtenerId() ?>">Ver detalle</a>
        </div>
    </article>
    <?php
}

function mostrarDisponibilidad(Producto $producto): void
{
    if ($producto->estaDisponible()) {
        echo '<p class="disponibilidad disponible">Disponible: ' . $producto->obtenerStock() . ' piezas</p>';
        return;
    }

    echo '<p class="disponibilidad agotado">Agotado</p>';
}

// Si la base no responde, el visitante ve un aviso general y el navegador recibe un 503.
function marcarServicioNoDisponible(): void
{
    http_response_code(503);
}

function mostrarAvisoServicio(): void
{
    echo '<p class="aviso-servicio" role="alert">El catálogo no está disponible por el momento. Intenta de nuevo en unos minutos.</p>';
}