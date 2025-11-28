$(document).ready(function() {
    const API_BASE = 'PHP/';

    // Check if user is logged in on page load
    checkAuth();

    // Register form submission
    $('#register-form').on('submit', function(e) {
        e.preventDefault();
        const username = $('#register-username').val().trim();
        const email = $('#register-email').val().trim();
        const password = $('#register-password').val();

        if (!username || !email || !password) {
            alert('All fields are required');
            return;
        }

        $.ajax({
            url: API_BASE + 'register.php',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({ username, email, password }),
            success: function(response) {
                if (response.success) {
                    alert('Registration successful! Please login.');
                    $('#register-form')[0].reset();
                } else {
                    alert('Registration failed: ' + response.message);
                }
            },
            error: function() {
                alert('An error occurred during registration');
            }
        });
    });

    // Login form submission
    $('#login-form').on('submit', function(e) {
        e.preventDefault();
        const username = $('#login-username').val().trim();
        const password = $('#login-password').val();

        if (!username || !password) {
            alert('Username and password are required');
            return;
        }

        $.ajax({
            url: API_BASE + 'login.php',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({ username, password }),
            success: function(response) {
                if (response.success) {
                    localStorage.setItem('token', response.token);
                    showProfile();
                    loadProfile();
                } else {
                    alert('Login failed: ' + response.message);
                }
            },
            error: function() {
                alert('An error occurred during login');
            }
        });
    });

    // Profile form submission
    $('#profile-form').on('submit', function(e) {
        e.preventDefault();
        const email = $('#profile-email').val().trim();
        const bio = $('#profile-bio').val().trim();

        if (!email) {
            alert('Email is required');
            return;
        }

        const token = localStorage.getItem('token');
        $.ajax({
            url: API_BASE + 'profile.php',
            type: 'POST',
            contentType: 'application/json',
            headers: { 'Authorization': 'Bearer ' + token },
            data: JSON.stringify({ email, bio }),
            success: function(response) {
                if (response.success) {
                    alert('Profile updated successfully');
                } else {
                    alert('Profile update failed: ' + response.message);
                }
            },
            error: function() {
                alert('An error occurred during profile update');
            }
        });
    });

    // Logout button
    $('#logout-btn').on('click', function() {
        const token = localStorage.getItem('token');
        $.ajax({
            url: API_BASE + 'logout.php',
            type: 'POST',
            contentType: 'application/json',
            headers: { 'Authorization': 'Bearer ' + token },
            success: function(response) {
                if (response.success) {
                    localStorage.removeItem('token');
                    showAuth();
                } else {
                    alert('Logout failed: ' + response.message);
                }
            },
            error: function() {
                alert('An error occurred during logout');
            }
        });
    });

    function checkAuth() {
        const token = localStorage.getItem('token');
        if (token) {
            // Verify token by loading profile
            loadProfile();
        } else {
            showAuth();
        }
    }

    function showAuth() {
        $('#auth-section').show();
        $('#profile-section').hide();
    }

    function showProfile() {
        $('#auth-section').hide();
        $('#profile-section').show();
    }

    function loadProfile() {
        const token = localStorage.getItem('token');
        $.ajax({
            url: API_BASE + 'profile.php',
            type: 'GET',
            headers: { 'Authorization': 'Bearer ' + token },
            success: function(response) {
                if (response.success) {
                    $('#profile-username').val(response.data.username);
                    $('#profile-email').val(response.data.email);
                    $('#profile-bio').val(response.data.bio || '');
                    showProfile();
                } else {
                    localStorage.removeItem('token');
                    showAuth();
                }
            },
            error: function() {
                localStorage.removeItem('token');
                showAuth();
            }
        });
    }
});