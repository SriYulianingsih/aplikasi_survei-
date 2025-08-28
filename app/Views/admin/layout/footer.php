<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/js/all.min.js" crossorigin="anonymous"></script>


    <script>

        async function loadData() {
            try {
                let response = await fetch("<?= base_url('admin/survei/getData') ?>");
                let data = await response.json();

                // contoh: render ulang isi tabel
                document.getElementById("dataSurvei").innerHTML = data.html;
            } catch (error) {
                console.error("Gagal memuat data survei.", error);
            }
        }

        const reloadBtn = document.getElementById("reloadButton");
        if (reloadBtn) {
            reloadBtn.addEventListener("click", loadData);
        }

    const tabs = document.querySelectorAll('[data-tab]');
    const panes = document.querySelectorAll('.tab-pane');

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            tabs.forEach(t => t.classList.remove('text-red-600','border-red-600','active'));
            tab.classList.add('text-red-600','border-red-600','active');

            panes.forEach(p => p.classList.add('hidden'));
            document.getElementById(tab.dataset.tab).classList.remove('hidden');
        });
    });   
    
    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
    }
    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
    }

    function openEditModal(id,nama,username) {
        document.getElementById('editNama').value = nama;
        document.getElementById('editUsername').value = username;
        document.getElementById('formEdit').action = "<?= site_url('admin/kelola-admin/update/') ?>" + id;
        openModal('modalEdit');
    }
    </script>
