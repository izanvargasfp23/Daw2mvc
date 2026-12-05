<?php

abstract class ProductoBase
{
    // Categorias de la carta
    const TYPE_ENTRANTES = 1;
    const TYPE_PRIMEROS  = 2;
    const TYPE_SEGUNDOS  = 3;
    const TYPE_POSTRES   = 4;

    // Columnas de la tabla productos
    protected $id;
    protected $categoria_id;
    protected $nombre;
    protected $descripcion;
    protected $precio;
    protected $imagen;
    public $activo;

    // fetch_object rellena las propiedades antes de entrar aqui, asi que solo asigno si vienen parametros
    public function __construct($nombre = null, $descripcion = null, $precio = null, $imagen = null, $categoria_id = null)
    {
        if ($nombre != null) {
            $this->nombre = $nombre;
        }
        if ($descripcion != null) {
            $this->descripcion = $descripcion;
        }
        if ($precio != null) {
            $this->precio = $precio;
        }
        if ($imagen != null) {
            $this->imagen = $imagen;
        }
        if ($categoria_id != null) {
            $this->categoria_id = $categoria_id;
        }
    }

    // Getters y Setters
    public function getId() {
        return $this->id;
    }
    public function setId($id) {
        $this->id = $id;
    }

    public function getCategoriaId() {
        return $this->categoria_id;
    }
    public function setCategoriaId($categoria_id) {
        $this->categoria_id = $categoria_id;
    }

    public function getNombre() {
        return $this->nombre;
    }
    public function setNombre($nombre) {
        $this->nombre = $nombre;
    }

    public function getDescripcion() {
        return $this->descripcion;
    }
    public function setDescripcion($descripcion) {
        $this->descripcion = $descripcion;
    }

    public function getPrecio() {
        return $this->precio;
    }
    public function setPrecio($precio) {
        $this->precio = $precio;
    }

    public function getImagen() {
        return $this->imagen;
    }
    public function setImagen($imagen) {
        $this->imagen = $imagen;
    }

    public function getActivo() {
        return $this->activo;
    }
    public function setActivo($activo) {
        $this->activo = $activo;
    }
}