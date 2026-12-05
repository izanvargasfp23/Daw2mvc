<?php
include_once("config/dataBase.php");

class AdminDAO
{
    // busco el admin por correo
    public static function buscarAdminPorEmail($email)
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("SELECT id, nombre, email, password, rol FROM usuarios WHERE email = ? AND rol = 'admin'");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        $con->close();
        return $user;
    }

    // saco todos los platos con el nombre de su categoria y ordenados
    public static function getProductos($orden = 'id_asc')
    {
        $con = DataBase::connect();

        $orderBy = "p.id ASC";
        if ($orden == 'id_desc') $orderBy = "p.id DESC";
        if ($orden == 'nombre_asc') $orderBy = "p.nombre ASC";
        if ($orden == 'nombre_desc') $orderBy = "p.nombre DESC";
        if ($orden == 'precio_asc') $orderBy = "p.precio ASC";
        if ($orden == 'precio_desc') $orderBy = "p.precio DESC";
        if ($orden == 'categoria_asc') $orderBy = "c.nombre ASC";

        $sql = "SELECT p.*, c.nombre AS categoria_nombre 
                FROM productos p 
                INNER JOIN categorias c ON p.categoria_id = c.id 
                ORDER BY " . $orderBy;
        $res = $con->query($sql);
        $lista = [];
        while ($fila = $res->fetch_assoc()) {
            $lista[] = $fila;
        }
        $con->close();
        return $lista;
    }

    // guardar producto nuevo
    public static function crearProducto($catId, $nombre, $desc, $precio, $imagen, $activo)
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("INSERT INTO productos (categoria_id, nombre, descripcion, precio, imagen, activo) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issdsi", $catId, $nombre, $desc, $precio, $imagen, $activo);
        $stmt->execute();
        $stmt->close();
        $con->close();
    }

    // editar producto
    public static function editarProducto($id, $catId, $nombre, $desc, $precio, $imagen, $activo)
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("UPDATE productos SET categoria_id = ?, nombre = ?, descripcion = ?, precio = ?, imagen = ?, activo = ? WHERE id = ?");
        $stmt->bind_param("issdsii", $catId, $nombre, $desc, $precio, $imagen, $activo, $id);
        $stmt->execute();
        $stmt->close();
        $con->close();
    }

    // borrar producto
    public static function borrarProducto($id)
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("DELETE FROM productos WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
        $con->close();
    }

    // sacar categorias
    public static function getCategorias()
    {
        $con = DataBase::connect();
        $res = $con->query("SELECT * FROM categorias ORDER BY id ASC");
        $lista = [];
        while ($fila = $res->fetch_assoc()) {
            $lista[] = $fila;
        }
        $con->close();
        return $lista;
    }

    public static function crearCategoria($nombre, $descripcion, $activa)
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("INSERT INTO categorias (nombre, descripcion, activa) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $nombre, $descripcion, $activa);
        $stmt->execute();
        $stmt->close();
        $con->close();
    }

    public static function editarCategoria($id, $nombre, $descripcion, $activa)
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("UPDATE categorias SET nombre = ?, descripcion = ?, activa = ? WHERE id = ?");
        $stmt->bind_param("ssii", $nombre, $descripcion, $activa, $id);
        $stmt->execute();
        $stmt->close();
        $con->close();
    }

    // sacar ingredientes
    public static function getIngredientes()
    {
        $con = DataBase::connect();
        $res = $con->query("SELECT * FROM ingredientes ORDER BY id ASC");
        $lista = [];
        while ($fila = $res->fetch_assoc()) {
            $lista[] = $fila;
        }
        $con->close();
        return $lista;
    }

    public static function crearIngrediente($nombre, $precioExtra, $activo)
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("INSERT INTO ingredientes (nombre, precio_extra, activo) VALUES (?, ?, ?)");
        $stmt->bind_param("sdi", $nombre, $precioExtra, $activo);
        $stmt->execute();
        $stmt->close();
        $con->close();
    }

    public static function editarIngrediente($id, $nombre, $precioExtra, $activo)
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("UPDATE ingredientes SET nombre = ?, precio_extra = ?, activo = ? WHERE id = ?");
        $stmt->bind_param("sdii", $nombre, $precioExtra, $activo, $id);
        $stmt->execute();
        $stmt->close();
        $con->close();
    }

    // ingredientes que tiene un plato
    public static function getIngredientesDeProducto($productoId)
    {
        $con = DataBase::connect();
        $sql = "SELECT pi.producto_id, pi.ingrediente_id, pi.cantidad, i.nombre, i.precio_extra, i.activo 
                FROM producto_ingrediente pi 
                INNER JOIN ingredientes i ON pi.ingrediente_id = i.id 
                WHERE pi.producto_id = ?";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("i", $productoId);
        $stmt->execute();
        $res = $stmt->get_result();
        $lista = [];
        while ($fila = $res->fetch_assoc()) {
            $lista[] = $fila;
        }
        $stmt->close();
        $con->close();
        return $lista;
    }

    // asignar ingrediente al plato
    public static function guardarProductoIngrediente($productoId, $ingredienteId, $cantidad)
    {
        $con = DataBase::connect();

        $del = $con->prepare("DELETE FROM producto_ingrediente WHERE producto_id = ? AND ingrediente_id = ?");
        $del->bind_param("ii", $productoId, $ingredienteId);
        $del->execute();
        $del->close();

        $stmt = $con->prepare("INSERT INTO producto_ingrediente (producto_id, ingrediente_id, cantidad) VALUES (?, ?, ?)");
        $stmt->bind_param("iid", $productoId, $ingredienteId, $cantidad);
        $stmt->execute();
        $stmt->close();
        $con->close();
    }

    // quitar ingrediente del plato
    public static function quitarProductoIngrediente($productoId, $ingredienteId)
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("DELETE FROM producto_ingrediente WHERE producto_id = ? AND ingrediente_id = ?");
        $stmt->bind_param("ii", $productoId, $ingredienteId);
        $stmt->execute();
        $stmt->close();
        $con->close();
    }

    // sacar ofertas
    public static function getOfertas()
    {
        $con = DataBase::connect();
        $res = $con->query("SELECT * FROM ofertas ORDER BY id ASC");
        $lista = [];
        while ($fila = $res->fetch_assoc()) {
            $lista[] = $fila;
        }
        $con->close();
        return $lista;
    }

    // productos de una oferta
    public static function getProductosDeOferta($ofertaId)
    {
        $con = DataBase::connect();
        $sql = "SELECT p.id, p.nombre, p.precio 
                FROM oferta_producto op 
                INNER JOIN productos p ON op.producto_id = p.id 
                WHERE op.oferta_id = ?";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("i", $ofertaId);
        $stmt->execute();
        $res = $stmt->get_result();
        $lista = [];
        while ($fila = $res->fetch_assoc()) {
            $lista[] = $fila;
        }
        $stmt->close();
        $con->close();
        return $lista;
    }

    // crear oferta
    public static function crearOferta($nombre, $descripcion, $tipo, $valor, $codigo, $puntosCoste, $fechaFin, $activa)
    {
        $con = DataBase::connect();

        if ($codigo == "") $codigo = null;
        if ($fechaFin == "") $fechaFin = null;

        $stmt = $con->prepare("INSERT INTO ofertas (nombre, descripcion, tipo, valor, codigo, puntos_coste, fecha_inicio, fecha_fin, activa) VALUES (?, ?, ?, ?, ?, ?, NOW(), ?, ?)");
        $stmt->bind_param("sssdsisi", $nombre, $descripcion, $tipo, $valor, $codigo, $puntosCoste, $fechaFin, $activa);
        $stmt->execute();
        $stmt->close();
        $con->close();
    }

    // editar oferta
    public static function editarOferta($id, $nombre, $descripcion, $tipo, $valor, $codigo, $puntosCoste, $fechaFin, $activa)
    {
        $con = DataBase::connect();

        if ($codigo == "") $codigo = null;
        if ($fechaFin == "") $fechaFin = null;

        $stmt = $con->prepare("UPDATE ofertas SET nombre = ?, descripcion = ?, tipo = ?, valor = ?, codigo = ?, puntos_coste = ?, fecha_fin = ?, activa = ? WHERE id = ?");
        $stmt->bind_param("sssdsisii", $nombre, $descripcion, $tipo, $valor, $codigo, $puntosCoste, $fechaFin, $activa, $id);
        $stmt->execute();
        $stmt->close();
        $con->close();
    }

    // pedidos con el nombre del cliente y ordenados
    public static function getPedidos($orden = 'fecha_desc')
    {
        $con = DataBase::connect();

        $orderBy = "p.fecha_pedido DESC";
        if ($orden == 'fecha_asc') $orderBy = "p.fecha_pedido ASC";
        if ($orden == 'id_asc') $orderBy = "p.id ASC";
        if ($orden == 'id_desc') $orderBy = "p.id DESC";
        if ($orden == 'total_desc') $orderBy = "p.total DESC";
        if ($orden == 'total_asc') $orderBy = "p.total ASC";
        if ($orden == 'estado_asc') $orderBy = "p.estado ASC";
        if ($orden == 'cliente_asc') $orderBy = "u.nombre ASC";

        $sql = "SELECT p.*, u.nombre AS usuario_nombre 
                FROM pedidos p 
                INNER JOIN usuarios u ON p.usuario_id = u.id 
                ORDER BY " . $orderBy;
        $res = $con->query($sql);
        $lista = [];
        while ($fila = $res->fetch_assoc()) {
            $lista[] = $fila;
        }
        $con->close();
        return $lista;
    }

    // cambiar estado y precio final del pedido
    public static function actualizarPedido($pedidoId, $estado, $total)
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("UPDATE pedidos SET estado = ?, total = ? WHERE id = ?");
        $stmt->bind_param("sdi", $estado, $total, $pedidoId);
        $stmt->execute();
        $stmt->close();
        $con->close();
    }

    // sacar lineas (productos) de un pedido
    public static function getLineasPedido($pedidoId)
    {
        $con = DataBase::connect();
        $sql = "SELECT pd.*, p.nombre AS producto_nombre 
                FROM pedido_detalle pd 
                LEFT JOIN productos p ON pd.producto_id = p.id 
                WHERE pd.pedido_id = ?";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("i", $pedidoId);
        $stmt->execute();
        $res = $stmt->get_result();
        $lista = [];
        while ($fila = $res->fetch_assoc()) {
            $lista[] = $fila;
        }
        $stmt->close();
        $con->close();
        return $lista;
    }

    // añadir producto a un pedido y sumar su importe al total
    public static function agregarProductoAPedido($pedidoId, $productoId, $cantidad)
    {
        $con = DataBase::connect();

        // busco el precio actual del plato
        $stmtP = $con->prepare("SELECT precio FROM productos WHERE id = ?");
        $stmtP->bind_param("i", $productoId);
        $stmtP->execute();
        $prod = $stmtP->get_result()->fetch_assoc();
        $stmtP->close();

        if ($prod) {
            $precioUnit = $prod['precio'];
            $subtotal = $precioUnit * $cantidad;

            $stmt = $con->prepare("INSERT INTO pedido_detalle (pedido_id, producto_id, cantidad, precio_unitario, subtotal) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("iiidd", $pedidoId, $productoId, $cantidad, $precioUnit, $subtotal);
            $stmt->execute();
            $stmt->close();

            // actualizo el total del pedido
            $up = $con->prepare("UPDATE pedidos SET total = total + ? WHERE id = ?");
            $up->bind_param("di", $subtotal, $pedidoId);
            $up->execute();
            $up->close();
        }

        $con->close();
    }

    // quitar una linea de producto de un pedido y restar su importe al total
    public static function quitarLineaDePedido($detalleId, $pedidoId)
    {
        $con = DataBase::connect();

        // miro cuanto valia esa linea para restarlo
        $stmt = $con->prepare("SELECT subtotal FROM pedido_detalle WHERE id = ?");
        $stmt->bind_param("i", $detalleId);
        $stmt->execute();
        $linea = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($linea) {
            $del = $con->prepare("DELETE FROM pedido_detalle WHERE id = ?");
            $del->bind_param("i", $detalleId);
            $del->execute();
            $del->close();

            // resto el subtotal y si baja de 0 lo dejo en 0
            $up = $con->prepare("UPDATE pedidos SET total = total - ? WHERE id = ?");
            $up->bind_param("di", $linea['subtotal'], $pedidoId);
            $up->execute();
            $up->close();

            $fix = $con->prepare("UPDATE pedidos SET total = 0 WHERE id = ? AND total < 0");
            $fix->bind_param("i", $pedidoId);
            $fix->execute();
            $fix->close();
        }

        $con->close();
    }

    // sacar usuarios
    public static function getUsuarios()
    {
        $con = DataBase::connect();
        $res = $con->query("SELECT * FROM usuarios ORDER BY id ASC");
        $lista = [];
        while ($fila = $res->fetch_assoc()) {
            $lista[] = $fila;
        }
        $con->close();
        return $lista;
    }

    // editar datos del usuario
    public static function editarUsuario($id, $nombre, $email, $telefono, $direccion, $cp, $ciudad, $puntos, $rol)
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("UPDATE usuarios SET nombre = ?, email = ?, telefono = ?, direccion = ?, cp = ?, ciudad = ?, puntos = ?, rol = ? WHERE id = ?");
        $stmt->bind_param("ssssssisi", $nombre, $email, $telefono, $direccion, $cp, $ciudad, $puntos, $rol, $id);
        $stmt->execute();
        $stmt->close();
        $con->close();
    }

    // pedidos de un usuario concreto
    public static function getPedidosDeUsuario($usuarioId)
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("SELECT id, estado, fecha_pedido, total FROM pedidos WHERE usuario_id = ? ORDER BY fecha_pedido DESC");
        $stmt->bind_param("i", $usuarioId);
        $stmt->execute();
        $res = $stmt->get_result();
        $lista = [];
        while ($fila = $res->fetch_assoc()) {
            $lista[] = $fila;
        }
        $stmt->close();
        $con->close();
        return $lista;
    }
}