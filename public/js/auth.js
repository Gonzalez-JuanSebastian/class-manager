class Auth {
    constructor() {
        if (typeof api !== 'undefined') {
            this.api = api;
        } else {
            this.api = {
                setToken: (token) => localStorage.setItem('token', token),
                removeToken: () => localStorage.removeItem('token'),
                token: localStorage.getItem('token')
            };
        }
        this.currentUser = null;
        this.loadUserFromStorage();
    }

    loadUserFromStorage() {
        const userData = localStorage.getItem('user');
        if (userData) {
            this.currentUser = JSON.parse(userData);
        }
    }

    async login(email, password) {
        try {
            const response = await fetch('/login', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    email,
                    password
                })
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.error || data.message || 'Login failed');
            }

            this.api.setToken(data.token);
            this.currentUser = data.user;
            localStorage.setItem('user', JSON.stringify(data.user));
            return data;
        } catch (error) {
            console.error('Login error:', error);
            throw error;
        }
    }

    async register(name, email, password, role = 'student') {
        try {
            const response = await fetch('/register', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    name,
                    email,
                    password,
                    role
                })
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Registration failed');
            }

            this.api.setToken(data.token);
            this.currentUser = data.user;
            localStorage.setItem('user', JSON.stringify(data.user));
            return data;
        } catch (error) {
            console.error('Registration error:', error);
            throw error;
        }
    }

    logout() {
        this.api.removeToken();
        this.currentUser = null;
        localStorage.removeItem('user');
        window.location.href = '/login';
    }


    async isAuthenticated() {
        const token = this.api.token || localStorage.getItem('token');
        if (!token) return false;

        try {
            const response = await fetch('/check-token', {
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Accept': 'application/json',
                }
            });

            if (response.ok) {
                const data = await response.json();
                return data.valid;
            }
            return false;
        } catch (error) {
            console.error('Auth check error:', error);
            return false;
        }
    }
    isAdmin() {
        return this.currentUser && this.currentUser.role === 'admin';
    }

    isTeacher() {
        return this.currentUser && this.currentUser.role === 'teacher';
    }

    isStudent() {
        return this.currentUser && this.currentUser.role === 'student';
    }

    canEditClass(classItem) {
        console.log("🔎 canEditClass -> classItem:", classItem);
        console.log("🔎 canEditClass -> currentUser:", this.currentUser);
    
        if (!classItem || !this.currentUser) return false;
    
        // Permitir admin, teacher o student
        return this.isAdmin() || this.isTeacher() || this.isStudent();
    }


    canDeleteClass(classItem) {
        return this.canEditClass(classItem);
    }
}

// Instancia global de Auth
const auth = new Auth();