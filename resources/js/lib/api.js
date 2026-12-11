export async function api(path, { method = 'GET', body, token } = {}) {
    const baseUrl = import.meta.env.VITE_API_URL || 'http://localhost:8000';
    // Remove trailing slash from base and leading slash from path
    const url = `${baseUrl.replace(/\/$/, '')}/${path.replace(/^\//, '')}`;
    
    const headers = {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
    };

    if (token) {
        headers['Authorization'] = `Bearer ${token}`;
    }

    const options = {
        method,
        headers,
    };

    if (body) {
        options.body = JSON.stringify(body);
    }

    const response = await fetch(url, options);

    if (response.status === 204) {
        return null;
    }

    if (!response.ok) {
        const errorData = await response.json().catch(() => ({}));
        throw new Error(errorData.message || errorData.error || `Error ${response.status}: ${response.statusText}`);
    }

    return await response.json();
}
