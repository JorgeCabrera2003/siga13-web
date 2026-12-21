/**
 * Helper reutilizable para DataTables.net v2 + Bootstrap 5 + jQuery.
 * Incluye skeleton visual mientras carga, paginación y filtrado global instantáneo.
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
