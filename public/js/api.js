class API {
    constructor() {
        this.baseURL = window.location.origin + '/graphql';
        this.token = this.getStoredToken();
        console.log('API initialized with token:', this.token);
    }

    setToken(token) {
        this.token = token;
        localStorage.setItem('token', token);
    }

    removeToken() {
        this.token = null;
        localStorage.removeItem('token');
    }

        getStoredToken() {
        const token = localStorage.getItem('token') || 
                     sessionStorage.getItem('token') ||
                     this.getTokenFromCookie();
        
        // Validar formato básico del token JWT
        if (token && token.split('.').length === 3) {
            return token;
        }
        
        return null;
    }

    getTokenFromCookie() {
        const match = document.cookie.match(/token=([^;]+)/);
        return match ? match[1] : null;
    }

    async request(query, variables = {}) {
        const isLogin = query.includes('login');
        const isRegister = query.includes('register');

        const headers = {
            'Content-Type': 'application/json',
        };

        if (!isLogin && !isRegister && this.token) {
            headers['Authorization'] = `Bearer ${this.token}`;
        }

        try {
            const response = await fetch(this.baseURL, {
                method: 'POST',
                headers,
                body: JSON.stringify({ query, variables })
            });

            const result = await response.json();

            // Verificar si hay errores de GraphQL
            if (result.errors) {
                const errorMessage = result.errors[0].message;

                // Manejar errores de autenticación
                if (errorMessage.includes('Unauthenticated')) {
                    this.removeToken();
                    localStorage.removeItem('user');
                    if (!isLogin && !isRegister) {
                        window.location.href = '/login';
                    }
                }
                throw new Error(errorMessage);
            }

            return result.data;
        } catch (error) {
            console.error('API Request Error:', error);
            throw error;
        }
    }

    // Métodos específicos para las operaciones comunes
    async login(email, password) {
        const query = `
            mutation Login($input: LoginInput!) {
                login(input: $input) {
                    token
                    user {
                        id
                        name
                        email
                        role
                    }
                }
            }
        `;

        const variables = {
            input: { email, password }
        };

        try {
            const data = await this.request(query, variables);

            if (data && data.login) {
                this.setToken(data.login.token);
                return data.login;
            }
            throw new Error('Respuesta inválida del servidor');
        } catch (error) {
            console.error('Login error:', error);
            throw new Error(error.message || 'Error en el login');
        }
    }

    async register(name, email, password, role = 'student') {
        const query = `
            mutation Register($input: RegisterInput!) {
                register(input: $input) {
                    token
                    token_type
                    expires_in
                    user {
                        id
                        name
                        email
                        role
                    }
                }
            }
        `;
    
        const variables = {
            input: {
                name,
                email,
                password,
                role
            }
        };
    
        try {
            const data = await this.request(query, variables);
            // Guardar el token después del registro exitoso
            if (data.register && data.register.token) {
                this.setToken(data.register.token);
            }
            return data.register;
        } catch (error) {
            console.error('Registration error:', error);
            throw error;
        }
    }

    async getMe() {
        const query = `
            query {
                me {
                    id
                    name
                    email
                    role
                }
            }
        `;

        return await this.request(query);
    }

    async getClasses() {
        const query = `
            query {
                classes {
                    id
                    title
                    description
                    date
                    duration_minutes
                    user {
                        id
                        name
                    }
                    calendars {
                        id
                        start_at
                        end_at
                        notes
                    }
                }
            }
        `;

        const data = await this.request(query);
        return data.classes;
    }

    async createClass(input) {
        const query = `
            mutation CreateClass($input: ClassInput!) {
                createClass(input: $input) {
                    id
                    title
                    description
                    date
                    duration_minutes
                    user {
                        id
                        name
                    }
                }
            }
        `;

        const variables = {
            input
        };

        const data = await this.request(query, variables);
        return data.createClass;
    }

    async updateClass(id, input) {
        const query = `
            mutation UpdateClass($id: ID!, $input: ClassInput!) {
                updateClass(id: $id, input: $input) {
                    id
                    title
                    description
                    date
                    duration_minutes
                }
            }
        `;

        const variables = {
            id,
            input
        };

        const data = await this.request(query, variables);
        return data.updateClass;
    }

    async deleteClass(id) {
        const query = `
            mutation DeleteClass($id: ID!) {
                deleteClass(id: $id)
            }
        `;

        const variables = {
            id
        };

        const data = await this.request(query, variables);
        return data.deleteClass;
    }

    async createCalendar(input) {
        const query = `
            mutation CreateCalendar($input: CalendarInput!) {
                createCalendar(input: $input) {
                    id
                    start_at
                    end_at
                    notes
                    class {
                        id
                        title
                    }
                }
            }
        `;

        const variables = {
            input
        };

        const data = await this.request(query, variables);
        return data.createCalendar;
    }

    async getCalendars(classId = null) {
        let query;
        let variables = {};

        if (classId) {
            query = `
                query GetCalendars($classId: ID) {
                    calendars(classId: $classId) {
                        id
                        start_at
                        end_at
                        notes
                        class {
                            id
                            title
                        }
                    }
                }
            `;
            variables.classId = classId;
        } else {
            query = `
                query {
                    calendars {
                        id
                        start_at
                        end_at
                        notes
                        class {
                            id
                            title
                        }
                    }
                }
            `;
        }

        const data = await this.request(query, variables);
        return data.calendars;
    }
}

// Instancia global de la API
const api = new API();