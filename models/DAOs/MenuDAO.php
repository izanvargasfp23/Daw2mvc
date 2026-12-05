<?php
include_once("config/dataBase.php");

class MenuDAO
{
    // saca los menus activos y mete sus 4 platos dentro de cada menu
    public static function getAllWithPlatos()
    {
        $con = DataBase::connect();
        $sql = "SELECT m.id, m.nombre, m.descripcion, m.precio, m.imagen, mp.tipo_plato, p.nombre AS plato_nombre, p.activo AS plato_activo
                FROM menus m
                LEFT JOIN menu_producto mp ON m.id = mp.menu_id
                LEFT JOIN productos p ON mp.producto_id = p.id
                WHERE m.activo = 1
                ORDER BY m.id ASC";

        $res = $con->query($sql);
        $menus = [];

        while ($fila = $res->fetch_assoc()) {
            $id = $fila['id'];

            // si el menu aun no esta en el array lo creo con los platos vacios
            if (!isset($menus[$id])) {
                $menus[$id] = [
                    'id' => $fila['id'],
                    'nombre' => $fila['nombre'],
                    'descripcion' => $fila['descripcion'],
                    'precio' => $fila['precio'],
                    'imagen' => $fila['imagen'],
                    'platos' => [
                        'PRIMERO' => '-',
                        'SEGUNDO' => '-',
                        'POSTRE' => '-',
                        'BEBIDA' => '-'
                    ]
                ];
            }

            // si tiene plato asignado y esta activo en la carta lo guardo en su sitio
            if ($fila['tipo_plato'] != null && $fila['plato_activo'] == 1) {
                $menus[$id]['platos'][$fila['tipo_plato']] = $fila['plato_nombre'];
            }
        }

        $con->close();
        return $menus;
    }
}