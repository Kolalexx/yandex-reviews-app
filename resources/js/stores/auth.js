import { defineStore } from 'pinia';
import axios from '../axios';

export const useAuthStore = defineStore('auth', {
    state: () => ({
        user: null,
        token: null
    }),

    getters: {
        isAuthenticated: (state) => !!state.token,
    },

    actions: {
        init() {
            const token = localStorage.getItem('token');
            const user = localStorage.getItem('user');

            if (token) {
                this.token = token;
                axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
            }

            if (user) {
                try {
                    this.user = JSON.parse(user);
                } catch (e) {
                    this.user = null;
                }
            }
        },

        async login(credentials) {
            try {
                const response = await axios.post('/login', credentials);

                this.token = response.data.token;
                this.user = response.data.user;

                localStorage.setItem('token', this.token);
                localStorage.setItem('user', JSON.stringify(this.user));

                axios.defaults.headers.common['Authorization'] = `Bearer ${this.token}`;

                return response;
            } catch (error) {
                throw error;
            }
        },

        logout() {
            this.token = null;
            this.user = null;

            localStorage.removeItem('token');
            localStorage.removeItem('user');

            delete axios.defaults.headers.common['Authorization'];
        },

        async checkAuth() {
            try {
                const response = await axios.get('/user');
                this.user = response.data;
                return true;
            } catch (error) {
                this.logout();
                return false;
            }
        }
    },
});
