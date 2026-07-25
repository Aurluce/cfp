    </div> <!-- Fin du main-content -->

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        // Configuration globale
        const ADMIN_CONFIG = {
            baseUrl: window.location.origin + '/dma/views/admin/',
            csrfToken: '<?php echo generateCSRFToken(); ?>'
        };

        // Fonction pour afficher les confirmations
        function confirmAction(message, callback) {
            Swal.fire({
                title: 'Confirmation',
                text: message,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#12368C',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Oui, continuer',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed && callback) {
                    callback();
                }
            });
        }

        // Fonction pour supprimer un élément
        function deleteItem(url, itemName) {
            confirmAction(`Êtes-vous sûr de vouloir supprimer "${itemName}" ?`, function() {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = url;
                
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = 'csrf_token';
                csrfInput.value = ADMIN_CONFIG.csrfToken;
                form.appendChild(csrfInput);
                
                document.body.appendChild(form);
                form.submit();
            });
        }

        // Fonction pour activer/désactiver un élément
        function toggleStatus(url, itemName, newStatus) {
            const statusText = newStatus ? 'activer' : 'désactiver';
            confirmAction(`Êtes-vous sûr de vouloir ${statusText} "${itemName}" ?`, function() {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = url;
                
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = 'csrf_token';
                csrfInput.value = ADMIN_CONFIG.csrfToken;
                form.appendChild(csrfInput);
                
                const statusInput = document.createElement('input');
                statusInput.type = 'hidden';
                statusInput.name = 'status';
                statusInput.value = newStatus ? '1' : '0';
                form.appendChild(statusInput);
                
                document.body.appendChild(form);
                form.submit();
            });
        }

        // Fonction pour exporter des données
        function exportData(format, tableId) {
            const table = document.getElementById(tableId);
            if (!table) return;
            
            let data = [];
            const headers = [];
            
            // Récupérer les en-têtes
            table.querySelectorAll('thead th').forEach(th => {
                headers.push(th.textContent.trim());
            });
            
            // Récupérer les données
            table.querySelectorAll('tbody tr').forEach(row => {
                const rowData = [];
                row.querySelectorAll('td').forEach(cell => {
                    rowData.push(cell.textContent.trim());
                });
                data.push(rowData);
            });
            
            if (format === 'csv') {
                exportToCSV(headers, data);
            } else if (format === 'excel') {
                exportToExcel(headers, data);
            }
        }

        // Export CSV
        function exportToCSV(headers, data) {
            let csvContent = headers.join(',') + '\n';
            data.forEach(row => {
                csvContent += row.join(',') + '\n';
            });
            
            const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
            const link = document.createElement('a');
            link.href = URL.createObjectURL(blob);
            link.download = 'export_' + new Date().toISOString().slice(0, 10) + '.csv';
            link.click();
        }

        // Export Excel (simulation)
        function exportToExcel(headers, data) {
            // Pour une vraie exportation Excel, il faudrait une librairie comme SheetJS
            alert('Fonctionnalité d\'export Excel à implémenter');
        }

        // Fonction pour filtrer un tableau
        function filterTable(inputId, tableId) {
            const input = document.getElementById(inputId);
            const table = document.getElementById(tableId);
            const filter = input.value.toLowerCase();
            
            table.querySelectorAll('tbody tr').forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(filter) ? '' : 'none';
            });
        }

        // Fonction pour trier un tableau
        function sortTable(tableId, columnIndex) {
            const table = document.getElementById(tableId);
            const tbody = table.querySelector('tbody');
            const rows = Array.from(tbody.querySelectorAll('tr'));
            
            rows.sort((a, b) => {
                const aValue = a.cells[columnIndex].textContent.trim();
                const bValue = b.cells[columnIndex].textContent.trim();
                return aValue.localeCompare(bValue);
            });
            
            rows.forEach(row => tbody.appendChild(row));
        }

        // Auto-hide des alertes
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
        });

        // Tooltips Bootstrap
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        // Popovers Bootstrap
        var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
        var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
            return new bootstrap.Popover(popoverTriggerEl);
        });
    </script>

    <?php if (isset($page_scripts)): ?>
        <?php echo $page_scripts; ?>
    <?php endif; ?>
</body>
</html> 