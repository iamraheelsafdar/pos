<div id="paginationContainer" class="d-flex justify-content-between align-items-center mt-3" style="display: none !important;">
    <div class="text-muted" id="paginationInfo">
        <!-- Pagination info will be inserted here -->
    </div>
    <nav>
        <ul class="pagination pagination-sm mb-0" id="paginationLinks">
            <!-- Pagination links will be inserted here by JavaScript -->
        </ul>
    </nav>
</div>

<script>
// Global pagination renderer
function renderPagination(paginationData, loadFunction) {
    const container = $('#paginationContainer');
    const linksContainer = $('#paginationLinks');
    const infoContainer = $('#paginationInfo');
    
    // Handle both 'pagination' and 'meta' keys, or direct pagination object
    let pagination = paginationData;
    if (paginationData && paginationData.pagination) {
        pagination = paginationData.pagination;
    } else if (paginationData && paginationData.meta) {
        pagination = paginationData.meta;
    }
    
    if (!pagination || !pagination.last_page || pagination.last_page <= 1) {
        container.hide();
        return;
    }
    
    container.show();
    
    // Update info
    const from = pagination.from || 0;
    const to = pagination.to || 0;
    const total = pagination.total || 0;
    infoContainer.text(`Showing ${from} to ${to} of ${total} entries`);
    
    let html = '';
    const currentPage = pagination.current_page || 1;
    const lastPage = pagination.last_page || 1;
    
    // Previous button
    html += `<li class="page-item ${currentPage === 1 ? 'disabled' : ''}">`;
    html += `<a class="page-link" href="#" onclick="event.preventDefault(); ${currentPage > 1 ? `loadPage(${currentPage - 1}, loadFunction)` : ''}">Previous</a>`;
    html += `</li>`;
    
    // Page numbers
    let startPage = Math.max(1, currentPage - 2);
    let endPage = Math.min(lastPage, currentPage + 2);
    
    if (startPage > 1) {
        html += `<li class="page-item"><a class="page-link" href="#" onclick="event.preventDefault(); loadPage(1, loadFunction)">1</a></li>`;
        if (startPage > 2) {
            html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
        }
    }
    
    for (let i = startPage; i <= endPage; i++) {
        html += `<li class="page-item ${i === currentPage ? 'active' : ''}">`;
        html += `<a class="page-link" href="#" onclick="event.preventDefault(); loadPage(${i}, loadFunction)">${i}</a>`;
        html += `</li>`;
    }
    
    if (endPage < lastPage) {
        if (endPage < lastPage - 1) {
            html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
        }
        html += `<li class="page-item"><a class="page-link" href="#" onclick="event.preventDefault(); loadPage(${lastPage}, loadFunction)">${lastPage}</a></li>`;
    }
    
    // Next button
    html += `<li class="page-item ${currentPage === lastPage ? 'disabled' : ''}">`;
    html += `<a class="page-link" href="#" onclick="event.preventDefault(); ${currentPage < lastPage ? `loadPage(${currentPage + 1}, loadFunction)` : ''}">Next</a>`;
    html += `</li>`;
    
    linksContainer.html(html);
}

function loadPage(page, loadFunction) {
    if (typeof loadFunction === 'function') {
        loadFunction(page);
    }
}
</script>

