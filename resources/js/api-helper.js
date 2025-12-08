// Global API Helper Functions
window.apiCall = function(options) {
    const defaultOptions = {
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        error: function(xhr, status, error) {
            handleApiError(xhr, status, error);
            if (options.onError) {
                options.onError(xhr, status, error);
            }
        },
        success: function(data, textStatus, xhr) {
            if (options.showSuccessToast && data.message) {
                Toast.success(data.message);
            }
            if (options.onSuccess) {
                options.onSuccess(data, textStatus, xhr);
            }
        }
    };
    
    return $.ajax($.extend(true, {}, defaultOptions, options));
};

function handleApiError(xhr, status, error) {
    console.error('API Error:', {xhr, status, error});
    
    if (xhr.status === 401) {
        Toast.error('Session expired. Please login again.');
        setTimeout(() => {
            window.location.href = '/login';
        }, 2000);
        return;
    }
    
    if (xhr.status === 403) {
        Toast.error('You do not have permission to perform this action.');
        return;
    }
    
    if (xhr.status === 404) {
        Toast.error('Resource not found.');
        return;
    }
    
    if (xhr.status === 422) {
        const errors = xhr.responseJSON?.errors || {};
        let errorMessage = xhr.responseJSON?.message || 'Validation failed.';
        
        const firstError = Object.values(errors)[0];
        if (Array.isArray(firstError) && firstError.length > 0) {
            errorMessage = firstError[0];
        }
        
        Toast.error(errorMessage);
        return;
    }
    
    if (xhr.status === 500) {
        Toast.error('Server error. Please try again later.');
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
    
    Toast.error(errorMessage);
}

