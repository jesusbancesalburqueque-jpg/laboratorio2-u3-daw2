<?php

class ProductosModel extends Model
{
    protected $table = 'productos';

    public function filtrosPorCategoria(int $categoriaId): array
    {
        if ($categoriaId <= 0) {
            return [];
        }

        $filas = $this
            ->select('atributos.id AS id, atributos.nombre AS nombre, valores_productos.valor')
            ->join('valores_productos', 'valores_productos.producto_id', 'productos.id')
            ->join('atributos', 'atributos.id', 'valores_productos.atributo_id')
            ->where('productos.id_categoria', '=', $categoriaId)
            ->get();

        $filtros = [];
        foreach ($filas as $fila) {
            $id = (int) $fila['id'];

            if (!isset($filtros[$id])) {
                $filtros[$id] = [
                    'id' => $id,
                    'nombre' => $fila['nombre'],
                    'valores' => []
                ];
            }

            if (!in_array($fila['valor'], $filtros[$id]['valores'], true)) {
                $filtros[$id]['valores'][] = $fila['valor'];
            }
        }

        return array_values($filtros);
    }

    public function buscar(int $categoriaId, string $texto, array $filtros): array
    {
        $consulta = $this
            ->select('productos.id, productos.nombre, categorias.nombre AS categoria')
            ->join('categorias', 'categorias.id', 'productos.id_categoria');

        if ($categoriaId > 0) {
            $consulta->where('productos.id_categoria', '=', $categoriaId);
        }

        if ($texto !== '') {
            $consulta->where('productos.nombre', 'LIKE', '%' . $texto . '%');
        }

        foreach ($filtros as $atributoId => $valor) {
            if (!ctype_digit((string) $atributoId) || !is_string($valor) || trim($valor) === '') {
                continue;
            }

            $alias = 'f' . (int) $atributoId;
            $consulta
                ->join('valores_productos ' . $alias, $alias . '.producto_id', 'productos.id')
                ->where($alias . '.atributo_id', '=', (int) $atributoId)
                ->where($alias . '.valor', '=', trim($valor));
        }

        $productos = $consulta->get();
        if (!$productos) {
            return [];
        }

        $ids = array_map('intval', array_column($productos, 'id'));

        $detalles = (new ValorProductoModel())
            ->select('valores_productos.producto_id, atributos.nombre AS atributo, valores_productos.valor')
            ->join('atributos', 'atributos.id', 'valores_productos.atributo_id')
            ->whereIn('valores_productos.producto_id', $ids)
            ->get();

        $porProducto = [];
        foreach ($detalles as $detalle) {
            $porProducto[(int) $detalle['producto_id']][] =
                $detalle['atributo'] . ': ' . $detalle['valor'];
        }

        foreach ($productos as &$producto) {
            $producto['atributos'] =
                implode(', ', $porProducto[(int) $producto['id']] ?? []);
        }
        unset($producto);

        return $productos;
    }
}