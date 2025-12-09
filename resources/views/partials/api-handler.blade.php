<script>
// Global API Handler with Error Handling and Toast Notifications
// Wait for jQuery and Toast to be available
(function() {
    function initApiHandler() {
        if (typeof $ === 'undefined' || typeof Toast === 'undefined') {
            // Retry after a short delay
            setTimeout(initApiHandler, 50);
            return;
        }
        
        // Setup global AJAX configuration
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        
        // Global error handler
        function handleApiError(xhr, status, error) {
            console.error('API Error:', {xhr, status, error});
            
            if (xhr.status === 401) {
                if (typeof Toast !== 'undefined') {
                    Toast.error('Session expired. Please login again.');
                }
                setTimeout(() => {
                    window.location.href = '/login';
                }, 2000);
                return;
            }
            
            if (xhr.status === 403) {
                if (typeof Toast !== 'undefined') {
                    Toast.error('You do not have permission to perform this action.');
                }
                return;
            }
            
            if (xhr.status === 404) {
                if (typeof Toast !== 'undefined') {
                    Toast.error('Resource not found.');
                }
                return;
            }
            
            if (xhr.status === 422) {
                const errors = xhr.responseJSON?.errors || {};
                let errorMessage = xhr.responseJSON?.message || 'Validation failed.';
                
                const firstError = Object.values(errors)[0];
                if (Array.isArray(firstError) && firstError.length > 0) {
                    errorMessage = firstError[0];
                }
                
                if (typeof Toast !== 'undefined') {
                    Toast.error(errorMessage);
                }
                return;
            }
            
            if (xhr.status === 500) {
                if (typeof Toast !== 'undefined') {
                    Toast.error('Server error. Please try again later.');
                }
                return;
            }
            
            let errorMessage = 'An error occurred. Please try again.';
            if (xhr.responseJSON?.message) {
                errorMessage = xhr.responseJSON.message;
            } else if (xhr.responseText) {
                try {
                    const response = JSON.parse(xhr.responseText);
                    errorMessage = response.message || errorMessage;
                } catch (e) {
                    // Not JSON, use default message
                }
            }
            
            if (typeof Toast !== 'undefined') {
                Toast.error(errorMessage);
            }
        }
        
    // Helper function for API calls with better error handling
    window.apiCall = function(options) {
        // Get token from localStorage or session
        const token = localStorage.getItem('jwt_token') || sessionStorage.getItem('jwt_token');
        
        // Set default headers
        const defaultHeaders = {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/json'
        };
        
        // Add Authorization header if token exists
        if (token) {
            defaultHeaders['Authorization'] = 'Bearer ' + token;
        }
        
        // Process data - ensure booleans are sent as proper JSON booleans
        let processedData = options.data;
        const isPostPutPatch = options.method === 'POST' || options.method === 'PUT' || options.method === 'PATCH';
        
        if (processedData && typeof processedData === 'object' && isPostPutPatch) {
            // Deep clone and normalize booleans
            processedData = JSON.parse(JSON.stringify(processedData, function(key, value) {
                // Keep actual booleans as-is
                if (typeof value === 'boolean') {
                    return value;
                }
                // Convert boolean-like strings to actual booleans
                if (typeof value === 'string') {
                    if (value === 'true' || value === 'True') return true;
                    if (value === 'false' || value === 'False') return false;
                }
                return value;
            }));
            // Stringify for JSON request
            processedData = JSON.stringify(processedData);
        }
        
        const defaultOptions = {
            headers: defaultHeaders,
            data: processedData,
            processData: false,
            contentType: isPostPutPatch ? 'application/json' : undefined,
            error: function(xhr, status, error) {
                handleApiError(xhr, status, error);
                if (options.onError) {
                    options.onError(xhr, status, error);
                }
            },
            success: function(data, textStatus, xhr) {
                if (options.showSuccessToast && data.message && typeof Toast !== 'undefined') {
                    Toast.success(data.message);
                }
                if (options.onSuccess) {
                    options.onSuccess(data, textStatus, xhr);
                }
            }
        };
        
        // Merge user options, but keep our processed data
        const mergedOptions = $.extend(true, {}, defaultOptions, options);
        if (processedData && isPostPutPatch) {
            mergedOptions.data = processedData;
            mergedOptions.contentType = 'application/json';
        }
        
        return $.ajax(mergedOptions);
    };
    }
    
    // Start initialization
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initApiHandler);
    } else {
        initApiHandler();
    }
})();
</script>

