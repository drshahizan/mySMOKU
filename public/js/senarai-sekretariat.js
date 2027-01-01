// Digunakan oleh halaman senarai permohonan dan tuntutan sekretariat.
const SenaraiSekretariat = {
    institusi(list, gunaKod = false) {
        const options = document.createDocumentFragment();
        options.append(new Option('Pilih Institusi Pengajian', ''));
        for (const item of list) {
            options.append(new Option(item.nama_institusi, gunaKod ? item.id_institusi : item.nama_institusi));
        }
        const dropdown = document.getElementById('institusiDropdown');
        dropdown.replaceChildren(options);
        $(dropdown).trigger('change.select2');
    },

    jadual(selector, config) {
        if ($.fn.dataTable.isDataTable(selector)) {
            const table = $(selector).DataTable();
            // Semak semula status terkini apabila pengguna kembali ke tab ini.
            table.search('').columns().search('');
            table.ajax.reload(() => {
                if (config.initComplete) config.initComplete.call($(selector));
            });
            return table;
        }
        const columns = $(selector).find('thead th').toArray().map((th, index) => ({
            targets: index,
            className: 'lajur-' + th.dataset.lajur
        }));
        return $(selector).DataTable({
            autoWidth: false,
            deferRender: true,
            processing: true,
            ...config,
            columnDefs: [...(config.columnDefs || []), ...columns]
        });
    },

    tapis() {
        const el = document.querySelector('#myTabContent .tab-pane.active table[id^="sortTable"]');
        if (!el || !$.fn.dataTable.isDataTable(el)) return;
        const table = $(el).DataTable();
        const column = table.columns().dataSrc().toArray().indexOf('akademik.infoipt.nama_institusi');
        if (column !== -1) {
            table.column(column).search($('#institusiDropdown').val() || '').draw();
        }
    }
};
