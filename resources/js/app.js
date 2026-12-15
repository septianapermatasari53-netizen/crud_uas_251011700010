import 'bootstrap/dist/js/bootstrap.bundle.min.js';
import DataTable from 'datatables.net-bs5';

const table = document.querySelector('#hewan-table');

if (table) {
    new DataTable(table, {
        pageLength: 5,
        lengthMenu: [5, 10, 25, 50, 100],
        order: [[1, 'asc']],
        language: {
            emptyTable: 'Belum ada data hewan',
            info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
            infoEmpty: 'Menampilkan 0 data',
            infoFiltered: '(disaring dari _MAX_ data)',
            lengthMenu: 'Tampilkan _MENU_ data',
            search: 'Cari:',
            zeroRecords: 'Data yang dicari tidak ditemukan',
            paginate: {
                first: 'Pertama',
                last: 'Terakhir',
                next: 'Berikutnya',
                previous: 'Sebelumnya',
            },
        },
    });
}
