// Shared Utility for loading state
const setLoading = (btn, loader, isLoading) => {
    if (!btn) return;
    const text = btn.querySelector("span");
    btn.disabled = isLoading;
    if (text) text.style.opacity = isLoading ? "0.5" : "1";
    if (loader) loader.style.display = isLoading ? "block" : "none";
};

const API_BASE = "api";

// Global data stores (populated by fetch)
let users = [];
let books = [];

// Session Management (Still using localStorage for current session state)
const getCurrentUser = () => JSON.parse(localStorage.getItem('bookhub_session'));
const setCurrentUser = (user) => localStorage.setItem('bookhub_session', JSON.stringify(user));
const logout = () => {
    localStorage.removeItem('bookhub_session');
    window.location.href = 'index.php';
};

// API Fetchers
const fetchBooks = async (filter = 'all', search = '') => {
    try {
        const response = await fetch(`${API_BASE}/get_books.php?filter=${filter}&search=${search}`);
        const result = await response.json();
        if (result.success) {
            books = result.data;
            return books;
        }
        return [];
    } catch (error) {
        console.error("Error fetching books:", error);
        return [];
    }
};

const fetchUsers = async () => {
    try {
        const response = await fetch(`${API_BASE}/get_users.php`);
        const result = await response.json();
        if (result.success) {
            users = result.data;
            return users;
        }
        return [];
    } catch (error) {
        console.error("Error fetching users:", error);
        return [];
    }
};

const addBookToDB = async (bookData) => {
    try {
        const response = await fetch(`${API_BASE}/add_book.php`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(bookData)
        });
        return await response.json();
    } catch (error) {
        console.error("Error adding book:", error);
        return { success: false, message: "Server error" };
    }
};

// Legacy stubs to prevent immediate breakage (will be phased out)
const saveBooks = () => { console.log("Books are now saved via API"); };
const saveUsers = () => { console.log("Users are now saved via API"); };
