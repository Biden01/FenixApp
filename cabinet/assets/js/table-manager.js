/**
 * Optimized Table Manager with Server-Side Pagination
 * Fenix Cabinet - High Performance Edition
 */

class TableManager {
    constructor(tableId, options = {}) {
        this.table = document.getElementById(tableId);
        if (!this.table) {
            console.error(`Table with id "${tableId}" not found`);
            return;
        }

        this.tbody = this.table.querySelector('tbody');
        this.options = {
            apiEndpoint: options.apiEndpoint || 'api/table_data.php',
            tableName: options.tableName || '',
            itemsPerPage: options.itemsPerPage || 40,
            searchPlaceholder: options.searchPlaceholder || 'Поиск...',
            enableInfiniteScroll: options.enableInfiniteScroll !== false,
            extraParams: options.extraParams || {},
            ...options
        };

        this.currentPage = 0;
        this.totalRecords = 0;
        this.isLoading = false;
        this.searchQuery = '';
        this.hasMore = true;

        this.init();
    }

    init() {
        // Create search input
        this.createSearchBox();

        // Clear existing tbody
        this.tbody.innerHTML = '';

        // Load first page
        this.loadPage(0);

        // Setup infinite scroll
        if (this.options.enableInfiniteScroll) {
            this.setupInfiniteScroll();
        }

        // Setup search
        this.setupSearch();
    }

    createSearchBox() {
        const tableWrapper = this.table.closest('.table-responsive') || this.table.parentElement;

        const searchContainer = document.createElement('div');
        searchContainer.className = 'table-search-container mb-3';
        searchContainer.innerHTML = `
            <div class="input-group">
                <span class="input-group-text bg-dark border-warning border-opacity-25">
                    <i class="ri-search-line text-warning"></i>
                </span>
                <input
                    type="text"
                    class="form-control bg-dark text-white border-warning border-opacity-25"
                    id="search-${this.table.id}"
                    placeholder="${this.options.searchPlaceholder}"
                    autocomplete="off"
                >
                <button class="btn btn-outline-warning" id="clear-${this.table.id}" style="display: none;">
                    <i class="ri-close-line"></i>
                </button>
            </div>
        `;

        tableWrapper.insertBefore(searchContainer, this.table);

        this.searchInput = document.getElementById(`search-${this.table.id}`);
        this.clearBtn = document.getElementById(`clear-${this.table.id}`);
    }

    setupSearch() {
        let debounceTimer;

        this.searchInput.addEventListener('input', (e) => {
            clearTimeout(debounceTimer);
            const query = e.target.value.trim();

            // Show/hide clear button
            this.clearBtn.style.display = query ? 'block' : 'none';

            debounceTimer = setTimeout(() => {
                this.performSearch(query);
            }, 400);
        });

        this.clearBtn.addEventListener('click', () => {
            this.searchInput.value = '';
            this.clearBtn.style.display = 'none';
            this.performSearch('');
        });
    }

    performSearch(query) {
        this.searchQuery = query;
        this.currentPage = 0;
        this.hasMore = true;
        this.tbody.innerHTML = '';
        this.loadPage(0);
    }

    async loadPage(page) {
        if (this.isLoading || !this.hasMore) return;

        this.isLoading = true;
        this.showLoadingIndicator();

        try {
            const params = new URLSearchParams({
                table: this.options.tableName,
                page: page,
                limit: this.options.itemsPerPage,
                search: this.searchQuery,
                ...this.options.extraParams
            });

            const response = await fetch(`${this.options.apiEndpoint}?${params}`);
            const result = await response.json();

            if (result.success) {
                this.appendRows(result.data);
                this.totalRecords = result.total;
                this.hasMore = result.hasMore;
                this.currentPage = page;
                this.updateCounter();
            } else {
                this.showError(result.error || 'Ошибка загрузки данных');
            }
        } catch (error) {
            console.error('Load error:', error);
            this.showError('Ошибка подключения к серверу');
        } finally {
            this.isLoading = false;
            this.hideLoadingIndicator();
        }
    }

    appendRows(data) {
        if (data.length === 0 && this.currentPage === 0) {
            this.tbody.innerHTML = '<tr><td colspan="100" class="text-center text-muted py-4">Нет данных</td></tr>';
            return;
        }

        // Remove "no data" row if exists
        const noDataRow = this.tbody.querySelector('td[colspan]');
        if (noDataRow) {
            noDataRow.parentElement.remove();
        }

        // Get column classes from thead
        const headerCells = this.table.querySelectorAll('thead th');
        const columnClasses = Array.from(headerCells).map(th => {
            const classes = [];
            if (th.classList.contains('col-card')) classes.push('col-card');
            if (th.classList.contains('col-fio')) classes.push('col-fio');
            return classes.join(' ');
        });

        data.forEach((rowData, index) => {
            const tr = document.createElement('tr');
            tr.classList.add('fade-in');

            rowData.forEach((cellData, cellIndex) => {
                const td = document.createElement('td');
                td.innerHTML = cellData;

                // Apply column classes from header
                if (columnClasses[cellIndex]) {
                    td.className = columnClasses[cellIndex];
                }

                tr.appendChild(td);
            });

            this.tbody.appendChild(tr);

            // Stagger animation
            setTimeout(() => {
                tr.style.opacity = '1';
            }, index * 30);
        });
    }

    setupInfiniteScroll() {
        const tableWrapper = this.table.closest('.table-responsive');
        if (!tableWrapper) return;

        let scrollTimer;
        tableWrapper.addEventListener('scroll', () => {
            clearTimeout(scrollTimer);
            scrollTimer = setTimeout(() => {
                const { scrollTop, scrollHeight, clientHeight } = tableWrapper;

                if (scrollTop + clientHeight >= scrollHeight - 100) {
                    if (this.hasMore && !this.isLoading) {
                        this.loadPage(this.currentPage + 1);
                    }
                }
            }, 100);
        });
    }

    showLoadingIndicator() {
        if (document.getElementById('table-loading-indicator')) return;

        const indicator = document.createElement('div');
        indicator.id = 'table-loading-indicator';
        indicator.className = 'text-center py-3';
        indicator.innerHTML = `
            <div class="spinner-border spinner-border-sm text-warning" role="status">
                <span class="visually-hidden">Загрузка...</span>
            </div>
            <span class="ms-2 text-muted small">Загрузка данных...</span>
        `;

        this.table.parentElement.appendChild(indicator);
    }

    hideLoadingIndicator() {
        const indicator = document.getElementById('table-loading-indicator');
        if (indicator) indicator.remove();
    }

    showError(message) {
        const errorDiv = document.createElement('div');
        errorDiv.className = 'alert alert-danger alert-dismissible fade show mt-3';
        errorDiv.innerHTML = `
            <i class="ri-error-warning-line me-2"></i>
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        this.table.parentElement.insertBefore(errorDiv, this.table);

        setTimeout(() => errorDiv.remove(), 5000);
    }

    updateCounter() {
        const currentShown = Math.min(
            (this.currentPage + 1) * this.options.itemsPerPage,
            this.totalRecords
        );

        let counter = document.getElementById(`counter-${this.table.id}`);
        if (!counter) {
            counter = document.createElement('div');
            counter.id = `counter-${this.table.id}`;
            counter.className = 'table-counter text-muted small mt-2';
            this.table.parentElement.appendChild(counter);
        }

        const searchActive = this.searchQuery !== '';
        counter.innerHTML = searchActive
            ? `Показано: <strong>${currentShown}</strong> из <strong>${this.totalRecords}</strong> (поиск активен)`
            : `Показано: <strong>${currentShown}</strong> из <strong>${this.totalRecords}</strong>`;
    }

    // Public method to refresh table
    refresh() {
        this.currentPage = 0;
        this.hasMore = true;
        this.tbody.innerHTML = '';
        this.loadPage(0);
    }

    // Public method to update extra params
    updateParams(params) {
        this.options.extraParams = { ...this.options.extraParams, ...params };
        this.refresh();
    }
}

// Auto-initialize tables with data-table-manager attribute
document.addEventListener('DOMContentLoaded', () => {
    const tables = document.querySelectorAll('[data-table-manager]');

    tables.forEach(table => {
        try {
            const config = JSON.parse(table.getAttribute('data-table-manager') || '{}');

            // Extract table name from table ID
            const tableName = table.id.replace('Table', '').toLowerCase();

            // Get extra params from URL if needed
            const urlParams = new URLSearchParams(window.location.search);
            const extraParams = {};

            if (urlParams.has('type')) {
                extraParams.type = urlParams.get('type');
            }

            new TableManager(table.id, {
                ...config,
                tableName: config.tableName || tableName,
                extraParams: extraParams
            });
        } catch (error) {
            console.error('Failed to initialize table:', table.id, error);
        }
    });
});

// Export for external use
window.TableManager = TableManager;
