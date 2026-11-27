<h1>Catálogo de productos</h1>

<label for="categoria">Categoría</label>
<select id="categoria">
    <option value="">Todas las categorías</option>
    <?php foreach ($categorias as $categoria): ?>
        <option value="<?= (int) $categoria['id'] ?>">
            <?= htmlspecialchars($categoria['nombre'], ENT_QUOTES, 'UTF-8') ?>
        </option>
    <?php endforeach; ?>
</select>

<div id="filtros"></div>

<label for="buscar">Buscar producto</label>
<input id="buscar" type="search" autocomplete="off">

<div class="tabla-scroll">
    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th>Categoría</th>
                <th>Atributos</th>
            </tr>
        </thead>
        <tbody id="resultados"></tbody>
    </table>
</div>

<script>
    const baseUrl = <?= json_encode(BASE_URL, JSON_UNESCAPED_SLASHES) ?>;
    const categoria = document.getElementById('categoria');
    const filtros = document.getElementById('filtros');
    const buscar = document.getElementById('buscar');
    const resultados = document.getElementById('resultados');

    async function buscarProductos() {
        const parametros = new URLSearchParams();

        if (categoria.value) {
            parametros.set('categoria_id', categoria.value);
        }
        if (buscar.value.trim()) {
            parametros.set('q', buscar.value.trim());
        }

        filtros.querySelectorAll('select').forEach(select => {
            if (select.value) {
                parametros.set(`filtros[${select.dataset.id}]`, select.value);
            }
        });

        const respuesta = await fetch(`${baseUrl}/productos/listar?${parametros}`);
        const productos = await respuesta.json();

        resultados.replaceChildren();

        for (const producto of productos) {
            const fila = document.createElement('tr');

            for (const valor of [
                    producto.nombre,
                    producto.categoria,
                    producto.atributos
                ]) {
                const celda = document.createElement('td');
                celda.textContent = valor;
                fila.append(celda);
            }

            resultados.append(fila);
        }
    }

    async function cargarFiltros() {
        filtros.replaceChildren();

        if (categoria.value) {
            const respuesta = await fetch(
                `${baseUrl}/productos/apiGetFiltros?categoria_id=${encodeURIComponent(categoria.value)}`
            );
            const datos = await respuesta.json();

            for (const filtro of datos) {
                const etiqueta = document.createElement('label');
                etiqueta.textContent = filtro.nombre;

                const select = document.createElement('select');
                select.dataset.id = filtro.id;
                select.add(new Option('Todos', ''));

                for (const valor of filtro.valores) {
                    select.add(new Option(valor, valor));
                }

                select.addEventListener('change', buscarProductos);
                const grupo = document.createElement('div');
                grupo.className = 'filtro';
                select.id = `filtro-${filtro.id}`;
                etiqueta.htmlFor = select.id;
                grupo.append(etiqueta, select);
                filtros.append(grupo);
            }
        }

        await buscarProductos();
    }

    categoria.addEventListener('change', cargarFiltros);

    let temporizador;
    buscar.addEventListener('input', () => {
        clearTimeout(temporizador);
        temporizador = setTimeout(buscarProductos, 400);
    });

    buscarProductos();
</script>
