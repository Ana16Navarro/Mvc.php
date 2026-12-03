<?php
require_once "modelos/Venta.php";
require_once "modelos/Producto.php";

class VentaControlador{
    public $modelo;

    public function __CONSTRUCT(){
        $this->modelo = new Venta();
    }

    public function MostrarTodo(){
        $ventas = $this->modelo->TraerTodo();
        require "vistas/plantilla/encabezado.php";
        require "vistas/ventas/listadoVentas.php";
        require "vistas/plantilla/pie.php";
    }

    public function Formulario(){
        $productos = new Producto();
        $productos = $productos->TraerProductosVenta(); 
        require "vistas/plantilla/encabezado.php";
        require "vistas/ventas/formulario.php";
        require "vistas/plantilla/pie.php";
    }

    public function RegistrarVenta(){
        header('Content-Type: applicaction/json');

        $data = json_decode(file_get_contents('php://input'), true);
        $productos = $data['productos'] ?? [];
        if($_SERVER['REQUEST_METHOD' ] !=='POST'){
            http_respose_code(400);
            echo json_encode(['ok'=>false,'mensaje'=>'Peticion invalida']);
            exit;
        }
        try{
            $id = (new Venta())->Registrar($productos);
            echo json_encode(['ok'=> true, 'idVenta'=>$id]);
        } catch(\Throwable $e){
            error_log($e->getMessage());
            http_response_code(500);
            echo json_ecode(['ok'=>false,'mensaje'=>'Error al registrar venta']); 
        }
    }
}