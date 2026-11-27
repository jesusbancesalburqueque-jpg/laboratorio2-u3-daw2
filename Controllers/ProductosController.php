<?php

class ProductosController extends Controller
{
    public function index(): void
    {
        $categorias = (new CategoriaModel())->all();

        $this->views->render($this, 'index', [
            'title' => 'Catálogo de productos',
            'categorias' => $categorias,
        ]);
    }

    public function apiGetFiltros(): void
    {
        $categoriaId = filter_input(INPUT_GET, 'categoria_id', FILTER_VALIDATE_INT) ?: 0;
        $this->responderJson($this->model->filtrosPorCategoria($categoriaId));
    }

    public function listar(): void
    {
        $categoriaId = filter_input(INPUT_GET, 'categoria_id', FILTER_VALIDATE_INT) ?: 0;

        $texto = $_GET['q'] ?? '';
        $texto = is_string($texto) ? trim($texto) : '';

        $filtros = $_GET['filtros'] ?? [];
        $filtros = is_array($filtros) ? $filtros : [];

        $this->responderJson(
            $this->model->buscar($categoriaId, $texto, $filtros)
        );
    }

    private function responderJson(array $datos): void
    {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($datos, JSON_UNESCAPED_UNICODE);
        exit;
    }
}
