// auth.js
window.requireAuth = function(callback) {
    if (window.userId) {
        if (typeof callback === 'function') {
            callback();
        }
    } else {
        window.dispatchEvent(new CustomEvent('open-auth'));
        return false;
    }
};
