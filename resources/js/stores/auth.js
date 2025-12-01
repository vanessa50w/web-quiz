import { defineStore } from 'pinia';
import axios from 'axios';

export const useAuthStore = defineStore('auth', {
    state: () => ({
        user: null,
        token: localStorage.getItem('token') || null,
    }),

    getters: {
        isAuthenticated: (state) => !!state.token,
    },

    actions: {
        async register(name, email, password, password_confirmation) {
            try {
                const response = await axios.post('/api/register', {
                    name,
                    email,
                    password,
                    password_confirmation,
                });

                this.token = response.data.token;
                this.user = response.data.user;
                localStorage.setItem('token', this.token);
                axios.defaults.headers.common['Authorization'] = `Bearer ${this.token}`;

                return { success: true };
            } catch (error) {
                return {
                    success: false,
                    errors: error.response?.data?.errors || { general: ['Erro ao registrar'] },
                };
            }
        },

        async login(email, password) {
            try {
                const response = await axios.post('/api/login', {
                    email,
                    password,
                });

                this.token = response.data.token;
                this.user = response.data.user;
                localStorage.setItem('token', this.token);
                axios.defaults.headers.common['Authorization'] = `Bearer ${this.token}`;

                return { success: true };
            } catch (error) {
                return {
                    success: false,
                    errors: error.response?.data?.errors || { general: ['Credenciais inválidas'] },
                };
            }
        },

        async logout() {
            try {
                await axios.post('/api/logout');
            } catch (error) {
                console.error('Erro ao fazer logout:', error);
            } finally {
                this.token = null;
                this.user = null;
                localStorage.removeItem('token');
                delete axios.defaults.headers.common['Authorization'];
            }
        },

        async fetchUser() {
            if (!this.token) return;

            try {
                const response = await axios.get('/api/me');
                this.user = response.data;
            } catch (error) {
                console.error('Erro ao buscar usuário:', error);
                this.logout();
            }
        },

        initializeAuth() {
            if (this.token) {
                axios.defaults.headers.common['Authorization'] = `Bearer ${this.token}`;
                this.fetchUser();
            }
        },
    },
});
