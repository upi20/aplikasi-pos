$(document).ready(function () {
    $('.datatable').each((i, e) => {
        const table_html = $(e);
        const new_table = $(e).DataTable({
            scrollX: true,
            language: {
                url: datatable_indonesia_language_url
            },
            columnDefs: [{
                orderable: false,
                targets: [0]
            }],
            pageLength: 100
        });

        new_table.on('draw.dt', function () {
            tooltip_refresh();
            var PageInfo = table_html.DataTable().page.info();
            new_table.column(0, {
                page: 'current'
            }).nodes().each(function (cell, i) {
                cell.innerHTML = i + 1 + PageInfo.start;
            });
        });
    });
});
