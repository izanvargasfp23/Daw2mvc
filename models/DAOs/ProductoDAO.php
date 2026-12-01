<?php
include_once("config/dataBase.php");
include_once("models/ProductoBase.php");
include_once("models/Producto.php");

class ProductoDAO
{
    // solo saco los que estan activos y cuya categoria tambien este activa
    public static function getAll()
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("SELECT p.* FROM productos p INNER JOIN categorias c ON p.categoria_id = c.id WHERE p.activo = 1 AND c.activa = 1");
        $stmt->execute();
        $result = $stmt->get_result();

        $productos = [];
        while ($producto = $result->fetch_object("Producto")) {
            $productos[] = $producto;
        }

        $stmt->close();
        $con->close();

        return $productos;
    }

    // lo mismo pero filtrando por categoria
    public static function getByCategoria($categoria_id)
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("SELECT p.* FROM productos p INNER JOIN categorias c ON p.categoria_id = c.id WHERE p.categoria_id = ? AND p.activo = 1 AND c.activa = 1");
        $stmt->bind_param("i", $categoria_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $productos = [];
        while ($producto = $result->fetch_object("Producto")) {
            $productos[] = $producto;
        }

        $stmt->close();
        $con->close();

        return $productos;
    }

    // Recoger producto por id (solo si tanto el plato como su categoria estan activos)
    public static function getById($id)
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("SELECT p.* FROM productos p INNER JOIN categorias c ON p.categoria_id = c.id WHERE p.id = ? AND p.activo = 1 AND c.activa = 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        $producto = $result->fetch_object("Producto");

        $stmt->close();
        $con->close();

        return $producto ?: null;
    }

    // Guardar producto nuevo
    public static function store($producto)
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("INSERT INTO productos (nombre, descripcion, precio, imagen, categoria_id, activo) VALUES (?, ?, ?, ?, ?, ?)");

        $nombre = $producto->getNombre();
        $descripcion = $producto->getDescripcion();
        $precio = $producto->getPrecio();
        $imagen = $producto->getImagen();
        $categoria_id = $producto->getCategoriaId();
        $activo = $producto->getActivo();

        $stmt->bind_param("ssdsii", $nombre, $descripcion, $precio, $imagen, $categoria_id, $activo);
        $stmt->execute();

        $stmt->close();
        $con->close();
    }

    // Borrar producto por id
    public static function destroy($id)
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("DELETE FROM productos WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $stmt->close();
        $con->close();
    }
}