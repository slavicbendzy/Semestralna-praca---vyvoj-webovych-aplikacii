class ReservationTable {
    constructor(table) {
        this.table = table;
        this.body = table.tBodies[0];
        this.rows = Array.from(this.body.querySelectorAll('[data-reservation-row]'));
        this.search = document.querySelector('#reservation-search');
        this.count = document.querySelector('#reservation-count');
        this.noResults = document.querySelector('#reservation-no-results');
        this.sortColumn = null;
        this.sortDirection = 1;
    }

    start() {
        this.search.addEventListener('input', () => this.update());
        this.table.querySelectorAll('[data-sort]').forEach((button) => {
            button.addEventListener('click', () => {
                const column = Number(button.dataset.sort);
                this.sortDirection = this.sortColumn === column ? -this.sortDirection : 1;
                this.sortColumn = column;
                this.update();
            });
        });
        this.update();
    }

    update() {
        const query = this.search.value.trim().toLocaleLowerCase('sk');
        let visibleRows = this.rows.filter((row) =>
            row.textContent.toLocaleLowerCase('sk').includes(query)
        );

        if (this.sortColumn !== null) {
            const button = this.table.querySelector(`[data-sort="${this.sortColumn}"]`);
            const type = button.dataset.sortType;
            visibleRows = visibleRows.sort((first, second) =>
                this.compare(first, second, this.sortColumn, type) * this.sortDirection
            );
        }

        this.body.replaceChildren(...visibleRows);
        this.table.hidden = visibleRows.length === 0;
        this.noResults.hidden = visibleRows.length !== 0;
        this.count.textContent = `Zobrazených ${visibleRows.length} z ${this.rows.length} rezervácií.`;
        this.updateSortIndicators();
    }

    compare(first, second, column, type) {
        const firstValue = first.cells[column].textContent.trim();
        const secondValue = second.cells[column].textContent.trim();

        if (type === 'number') {
            return Number(firstValue) - Number(secondValue);
        }
        if (type === 'date') {
            return Date.parse(firstValue) - Date.parse(secondValue);
        }
        return firstValue.localeCompare(secondValue, 'sk', { sensitivity: 'base' });
    }

    updateSortIndicators() {
        this.table.querySelectorAll('[data-sort]').forEach((button) => {
            const isSorted = Number(button.dataset.sort) === this.sortColumn;
            button.setAttribute('aria-pressed', String(isSorted));
            const heading = button.closest('th');
            heading.setAttribute(
                'aria-sort',
                isSorted ? (this.sortDirection === 1 ? 'ascending' : 'descending') : 'none'
            );
        });
    }
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-reservation-table]').forEach((table) => {
        const search = document.querySelector('#reservation-search');
        const count = document.querySelector('#reservation-count');
        const noResults = document.querySelector('#reservation-no-results');

        if (table.tBodies.length === 0 || search === null || count === null || noResults === null) {
            return;
        }
        new ReservationTable(table).start();
    });
});
