<div id="paginationContainer" class="d-flex justify-content-between align-items-center mt-4 mb-3 p-3 bg-light rounded" style="display: none;">
    <div class="text-muted small" id="paginationInfo">
        <!-- Pagination info will be inserted here -->
    </div>
    <nav aria-label="Page navigation">
        <ul class="pagination pagination-sm mb-0" id="paginationLinks">
            <!-- Pagination links will be inserted here by JavaScript -->
        </ul>
    </nav>
</div>

<script>
// Global pagination renderer - Initialize when jQuery is ready
(function() {
    window.currentPaginationLoadFunction = null;
    
    function initPagination() {
        if (typeof $ === 'undefined') {
            return;
        }
        
        window.renderPagination = function(paginationData, loadFunction) {
            const container = $('#paginationContainer');
            const linksContainer = $('#paginationLinks');
            const infoContainer = $('#paginationInfo');
            
            window.currentPaginationLoadFunction = loadFunction;
            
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
            
            const from = pagination.from || 0;
            const to = pagination.to || 0;
            const total = pagination.total || 0;
            infoContainer.html(`<strong>Showing ${from} to ${to}</strong> of <strong>${total}</strong> entries`);
            
            let html = '';
            const currentPage = pagination.current_page || 1;
            const lastPage = pagination.last_page || 1;
            
            html += `<li class="page-item ${currentPage === 1 ? 'disabled' : ''}">`;
            if (currentPage > 1) {
                html += `<a class="page-link" href="#" onclick="event.preventDefault(); window.loadPage(${currentPage - 1})">Previous</a>`;
            } else {
                html += `<span class="page-link">Previous</span>`;
            }
            html += `</li>`;
            
            let startPage = Math.max(1, currentPage - 2);
            let endPage = Math.min(lastPage, currentPage + 2);
            
            if (startPage > 1) {
                html += `<li class="page-item"><a class="page-link" href="#" onclick="event.preventDefault(); window.loadPage(1)">1</a></li>`;
                if (startPage > 2) {
                    html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
                }
            }
            
            for (let i = startPage; i <= endPage; i++) {
                html += `<li class="page-item ${i === currentPage ? 'active' : ''}">`;
                html += `<a class="page-link" href="#" onclick="event.preventDefault(); window.loadPage(${i})">${i}</a>`;
                html += `</li>`;
            }
            
            if (endPage < lastPage) {
                if (endPage < lastPage - 1) {
                    html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
                }
                html += `<li class="page-item"><a class="page-link" href="#" onclick="event.preventDefault(); window.loadPage(${lastPage})">${lastPage}</a></li>`;
            }
            
            html += `<li class="page-item ${currentPage === lastPage ? 'disabled' : ''}">`;
            if (currentPage < lastPage) {
                html += `<a class="page-link" href="#" onclick="event.preventDefault(); window.loadPage(${currentPage + 1})">Next</a>`;
            } else {
                html += `<span class="page-link">Next</span>`;
            }
            html += `</li>`;
            
            linksContainer.html(html);
        };
        
        window.loadPage = function(page) {
            if (window.currentPaginationLoadFunction && typeof window.currentPaginationLoadFunction === 'function') {
                window.currentPaginationLoadFunction(page);
            }
        };
    }
    
    // Try to initialize immediately if jQuery is available
    if (typeof $ !== 'undefined') {
        initPagination();
    } else if (typeof window.waitForDependencies !== 'undefined') {
        // Wait for dependencies if available
        window.waitForDependencies(initPagination);
    } else {
        // Fallback: wait for document ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', function() {
                setTimeout(initPagination, 100);
            });
        } else {
            setTimeout(initPagination, 100);
        }
    }
})();
</script>
