<?php
include_once("models/DAOs/AdminDAO.php");

class adminController
{
    public function index()
    {
        $view = 'views/admin.php';
        include_once 'views/main.php';
    }

    // aqui llegan todas las llamadas fetch del js
    public function api()
    {
        header('Content-Type: application/json');

        $metodo = $_SERVER['REQUEST_METHOD'];
        $recurso = "";
        if (isset($_GET['recurso'])) {
            $recurso = $_GET['recurso'];
        }

        $datos = json_decode(file_get_contents('php://input'), true);

        // login del panel
        if ($recurso == 'login') {
            $admin = AdminDAO::buscarAdminPorEmail(trim($datos['email']));

            if ($admin && password_verify($datos['password'], $admin['password'])) {
                $_SESSION['usuario_id'] = $admin['id'];
                $_SESSION['usuario_nombre'] = $admin['nombre'];
                $_SESSION['usuario_email'] = $admin['email'];
                $_SESSION['usuario_rol'] = $admin['rol'];

                echo json_encode(['admin' => $admin]);
            } else {
                http_response_code(401);
                echo json_encode(['error' => 'Correo o contraseña incorrectos']);
            }
            exit();
        }

        // compruebo que sea admin
        $rolHeader = "";
        if (isset($_SERVER['HTTP_ROL'])) {
            $rolHeader = $_SERVER['HTTP_ROL'];
        }
        $rolSesion = "";
        if (isset($_SESSION['usuario_rol'])) {
            $rolSesion = $_SESSION['usuario_rol'];
        }

        if ($rolHeader != 'admin' && $rolSesion != 'admin') {
            http_response_code(403);
            echo json_encode(['error' => 'No eres admin']);
            exit();
        }

        // productos
        if ($recurso == 'productos') {
            if ($metodo == 'GET') {
                $orden = 'id_asc';
                if (isset($_GET['orden'])) {
                    $orden = $_GET['orden'];
                }
                $productos = AdminDAO::getProductos($orden);
                $categorias = AdminDAO::getCategorias();
                echo json_encode(['productos' => $productos, 'categorias' => $categorias]);
            }
            if ($metodo == 'POST') {
                AdminDAO::crearProducto($datos['categoria_id'], $datos['nombre'], $datos['descripcion'], $datos['precio'], $datos['imagen'], $datos['activo']);
                echo json_encode(['ok' => true]);
            }
            if ($metodo == 'PUT') {
                AdminDAO::editarProducto($datos['id'], $datos['categoria_id'], $datos['nombre'], $datos['descripcion'], $datos['precio'], $datos['imagen'], $datos['activo']);
                echo json_encode(['ok' => true]);
            }
            if ($metodo == 'DELETE') {
                AdminDAO::borrarProducto($datos['id']);
                echo json_encode(['ok' => true]);
            }
            exit();
        }

        // categorias
        if ($recurso == 'categorias') {
            if ($metodo == 'GET') {
                $categorias = AdminDAO::getCategorias();
                echo json_encode(['categorias' => $categorias]);
            }
            if ($metodo == 'POST') {
                AdminDAO::crearCategoria($datos['nombre'], $datos['descripcion'], $datos['activa']);
                echo json_encode(['ok' => true]);
            }
            if ($metodo == 'PUT') {
                AdminDAO::editarCategoria($datos['id'], $datos['nombre'], $datos['descripcion'], $datos['activa']);
                echo json_encode(['ok' => true]);
            }
            exit();
        }

        // ingredientes
        if ($recurso == 'ingredientes') {
            if ($metodo == 'GET') {
                $ingredientes = AdminDAO::getIngredientes();
                echo json_encode(['ingredientes' => $ingredientes]);
            }
            if ($metodo == 'POST') {
                AdminDAO::crearIngrediente($datos['nombre'], $datos['precio_extra'], $datos['activo']);
                echo json_encode(['ok' => true]);
            }
            if ($metodo == 'PUT') {
                AdminDAO::editarIngrediente($datos['id'], $datos['nombre'], $datos['precio_extra'], $datos['activo']);
                echo json_encode(['ok' => true]);
            }
            exit();
        }

        // ingredientes de un plato
        if ($recurso == 'producto_ingredientes') {
            if ($metodo == 'GET') {
                $asignados = AdminDAO::getIngredientesDeProducto($_GET['producto_id']);
                echo json_encode(['asignados' => $asignados]);
            }
            if ($metodo == 'POST') {
                AdminDAO::guardarProductoIngrediente($datos['producto_id'], $datos['ingrediente_id'], $datos['cantidad']);
                echo json_encode(['ok' => true]);
            }
            if ($metodo == 'DELETE') {
                AdminDAO::quitarProductoIngrediente($datos['producto_id'], $datos['ingrediente_id']);
                echo json_encode(['ok' => true]);
            }
            exit();
        }

        // ofertas
        if ($recurso == 'ofertas') {
            if ($metodo == 'GET') {
                if (isset($_GET['oferta_id'])) {
                    $productos = AdminDAO::getProductosDeOferta($_GET['oferta_id']);
                    echo json_encode(['productos' => $productos]);
                } else {
                    $ofertas = AdminDAO::getOfertas();
                    echo json_encode(['ofertas' => $ofertas]);
                }
            }
            if ($metodo == 'POST') {
                AdminDAO::crearOferta($datos['nombre'], $datos['descripcion'], $datos['tipo'], $datos['valor'], $datos['codigo'], $datos['puntos_coste'], $datos['fecha_fin'], $datos['activa']);
                echo json_encode(['ok' => true]);
            }
            if ($metodo == 'PUT') {
                AdminDAO::editarOferta($datos['id'], $datos['nombre'], $datos['descripcion'], $datos['tipo'], $datos['valor'], $datos['codigo'], $datos['puntos_coste'], $datos['fecha_fin'], $datos['activa']);
                echo json_encode(['ok' => true]);
            }
            exit();
        }

        // pedidos
        if ($recurso == 'pedidos') {
            if ($metodo == 'GET') {
                if (isset($_GET['pedido_id'])) {
                    $lineas = AdminDAO::getLineasPedido($_GET['pedido_id']);
                    echo json_encode(['lineas' => $lineas]);
                } else {
                    $orden = 'fecha_desc';
                    if (isset($_GET['orden'])) {
                        $orden = $_GET['orden'];
                    }
                    $pedidos = AdminDAO::getPedidos($orden);
                    echo json_encode(['pedidos' => $pedidos]);
                }
            }
            if ($metodo == 'POST') {
                AdminDAO::agregarProductoAPedido($datos['pedido_id'], $datos['producto_id'], $datos['cantidad']);
                echo json_encode(['ok' => true]);
            }
            if ($metodo == 'PUT') {
                AdminDAO::actualizarPedido($datos['id'], $datos['estado'], $datos['total']);
                echo json_encode(['ok' => true]);
            }
            if ($metodo == 'DELETE') {
                AdminDAO::quitarLineaDePedido($datos['detalle_id'], $datos['pedido_id']);
                echo json_encode(['ok' => true]);
            }
            exit();
        }

        // usuarios
        if ($recurso == 'usuarios') {
            if ($metodo == 'GET') {
                if (isset($_GET['usuario_id'])) {
                    $pedidos = AdminDAO::getPedidosDeUsuario($_GET['usuario_id']);
                    echo json_encode(['pedidos' => $pedidos]);
                } else {
                    $usuarios = AdminDAO::getUsuarios();
                    echo json_encode(['usuarios' => $usuarios]);
                }
            }
            if ($metodo == 'PUT') {
                AdminDAO::editarUsuario($datos['id'], $datos['nombre'], $datos['email'], $datos['telefono'], $datos['direccion'], $datos['cp'], $datos['ciudad'], $datos['puntos'], $datos['rol']);
                echo json_encode(['ok' => true]);
            }
            exit();
        }

        http_response_code(404);
        echo json_encode(['error' => 'No existe esa ruta']);
        exit();
    }
}