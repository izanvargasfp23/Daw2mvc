<?php
    $sesionId = '';
    if (isset($_SESSION['usuario_id'])) {
        $sesionId = $_SESSION['usuario_id'];
    }

    $sesionNombre = '';
    if (isset($_SESSION['usuario_nombre'])) {
        $sesionNombre = $_SESSION['usuario_nombre'];
    }

    $sesionRol = '';
    if (isset($_SESSION['usuario_rol'])) {
        $sesionRol = $_SESSION['usuario_rol'];
    }
?>

<div class="container my-4 text-white">

    <!-- guardo los datos de la sesion en inputs ocultos -->
    <input type="hidden" id="sesionId" value="<?php echo $sesionId; ?>">
    <input type="hidden" id="sesionNombre" value="<?php echo $sesionNombre; ?>">
    <input type="hidden" id="sesionRol" value="<?php echo $sesionRol; ?>">

    <div class="mb-3 pb-2 border-bottom border-secondary">
        <h2 class="m-0">Panel Admin</h2>
    </div>

    <!-- texto para avisos -->
    <p id="mensaje" class="text-warning fw-bold"></p>

    <!-- login (solo sale si no tienes sesion de admin iniciada en la web) -->
    <section id="vistaLogin" class="bg-dark border border-secondary rounded p-4 mx-auto" style="max-width: 400px;">
        <h3 class="h5 mb-3">Login Admin</h3>
        <form id="formLogin">
            <div class="mb-2">
                <label class="form-label small text-light mb-1">Correo electrónico</label>
                <input type="email" id="emailLogin" class="form-control bg-dark text-white border-secondary" placeholder="admin@valorant.com" required>
            </div>
            <div class="mb-3">
                <label class="form-label small text-light mb-1">Contraseña</label>
                <input type="password" id="passLogin" class="form-control bg-dark text-white border-secondary" placeholder="••••••" required>
            </div>
            <button type="submit" class="btn btn-danger w-100">Entrar</button>
        </form>
    </section>

    <!-- panel una vez logueado -->
    <section id="vistaPanel" hidden>

        <!-- botones para cambiar de pestaña -->
        <div class="mb-4 d-flex flex-wrap gap-2">
            <button type="button" class="btn btn-danger btn-vista" data-vista="secProductos">Productos</button>
            <button type="button" class="btn btn-secondary btn-vista" data-vista="secCategorias">Categorías</button>
            <button type="button" class="btn btn-secondary btn-vista" data-vista="secIngredientes">Ingredientes</button>
            <button type="button" class="btn btn-secondary btn-vista" data-vista="secProdIng">Producto-ingredientes</button>
            <button type="button" class="btn btn-secondary btn-vista" data-vista="secOfertas">Ofertas</button>
            <button type="button" class="btn btn-secondary btn-vista" data-vista="secPedidos">Pedidos</button>
            <button type="button" class="btn btn-secondary btn-vista" data-vista="secUsuarios">Usuarios</button>
        </div>

        <!-- vista productos -->
        <div id="secProductos" class="bloque-vista">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="h4 m-0">Productos</h3>
                <div class="d-flex gap-2 align-items-center">
                    <select id="ordenProductos" class="form-select form-select-sm bg-dark text-white border-secondary" style="width: auto;">
                        <option value="id_asc">Orden: ID (1 - 9)</option>
                        <option value="id_desc">Orden: ID (9 - 1)</option>
                        <option value="nombre_asc">Orden: Nombre (A - Z)</option>
                        <option value="nombre_desc">Orden: Nombre (Z - A)</option>
                        <option value="precio_asc">Orden: Precio (Menor a Mayor)</option>
                        <option value="precio_desc">Orden: Precio (Mayor a Menor)</option>
                        <option value="categoria_asc">Orden: Categoría</option>
                    </select>
                    <button type="button" id="btnNuevoProducto" class="btn btn-success btn-sm">+ Nuevo producto</button>
                </div>
            </div>

            <!-- formulario crear / editar producto -->
            <form id="formProducto" class="row g-2 mb-3 bg-dark border border-secondary rounded p-3">
                <input type="hidden" id="prodId">

                <div class="col-md-3">
                    <label class="form-label small text-light mb-1">Nombre del plato</label>
                    <input type="text" id="prodNombre" class="form-control form-control-sm bg-dark text-white border-secondary" placeholder="Ej: Dardo Revelador" required>
                </div>

                <div class="col-md-2">
                    <label class="form-label small text-light mb-1">Categoría</label>
                    <select id="prodCat" class="form-select form-select-sm bg-dark text-white border-secondary" required></select>
                </div>

                <div class="col-md-2">
                    <label class="form-label small text-light mb-1">Precio (€)</label>
                    <input type="number" step="0.01" id="prodPrecio" class="form-control form-control-sm bg-dark text-white border-secondary" placeholder="Ej: 9.50" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label small text-light mb-1">Archivo imagen</label>
                    <input type="text" id="prodImagen" class="form-control form-control-sm bg-dark text-white border-secondary" placeholder="Ej: dardo_revelador.webp">
                </div>

                <div class="col-md-2">
                    <label class="form-label small text-light mb-1">Visibilidad</label>
                    <select id="prodActivo" class="form-select form-select-sm bg-dark text-white border-secondary">
                        <option value="1">Activo (visible)</option>
                        <option value="0">Oculto (web)</option>
                    </select>
                </div>

                <div class="col-md-10">
                    <label class="form-label small text-light mb-1">Descripción</label>
                    <input type="text" id="prodDesc" class="form-control form-control-sm bg-dark text-white border-secondary" placeholder="Descripción del plato...">
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-danger btn-sm w-100">Guardar</button>
                </div>
            </form>

            <!-- filtros de productos -->
            <div class="row g-2 mb-3 bg-dark border border-secondary rounded p-3">
                <div class="col-md-2">
                    <label class="form-label small text-light mb-1">Buscar por ID</label>
                    <input type="number" id="filtroProdId" class="form-control form-control-sm bg-dark text-white border-secondary" placeholder="Ej: 4">
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-light mb-1">Buscar por nombre</label>
                    <input type="text" id="filtroProdNombre" class="form-control form-control-sm bg-dark text-white border-secondary" placeholder="Ej: Dardo">
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-light mb-1">Filtrar categoría</label>
                    <select id="filtroProdCat" class="form-select form-select-sm bg-dark text-white border-secondary">
                        <option value="todas">Todas</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-light mb-1">Precio máximo (€)</label>
                    <input type="number" step="0.01" id="filtroProdPrecioMax" class="form-control form-control-sm bg-dark text-white border-secondary" placeholder="Ej: 12.00">
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-light mb-1">Estado</label>
                    <select id="filtroActivoProd" class="form-select form-select-sm bg-dark text-white border-secondary">
                        <option value="todos">Todos</option>
                        <option value="1">Solo Activos</option>
                        <option value="0">Solo Ocultos</option>
                    </select>
                </div>
            </div>

            <table class="table table-dark table-striped table-bordered align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Precio</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="tablaProductos"></tbody>
            </table>
        </div>

        <!-- vista categorias -->
        <div id="secCategorias" class="bloque-vista" hidden>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="h4 m-0">Categorías</h3>
                <button type="button" id="btnNuevaCategoria" class="btn btn-success btn-sm">+ Nueva categoría</button>
            </div>

            <form id="formCategoria" class="row g-2 mb-4 bg-dark border border-secondary rounded p-3">
                <input type="hidden" id="catId">

                <div class="col-md-3">
                    <label class="form-label small text-light mb-1">Nombre categoría</label>
                    <input type="text" id="catNombre" class="form-control form-control-sm bg-dark text-white border-secondary" placeholder="Ej: ENTRANTES" required>
                </div>

                <div class="col-md-5">
                    <label class="form-label small text-light mb-1">Descripción</label>
                    <input type="text" id="catDesc" class="form-control form-control-sm bg-dark text-white border-secondary" placeholder="Descripción opcional">
                </div>

                <div class="col-md-2">
                    <label class="form-label small text-light mb-1">Estado</label>
                    <select id="catActiva" class="form-select form-select-sm bg-dark text-white border-secondary">
                        <option value="1">Activa</option>
                        <option value="0">Oculta</option>
                    </select>
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-danger btn-sm w-100">Guardar</button>
                </div>
            </form>

            <table class="table table-dark table-striped table-bordered align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="tablaCategorias"></tbody>
            </table>
        </div>

        <!-- vista ingredientes -->
        <div id="secIngredientes" class="bloque-vista" hidden>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="h4 m-0">Ingredientes</h3>
                <button type="button" id="btnNuevoIngrediente" class="btn btn-success btn-sm">+ Nuevo ingrediente</button>
            </div>

            <form id="formIngrediente" class="row g-2 mb-4 bg-dark border border-secondary rounded p-3">
                <input type="hidden" id="ingId">

                <div class="col-md-5">
                    <label class="form-label small text-light mb-1">Nombre ingrediente</label>
                    <input type="text" id="ingNombre" class="form-control form-control-sm bg-dark text-white border-secondary" placeholder="Ej: Trufa Negra" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label small text-light mb-1">Precio extra (€)</label>
                    <input type="number" step="0.01" id="ingPrecio" class="form-control form-control-sm bg-dark text-white border-secondary" placeholder="Ej: 1.50" required>
                </div>

                <div class="col-md-2">
                    <label class="form-label small text-light mb-1">Estado</label>
                    <select id="ingActivo" class="form-select form-select-sm bg-dark text-white border-secondary">
                        <option value="1">Activo</option>
                        <option value="0">Oculto</option>
                    </select>
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-danger btn-sm w-100">Guardar</button>
                </div>
            </form>

            <div class="mb-3">
                <label class="mb-1 small"> Buscar Ingrediente por nombre</label>  
                <input type="text" id="buscadorIngredientes" class="form-control form-control-sm bg-dark text-white border-secondary">
            </div>

            <table class="table table-dark table-striped table-bordered align-middle">
                <thead>
                    <tr>
                        <th>Estado</th>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Precio extra</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="tablaIngredientes"></tbody>
            </table>
        </div>

        <!-- vista producto-ingredientes -->
        <div id="secProdIng" class="bloque-vista" hidden>
            <h3 class="h4 mb-3">Producto - Ingredientes</h3>

            <div class="row g-2 mb-4 bg-dark border border-secondary rounded p-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label small text-light mb-1">Selecciona un plato</label>
                    <select id="selectPlatoIng" class="form-select form-select-sm bg-dark text-white border-secondary"></select>
                </div>

                <div class="col-md-4">
                    <label class="form-label small text-light mb-1">Ingrediente a añadir</label>
                    <select id="selectIngredienteAsignar" class="form-select form-select-sm bg-dark text-white border-secondary"></select>
                </div>

                <div class="col-md-1">
                    <label class="form-label small text-light mb-1">Cant.</label>
                    <input type="number" step="0.5" min="1" max="5" id="cantidadIngAsignar" value="1" class="form-control form-control-sm bg-dark text-white border-secondary">
                </div>

                <div class="col-md-2">
                    <button type="button" id="btnAsignarIngrediente" class="btn btn-success btn-sm w-100">+ Asignar</button>
                </div>
            </div>

            <table class="table table-dark table-striped table-bordered align-middle">
                <thead>
                    <tr>
                        <th>ID Ing.</th>
                        <th>Ingrediente</th>
                        <th>Precio extra</th>
                        <th>Cantidad base</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="tablaProdIng"></tbody>
            </table>
        </div>

        <!-- vista ofertas -->
        <div id="secOfertas" class="bloque-vista" hidden>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="h4 m-0">Ofertas</h3>
                <button type="button" id="btnNuevaOferta" class="btn btn-success btn-sm">+ Nueva oferta</button>
            </div>

            <form id="formOferta" class="row g-2 mb-4 bg-dark border border-secondary rounded p-3">
                <input type="hidden" id="ofId">

                <div class="col-md-3">
                    <label class="form-label small text-light mb-1">Nombre oferta</label>
                    <input type="text" id="ofNombre" class="form-control form-control-sm bg-dark text-white border-secondary" placeholder="Ej: DESCUENTO RECLUTA" required>
                </div>

                <div class="col-md-2">
                    <label class="form-label small text-light mb-1">Tipo</label>
                    <select id="ofTipo" class="form-select form-select-sm bg-dark text-white border-secondary">
                        <option value="descuento">descuento (%)</option>
                        <option value="2x1">2x1</option>
                        <option value="combo">combo</option>
                        <option value="codigo">codigo</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label small text-light mb-1">Valor (% o €)</label>
                    <input type="number" step="0.01" id="ofValor" class="form-control form-control-sm bg-dark text-white border-secondary" placeholder="Ej: 10.00" required>
                </div>

                <div class="col-md-2">
                    <label class="form-label small text-light mb-1">Código promo</label>
                    <input type="text" id="ofCodigo" class="form-control form-control-sm bg-dark text-white border-secondary" placeholder="Ej: SPIKE10">
                </div>

                <div class="col-md-2">
                    <label class="form-label small text-light mb-1">Coste puntos (VP)</label>
                    <input type="number" id="ofPuntos" class="form-control form-control-sm bg-dark text-white border-secondary" value="10000" required>
                </div>

                <div class="col-md-1">
                    <label class="form-label small text-light mb-1">Estado</label>
                    <select id="ofActiva" class="form-select form-select-sm bg-dark text-white border-secondary">
                        <option value="1">Activa</option>
                        <option value="0">Oculta</option>
                    </select>
                </div>

                <div class="col-md-7">
                    <label class="form-label small text-light mb-1">Descripción</label>
                    <input type="text" id="ofDesc" class="form-control form-control-sm bg-dark text-white border-secondary" placeholder="Detalle de la oferta...">
                </div>

                <div class="col-md-3">
                    <label class="form-label small text-light mb-1">Fecha fin (opcional)</label>
                    <input type="datetime-local" id="ofFechaFin" class="form-control form-control-sm bg-dark text-white border-secondary">
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-danger btn-sm w-100">Guardar</button>
                </div>
            </form>

            <table class="table table-dark table-striped table-bordered align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Código</th>
                        <th>Valor</th>
                        <th>Puntos VP</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="tablaOfertas"></tbody>
            </table>

            <!-- caja con el detalle de la oferta -->
            <div id="cajaDetalleOferta" class="mt-4 bg-dark border border-warning rounded p-3" hidden>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h4 id="tituloDetalleOferta" class="h6 m-0 text-warning">Detalle de la oferta</h4>
                    <button type="button" id="btnCerrarDetalleOferta" class="btn btn-outline-light btn-sm">Cerrar</button>
                </div>
                <div id="contenidoDetalleOferta" class="small"></div>
            </div>
        </div>

        <!-- vista pedidos -->
        <div id="secPedidos" class="bloque-vista" hidden>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="h4 m-0">Pedidos</h3>
                <select id="ordenPedidos" class="form-select form-select-sm bg-dark text-white border-secondary" style="width: auto;">
                    <option value="fecha_desc">Orden: Más recientes</option>
                    <option value="fecha_asc">Orden: Más antiguos</option>
                    <option value="id_asc">Orden: ID (1 - 9)</option>
                    <option value="id_desc">Orden: ID (9 - 1)</option>
                    <option value="total_desc">Orden: Total (Mayor a Menor)</option>
                    <option value="total_asc">Orden: Total (Menor a Mayor)</option>
                    <option value="estado_asc">Orden: Estado</option>
                    <option value="cliente_asc">Orden: Cliente (A - Z)</option>
                </select>
            </div>

            <!-- filtros de pedidos -->
            <div class="row g-2 mb-3 bg-dark border border-secondary rounded p-3">
                <div class="col-md-2">
                    <label class="form-label small text-light mb-1">Buscar por ID</label>
                    <input type="number" id="filtroPedId" class="form-control form-control-sm bg-dark text-white border-secondary" placeholder="Ej: 1">
                </div>
                <div class="col-md-4">
                    <label class="form-label small text-light mb-1">Buscar por cliente</label>
                    <input type="text" id="filtroPedCliente" class="form-control form-control-sm bg-dark text-white border-secondary" placeholder="Nombre del cliente...">
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-light mb-1">Estado del pedido</label>
                    <select id="filtroPedEstado" class="form-select form-select-sm bg-dark text-white border-secondary">
                        <option value="todos">Todos</option>
                        <option value="pendiente">pendiente</option>
                        <option value="confirmado">confirmado</option>
                        <option value="preparando">preparando</option>
                        <option value="enviado">enviado</option>
                        <option value="entregado">entregado</option>
                        <option value="cancelado">cancelado</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-light mb-1">Total mínimo (€)</label>
                    <input type="number" step="0.01" id="filtroPedTotalMin" class="form-control form-control-sm bg-dark text-white border-secondary" placeholder="Ej: 15.00">
                </div>
            </div>

            <table class="table table-dark table-striped table-bordered align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Cliente</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <th>Total</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="tablaPedidos"></tbody>
            </table>

            <!-- caja para editar el pedido: estado, precio final y productos del pedido -->
            <div id="cajaEditarPedido" class="mt-4 bg-dark border border-warning rounded p-3" hidden>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 id="tituloEditarPedido" class="h6 m-0 text-warning">Editar Pedido</h4>
                    <button type="button" id="btnCerrarEditarPedido" class="btn btn-outline-light btn-sm">Cerrar</button>
                </div>

                <!-- cambiar estado y precio final -->
                <form id="formPedido" class="row g-2 align-items-end mb-4 pb-3 border-bottom border-secondary">
                    <input type="hidden" id="pedId">

                    <div class="col-md-5">
                        <label class="form-label small text-light mb-1">Estado del pedido</label>
                        <select id="pedEstado" class="form-select form-select-sm bg-dark text-white border-secondary">
                            <option value="pendiente">pendiente</option>
                            <option value="confirmado">confirmado</option>
                            <option value="preparando">preparando</option>
                            <option value="enviado">enviado</option>
                            <option value="entregado">entregado</option>
                            <option value="cancelado">cancelado</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small text-light mb-1">Precio final (€)</label>
                        <input type="number" step="0.01" id="pedTotal" class="form-control form-control-sm bg-dark text-white border-secondary" required>
                    </div>

                    <div class="col-md-3">
                        <button type="submit" class="btn btn-danger btn-sm w-100">Guardar estado y precio</button>
                    </div>
                </form>

                <!-- añadir producto al pedido -->
                <div class="row g-2 align-items-end mb-3">
                    <div class="col-md-7">
                        <label class="form-label small text-light mb-1">Añadir plato al pedido</label>
                        <select id="selectPlatoPedido" class="form-select form-select-sm bg-dark text-white border-secondary"></select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small text-light mb-1">Cantidad</label>
                        <input type="number" min="1" id="cantidadPlatoPedido" value="1" class="form-control form-control-sm bg-dark text-white border-secondary">
                    </div>
                    <div class="col-md-3">
                        <button type="button" id="btnAgregarPlatoPedido" class="btn btn-success btn-sm w-100">+ Añadir plato</button>
                    </div>
                </div>

                <!-- tabla con los platos que lleva ese pedido -->
                <table class="table table-dark table-sm table-bordered mb-0">
                    <thead>
                        <tr>
                            <th>Plato</th>
                            <th>Cantidad</th>
                            <th>Precio unit.</th>
                            <th>Subtotal</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody id="tablaLineasPedido"></tbody>
                </table>
            </div>
        </div>

        <!-- vista usuarios -->
        <div id="secUsuarios" class="bloque-vista" hidden>
            <h3 class="h4 mb-3">Usuarios</h3>

            <table class="table table-dark table-striped table-bordered align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Rol</th>
                        <th>Puntos</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="tablaUsuarios"></tbody>
            </table>

            <!-- caja con todos los datos del usuario -->
            <div id="cajaDetalleUsuario" class="mt-4 bg-dark border border-info rounded p-3" hidden>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 id="tituloDetalleUsuario" class="h6 m-0 text-info">Detalle del usuario</h4>
                    <button type="button" id="btnCerrarDetalleUsuario" class="btn btn-outline-light btn-sm">Cerrar</button>
                </div>

                <form id="formUsuarioDetalle" class="row g-2">
                    <input type="hidden" id="usuId">

                    <div class="col-md-3">
                        <label class="form-label small text-light mb-1">Nombre</label>
                        <input type="text" id="usuNombre" class="form-control form-control-sm bg-dark text-white border-secondary" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label small text-light mb-1">Email</label>
                        <input type="email" id="usuEmail" class="form-control form-control-sm bg-dark text-white border-secondary" required>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label small text-light mb-1">Teléfono</label>
                        <input type="text" id="usuTelefono" class="form-control form-control-sm bg-dark text-white border-secondary">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label small text-light mb-1">Puntos VP</label>
                        <input type="number" id="usuPuntos" class="form-control form-control-sm bg-dark text-white border-secondary" required>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label small text-light mb-1">Rol</label>
                        <select id="usuRol" class="form-select form-select-sm bg-dark text-white border-secondary">
                            <option value="cliente">cliente</option>
                            <option value="admin">admin</option>
                        </select>
                    </div>

                    <div class="col-md-5">
                        <label class="form-label small text-light mb-1">Dirección</label>
                        <input type="text" id="usuDireccion" class="form-control form-control-sm bg-dark text-white border-secondary">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label small text-light mb-1">Código Postal</label>
                        <input type="text" id="usuCp" class="form-control form-control-sm bg-dark text-white border-secondary">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label small text-light mb-1">Ciudad</label>
                        <input type="text" id="usuCiudad" class="form-control form-control-sm bg-dark text-white border-secondary">
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-info btn-sm w-100">Guardar datos</button>
                    </div>
                </form>

                <p id="usuInfoExtra" class="small text-secondary mt-2 mb-0"></p>
            </div>

            <!-- historial del usuario que pulses -->
            <div id="cajaPedidosUsuario" class="mt-4 bg-dark border border-secondary rounded p-3" hidden>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h4 id="tituloPedidosUsuario" class="h6 m-0 text-warning">Pedidos del usuario</h4>
                    <button type="button" id="btnCerrarPedidosUsuario" class="btn btn-outline-light btn-sm">Cerrar</button>
                </div>
                <table class="table table-dark table-sm table-bordered mb-0">
                    <thead>
                        <tr>
                            <th>ID Pedido</th>
                            <th>Fecha</th>
                            <th>Estado</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody id="tablaPedidosUsuario"></tbody>
                </table>
            </div>
        </div>

    </section>

</div>

<script src="admin/js/Admin.js"></script>