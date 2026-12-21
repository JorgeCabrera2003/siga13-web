/**
 * Helper reutilizable para DataTables.net v2 + Bootstrap 5 + jQuery.
 * Soporta skeleton inicial, paginación, filtrado instantáneo y mutaciones incrementales
 * (agregar/actualizar/quitar filas sin recargar toda la tabla).
 */
export function showTableSkeleton(tableSelector, colCount = 5, rowCount = 4) {
    const $table = $(tableSelector);
    if (!$table.length) return;

    if ($.fn.DataTable.isDataTable($table)) {
        $table.DataTable().destroy();
    }

    const bars = Array.from({ length: rowCount }, () => {
        const cols = Array.from({ length: colCount }, (_, i) => {
            const w = i === colCount - 1 ? '55%' : (i === 0 ? '85%' : '70%');
            return `<td><div class="s13-skeleton-bar" style="width:${w};"></div></td>`;
        }).join('');
        return `<tr>${cols}</tr>`;
    }).join('');

    $table.find('tbody').html(bars);
}

export function renderDataTable(tableSelector, rows, rowRenderer, options = {}) {
    const $table = $(tableSelector);
    if (!$table.length) return null;

    if ($.fn.DataTable.isDataTable($table)) {
        $table.DataTable().destroy();
    }

    const htmlRows = Array.isArray(rows) ? rows.map(rowRenderer).join('') : '';
    $table.find('tbody').html(htmlRows);

    const extSearch = options.externalSearchSelector || null;
    const layout = extSearch
        ? {
            topStart: { pageLength: { menu: [5, 10, 25, 50] } },
            topEnd: null,
            bottomStart: 'info',
            bottomEnd: 'paging',
        }
        : {
            topStart: { pageLength: { menu: [5, 10, 25, 50] } },
            topEnd: 'search',
            bottomStart: 'info',
            bottomEnd: 'paging',
        };

    const dt = $table.DataTable({
        pageLength: options.pageLength ?? 10,
        order: options.order ?? [],
        responsive: true,
        autoWidth: false,
        search: { smart: true, caseInsensitive: true },
        layout,
        columnDefs: options.columnDefs ?? [{ orderable: false, targets: -1 }],
        language: {
            emptyTable: options.emptyMessage || 'Todavía no hay registros guardados.',
            zeroRecords: options.zeroMessage || 'No se encontraron coincidencias con tu búsqueda.',
            info: 'Mostrando _START_ a _END_ de _TOTAL_',
            infoEmpty: 'Mostrando 0 registros',
            infoFiltered: '(filtrado de _MAX_ en total)',
            lengthMenu: 'Mostrar _MENU_',
            search: 'Buscar:',
            paginate: {
                first: 'Primera',
                last: 'Última',
                next: 'Siguiente',
                previous: 'Anterior',
            },
        },
    });

    if (extSearch) {
        const $search = $(extSearch);
        $search.off('input.s13dt').on('input.s13dt', function () {
            dt.search(String($(this).val() ?? '')).draw();
        });
        if (String($search.val() ?? '').trim() !== '') {
            dt.search(String($search.val() ?? '')).draw();
        }
    }

    return dt;
}

/**
 * Actualiza o inserta UNA sola fila en DataTables sin recargar ni destruir la tabla.
 */
export function upsertDataTableRow(tableSelector, rowId, rowObj, rowRenderer) {
    const $table = $(tableSelector);
    if (!$table.length || !$.fn.DataTable.isDataTable($table)) return false;

    const dt = $table.DataTable();
    const $newTr = $(rowRenderer(rowObj));
    const $existingTr = $table.find(`tbody tr[data-row-id="${CSS.escape(String(rowId))}"]`);

    if ($existingTr.length) {
        const cellHtmls = $newTr.children('td').map((_, td) => $(td).html()).get();
        dt.row($existingTr[0]).data(cellHtmls).draw(false);
        $table.find(`tbody tr[data-row-id="${CSS.escape(String(rowId))}"]`).addClass('s13-row-highlight');
    } else {
        const addedNode = dt.row.add($newTr[0]).draw(false).node();
        if (addedNode) {
            $(addedNode).addClass('s13-row-highlight');
        }
    }
    return true;
}

/**
 * Elimina suavemente UNA sola fila en DataTables manteniendo página y búsqueda actuales.
 */
export function removeDataTableRow(tableSelector, rowId) {
    const $table = $(tableSelector);
    if (!$table.length || !$.fn.DataTable.isDataTable($table)) return false;

    const dt = $table.DataTable();
    const $tr = $table.find(`tbody tr[data-row-id="${CSS.escape(String(rowId))}"]`);
    if (!$tr.length) return false;

    $tr.fadeOut(180, () => {
        dt.row($tr[0]).remove().draw(false);
    });
    return true;
}
